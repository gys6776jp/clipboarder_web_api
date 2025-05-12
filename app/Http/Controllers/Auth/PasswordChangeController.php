<?php

/**
 * ---------------------------------------------------------------------------
 * File: PasswordChangeController.php
 * Description: Handles user password change functionality.
 * Author: gysnet
 * Created: 2025-05-10
 * Copyright: (c) 2025 gysnet All rights reserved.
 * ---------------------------------------------------------------------------
 */

namespace App\Http\Controllers\Auth;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;

class PasswordChangeController extends Controller
{
    public function change(Request $request)
    {
        Log::channel('custom')->info(__FUNCTION__ . ' START');

        try {
            // バリデーション
            $validator = Validator::make($request->all(), [
                'current_password' => 'required|string',
                'new_password' => 'required|string|min:8|confirmed',
            ]);

            if ($validator->fails()) {
                Log::channel('custom')->warning(__FUNCTION__ . ' バリデーションエラー', [
                    'errors' => $validator->errors()->all(),
                ]);
                return response()->json([
                    'message' => 'バリデーションエラー',
                    'errors' => $validator->errors(),
                ], 422);
            }

            $user = $request->user();
            Log::channel('custom')->info(__FUNCTION__ . ' USER_INFO', ['user_id' => $user->id]);

            // 現在のパスワードが正しいか確認
            if (!Hash::check($request->current_password, $user->password)) {
                Log::channel('custom')->warning(__FUNCTION__ . ' 現在のパスワード不正');
                return response()->json([
                    'message' => '現在のパスワードが正しくありません',
                ], 403);
            }

            // パスワードを更新
            $user->password = Hash::make($request->new_password);
            $user->save();

            return response()->json(['message' => 'パスワードを変更しました']);
        } catch (\Exception $e) {
            Log::channel('custom')->error(__FUNCTION__ . ' エラー', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return response()->json(['error' => 'Internal Server Error'], 500);
        } finally {
            Log::channel('custom')->info(__FUNCTION__ . ' END');
        }
    }
}
