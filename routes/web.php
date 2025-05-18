<?php

use Illuminate\Auth\Events\Verified;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\URL;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Password;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/web/email/verify/{id}/{hash}', function (Request $request, $id, $hash) {
    // リクエストが正しい署名かチェック
    if (! URL::hasValidSignature($request)) {
        Log::channel('custom')->warning(__FUNCTION__ . ' URLの署名が無効');
        abort(403, 'URLの署名が無効です。');
    }

    $user = User::withTrashed()->findOrFail($id);

    if (! hash_equals((string) $hash, sha1($user->getEmailForVerification()))) {
        Log::channel('custom')->warning(__FUNCTION__ . ' 無効な認証リンク');
        abort(403, '無効な認証リンクです。');
    }

    if (! $user->hasVerifiedEmail()) {
        $user->markEmailAsVerified();
        event(new Verified($user));
    }

    // 認証が完了したので、ログイン画面へリダイレクト
    return redirect('/web/email/verified?route=register')->with('status', 'メール認証が完了しました。ログインしてください。');
})->name('verification.verify');
Route::get('/web/email/verified', function () {
    return view('email.verified');
});

// パスワードリセットリンクの確認ルート
Route::get('/web/password/reset/{token}', function (Request $request, $token) {
    if (!URL::hasValidSignature($request)) {
        Log::channel('custom')->warning(__FUNCTION__ . ' URLの署名が無効');
        abort(403, 'URLの署名が無効です。');
    }

    $email = $request->query('email');
    $user = User::where('email', $email)->first();

    if (!$user || !Password::broker()->tokenExists($user, $token)) {
        Log::channel('custom')->warning(__FUNCTION__ . ' トークンまたはメールアドレスが無効');
        abort(403, '無効なトークンまたはメールアドレスです。');
    }

    return redirect('/web/email/verified?route=forgot&token=' . urlencode($token) . '&email=' . urlencode($email))
    ->with('status', 'メール認証が完了しました。パスワードを再設定してください。');
})->name('password.reset');
