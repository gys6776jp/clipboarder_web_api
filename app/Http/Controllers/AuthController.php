<?php

/**
 * ---------------------------------------------------------------------------
 * File: AuthController.php
 * Description: Handles user authentication functions, including registration,
 *              login, token validation, and account cancellation.
 * Author: gysnet
 * Created: 2025-05-10
 * Copyright: (c) 2025 gysnet All rights reserved.
 * ---------------------------------------------------------------------------
 */

namespace App\Http\Controllers;

use App\Constants\Constants;
use App\Models\Cbitem;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        Log::channel('custom')->info(__FUNCTION__ . ' START');
    
        try {
            // バリデーション
            $validator = Validator::make($request->all(), [
                'name' => 'required|string|max:255',
                'email' => 'required|string|email|max:255',
                'password' => 'required|string|confirmed|min:8',
            ]);
            Log::channel('custom')->info(__FUNCTION__ . ' EMAIL_INFO', ['email' => $request->email]);
    
            if ($validator->fails()) {
                Log::channel('custom')->warning(__FUNCTION__ . ' バリデーションエラー', [
                    'errors' => $validator->errors()->all(),
                ]);
                return response()->json(['errors' => $validator->errors()], 422);
            }
    
            $user = User::withTrashed()->where('email', $request->email)->first();
    
            // ユーザー作成
            if ($user) {
                // 既存の未認証ユーザーを更新
                $user->fill([
                    'name' => $request->name,
                    'password' => Hash::make($request->password),
                    'max_cb_count' => Constants::MAX_CB_COUNT_DEFAULT,
                    'email_verified_at' => null,
                    'deleted_at' => null,
                ])->save();
            } else {
                // 新規登録
                $user = User::create([
                    'name' => $request->name,
                    'email' => $request->email,
                    'password' => Hash::make($request->password),
                    'max_cb_count' => Constants::MAX_CB_COUNT_DEFAULT,
                ]);
            }
    
            // ユーザーにメール認証通知を送信
            $user->sendEmailVerificationNotification();
    
            return response()->json([
                'message' => '登録が完了しました。メール認証を確認してください。',
            ]);
        } catch (\Exception $e) {
            Log::channel('custom')->error(__FUNCTION__ . ' 例外発生', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return response()->json(['error' => 'Internal Server Error'], 500);
        } finally {
            Log::channel('custom')->info(__FUNCTION__ . ' END');
        }
    }
    
    public function login(Request $request)
    {
        Log::channel('custom')->info(__FUNCTION__ . ' START');
    
        try {
            // バリデーション
            $validator = Validator::make($request->all(), [
                'email' => 'required|email',
                'password' => 'required|string|min:8',
                'device_id' => 'required|string', // デバイスIDの必須チェック
            ]);
    
            if ($validator->fails()) {
                Log::channel('custom')->warning(__FUNCTION__ . ' バリデーションエラー', [
                    'errors' => $validator->errors()->all(),
                ]);
                return response()->json(['errors' => $validator->errors()], 422);
            }
    
            // デバイスIDをリクエストから取得
            $deviceId = $request->input('device_id');
    
            // IPアドレスとデバイスIDを基にしたログイン試行制限
            $key = 'login_attempts_' . $request->ip() . '_' . $deviceId;
    
            // 制限をチェック
            if (RateLimiter::tooManyAttempts($key, 5)) {
                Log::channel('custom')->error(__FUNCTION__ . ' 連続ログイン失敗', [
                    'email' => $request->email,
                ]);
                return response()->json(['message' => 'Too many login attempts. Please try again later.'], 429);
            }
    
            $credentials = $request->only(['email', 'password']);
    
            // メール認証がされていない場合
            $user = User::where('email', $credentials['email'])->first();
    
            if ($user && is_null($user->email_verified_at)) {
                Log::channel('custom')->warning(__FUNCTION__ . ' メール認証未完了', [
                    'email' => $request->email,
                ]);
                return response()->json(['error' => 'Email not verified'], 400);
            }
    
            if (!$token = Auth::guard('api')->attempt($credentials)) {
                // ログイン失敗時は試行回数をカウント
                Log::channel('custom')->warning(__FUNCTION__ . ' ログイン失敗', [
                    'email' => $request->email,
                ]);
                RateLimiter::hit($key, 43200); // 12時間以内に最大5回までの試行を許可
                return response()->json(['error' => 'Unauthorized'], 401);
            }
    
            Log::channel('custom')->info(__FUNCTION__ . ' USER_INFO', ['user_id' => $user->id]);
            // 認証成功後、last_login_at を現在時刻で更新
            auth()->user()->update([
                'last_login_at' => now(),
            ]);
            return response()->json([
                'access_token' => $token,
                'token_type' => 'bearer',
                'expires_in' => Auth::guard('api')->factory()->getTTL() * 60,
                'user_name' => $user->name,
            ]);
        } catch (\Exception $e) {
            Log::channel('custom')->error(__FUNCTION__ . ' 例外発生', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return response()->json(['error' => 'Internal Server Error'], 500);
        } finally {
            Log::channel('custom')->info(__FUNCTION__ . ' END');
        }
    }
    
    public function checkToken(Request $request)
    {
        Log::channel('custom')->info(__FUNCTION__ . ' START');
        // リクエストヘッダーに Authorization トークンが含まれているか確認
        $token = $request->bearerToken();

        if (!$token) {
            Log::channel('custom')->error(__FUNCTION__ . ' トークンが無い');
            return response()->json(['error' => 'Token not provided'], 400); // トークンが提供されていない場合
        }

        try {
            // トークンの有効性をチェック
            if (Auth::guard('api')->setToken($token)->check()) {
                Log::channel('custom')->info(__FUNCTION__ . ' トークン有効');
                return response()->json(['valid' => true]); // トークンが有効な場合
            }

            Log::channel('custom')->warning(__FUNCTION__ . ' トークン無効');
            return response()->json(['valid' => false]); // トークンが無効な場合
        } catch (\Exception $e) {
            Log::channel('custom')->error(__FUNCTION__ . ' 例外発生', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return response()->json(['error' => 'Invalid token', 'message' => $e->getMessage()], 401); // トークンのエラー
        } finally {
            Log::channel('custom')->info(__FUNCTION__ . ' END');
        }
    }

    public function cancellation()
    {
        Log::channel('custom')->info(__FUNCTION__ . ' START');
    
        try {
            $authUser = Auth::user();
            Log::channel('custom')->info(__FUNCTION__ . ' USER_INFO', ['user_id' => $authUser->id]);
    
            // 対象ユーザーの Cbitem を全て物理削除
            $cbItems = Cbitem::where('user_id', $authUser->id)->get();
    
            if ($cbItems->isNotEmpty()) {
                foreach ($cbItems as $cbItem) {
                    $cbItem->forceDelete();  // 物理削除
                }
            }

            // ユーザー情報更新
            $authUser->fill([
                'password' => null,
                'email_verified_at' => null,
                'max_cb_count' => 0,
            ])->save();
    
            // ユーザーの論理削除
            $authUser->delete();
    
            return response()->json([
                'message' => 'データは削除され、ユーザーは論理削除されました'
            ]);
    
        } catch (\Exception $e) {
            Log::channel('custom')->error(__FUNCTION__ . ' 例外発生', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return response()->json(['error' => 'Internal Server Error'], 500);
    
        } finally {
            Log::channel('custom')->info(__FUNCTION__ . ' END');
        }
    }    
}
