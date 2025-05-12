<?php

/**
 * ---------------------------------------------------------------------------
 * File: ContactController.php
 * Description: Handles the contact form submission, including validating input,
 *              sending confirmation emails to both the user and admin, and
 *              attaching files if provided.
 * Author: gysnet
 * Created: 2025-05-10
 * Copyright: (c) 2025 gysnet All rights reserved.
 * ---------------------------------------------------------------------------
 */

namespace App\Http\Controllers;

use App\Mail\ContactMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;

class ContactController extends Controller
{
    public function contact(Request $request)
    {
        Log::channel('custom')->info(__FUNCTION__ . ' START');

        try {
            // バリデーション
            $validator = Validator::make($request->all(), [
                'name' => 'required|string|max:255',
                'email' => 'required|email',
                'contact_message' => 'required|string',
                'images' => 'nullable|array|max:4',
                'images.*' => 'file|mimes:jpg,jpeg,png|max:10240',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'error' => $validator->errors(),
                ], 400);
            }

            $name = $request->input('name');
            $email = $request->input('email');
            $contactMessage = $request->input('contact_message');
            $files = $request->hasFile('images') ? $request->file('images') : [];

            // 認証済みユーザ情報（いなければ null）
            $authUser = $request->user();
            Log::channel('custom')->info(__FUNCTION__ . ' EMAIL_INFO', ['email' => $request->email]);
            Log::channel('custom')->info(__FUNCTION__ . ' USER_INFO', ['user_id' => $authUser->id]);

            $adminEmail = config('mail.admin_email');

            // 管理者宛てメール送信（添付あり）
            Mail::to($adminEmail)->send(
                new ContactMail(
                    name: $name,
                    email: $email,
                    contactMessage: $contactMessage,
                    files: $files,
                    isAdmin: true,
                    userId: $authUser?->id,
                    userName: $authUser?->name,
                )
            );

            // ユーザー宛てメール送信（添付なし）
            Mail::to($email)->send(
                new ContactMail(
                    name: $name,
                    email: $email,
                    contactMessage: $contactMessage,
                    files: $files,
                    isAdmin: false
                )
            );

            return response()->json([
                'message' => 'お問い合わせを受け付けました。',
            ], 200);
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
