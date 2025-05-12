<?php

/**
 * ---------------------------------------------------------------------------
 * File: PasswordResetController.php
 * Description: Handles password reset functionality, including sending reset link
 *              and resetting the user's password.
 * Author: gysnet
 * Created: 2025-05-10
 * Copyright: (c) 2025 gysnet All rights reserved.
 * ---------------------------------------------------------------------------
 */

namespace App\Http\Controllers\Auth;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Hash;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Log;

class PasswordResetController extends Controller
{
    public function sendResetPasswordEmail(Request $request)
    {
        Log::channel('custom')->info(__FUNCTION__ . ' START');

        try {
            $request->validate(['email' => 'required|email']);

            Log::channel('custom')->info(__FUNCTION__ . ' EMAIL_INFO', ['email' => $request->email]);
            $status = Password::sendResetLink(
                $request->only('email')
            );

            return $status === Password::RESET_LINK_SENT
                ? response()->json(['message' => __($status)], 200)
                : response()->json(['message' => __($status)], 400);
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

    public function reset(Request $request)
    {
        Log::channel('custom')->info(__FUNCTION__ . ' START');

        try {
            $request->validate([
                'token' => 'required',
                'email' => 'required|email',
                'password' => 'required|confirmed|min:8',
            ]);

            Log::channel('custom')->info(__FUNCTION__ . ' EMAIL_INFO', ['email' => $request->email]);
            $status = Password::reset(
                $request->only('email', 'password', 'password_confirmation', 'token'),
                function (User $user, string $password) {
                    $user->forceFill([
                        'password' => Hash::make($password),
                    ])->save();
                }
            );

            return $status === Password::PASSWORD_RESET
                ? response()->json(['message' => __($status)], 200)
                : response()->json(['message' => __($status)], 400);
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
