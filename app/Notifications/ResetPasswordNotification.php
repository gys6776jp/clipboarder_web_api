<?php

/**
 * ---------------------------------------------------------------------------
 * File: ResetPasswordNotification.php
 * Description: Custom password reset notification with email verification,
 *              signed reset URL, and graceful handling for non-existent users.
 * Author: gysnet
 * Created: 2025-05-10
 * Copyright: (c) 2025 gysnet All rights reserved.
 * ---------------------------------------------------------------------------
 */

namespace App\Notifications;

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\Facades\URL;

class ResetPasswordNotification extends ResetPassword
{
    public function toMail($notifiable)
    {
        $email = $notifiable->getEmailForPasswordReset();
    
        // メールアドレスがデータベースに存在するか確認
        $user = User::where('email', $email)->first();
    
        if (!$user) {
            // メールアドレスが見つからない場合の処理
            // 例えば、メールアドレスが存在しない場合、リンクを送信しない、またはエラーメッセージを表示するなど
            return;
        }
    
        // メールアドレスが存在する場合、署名付きURLを生成
        $resetUrl = URL::temporarySignedRoute(
            'password.reset', // ルート名
            now()->addMinutes(60), // 有効期限
            [
                'token' => $this->token,
                'email' => $email,
            ]
        );
    
        return (new MailMessage)
            ->subject('【パスワード再設定】リンクのご案内')
            ->line('以下のボタンをクリックして、パスワードの再設定を行ってください。')
            ->action('パスワードを再設定する', $resetUrl)
            ->line('このリンクは60分後に期限切れになります。')
            ->line('この操作に心当たりがない場合は、このメールを無視してください。');
    }
}
