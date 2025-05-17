<?php

/**
 * ---------------------------------------------------------------------------
 * File: CustomVerifyEmail.php
 * Description: Custom notification for email verification with personalized message
 *              and custom URL base override for the verification link.
 * Author: gysnet
 * Created: 2025-05-10
 * Copyright: (c) 2025 gysnet All rights reserved.
 * ---------------------------------------------------------------------------
 */

namespace App\Notifications;

use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\Facades\URL;

class CustomVerifyEmail extends VerifyEmail
{
    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('メール認証のお願い')
            ->greeting('こんにちは、' . $notifiable->name . '様')
            ->line('この度は、MyClipBoarderにご登録いただき誠にありがとうございます。')
            ->line('認証URLをお知らせします。')
            ->line('下記の「認証する」ボタンやリンクをクリックして、メールアドレスの認証を行ってください。')
            ->action('認証する', $this->verificationUrl($notifiable))
            ->line('この操作は1時間以内に行ってください。')
            ->line('もしこの操作に心当たりがない場合は、このメールを無視してください。');
    }

    protected function verificationUrl($notifiable)
    {
        // // 一時的に URL のベースを変更する
        // $originalUrl = config('app.url');
        // config(['app.url' => 'http://clipboarder.yoshihamkorori.local']);

        $temporarySignedURL = URL::temporarySignedRoute(
            'verification.verify',
            now()->addMinutes(60),
            [
                'id' => $notifiable->getKey(),
                'hash' => sha1($notifiable->getEmailForVerification()),
            ]
        );

        // // ここで元に戻す
        // config(['app.url' => $originalUrl]);

        return $temporarySignedURL;
    }
}
