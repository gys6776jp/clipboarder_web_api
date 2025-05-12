<?php

/**
 * ---------------------------------------------------------------------------
 * File: ContactMail.php
 * Description: Mailable class for handling contact form submissions. Sends
 *              emails to both the site administrator (with attachments) and
 *              the user (without attachments).
 * Author: gysnet
 * Created: 2025-05-10
 * Copyright: (c) 2025 gysnet All rights reserved.
 * ---------------------------------------------------------------------------
 */

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ContactMail extends Mailable
{
    use Queueable, SerializesModels;

    public $name;
    public $email;
    public $contactMessage;
    public $files;
    public $isAdmin;
    public $userId;
    public $userName;

    public function __construct(
        string $name,
        string $email,
        string $contactMessage,
        array $files = [],
        bool $isAdmin = false,
        ?int $userId = null,
        ?string $userName = null,
    ) {
        $this->name = $name;
        $this->email = $email;
        $this->contactMessage = $contactMessage;
        $this->files = $files;
        $this->isAdmin = $isAdmin;
        $this->userId = $userId;
        $this->userName = $userName;
    }

    public function build()
    {
        // 管理者向けメール
        if ($this->isAdmin) {
            $mail = $this->subject('【MyClipboarder】新しいお問い合わせ（管理者向け）')
                         ->view('email.contact_admin') // 管理者向けテンプレート
                         ->with([
                             'name' => $this->name,
                             'email' => $this->email,
                             'userId' => $this->userId,
                             'userName' => $this->userName,
                             'contactMessage' => $this->contactMessage,
                             'files' => $this->files,
                         ]);

            // 添付ファイルがあれば添付
            foreach ($this->files as $file) {
                $mail->attach($file->getRealPath(), [
                    'as' => $file->getClientOriginalName(),
                    'mime' => $file->getMimeType(),
                ]);
            }

        } else {
            // 送信者向けメール
            $mail = $this->subject('【MyClipboarder】お問い合わせありがとうございます')
                         ->view('email.contact_user') // 送信者向けテンプレート
                         ->with([
                             'name' => $this->name,
                             'email' => $this->email,
                             'contactMessage' => $this->contactMessage,
                             'files' => $this->files,
                         ]);
        }

        return $mail;
    }
}
