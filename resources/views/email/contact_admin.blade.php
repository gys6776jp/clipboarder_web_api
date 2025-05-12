<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>新しいお問い合わせ（管理者向け）</title>
</head>
<body>
    <h2>新しいお問い合わせ</h2>
    <p><strong>名前：</strong>{!! nl2br(e($name)) !!}</p>
    <p><strong>メールアドレス：</strong>{!! nl2br(e($email)) !!}</p>
    <p><strong>ユーザID：</strong>{{ $userId ? $userId : '無し' }}</p>
    <p><strong>ユーザ名：</strong>{{ $userName ? $userName : '無し' }}</p>
    <p><strong>メッセージ：</strong><br>
    {!! nl2br(e($contactMessage)) !!}</p>
    @if(count($files) > 0)
        <h3>添付ファイル:</h3>
        <ul>
            @foreach($files as $file)
                <li>{{ $file->getClientOriginalName() }}</li>
            @endforeach
        </ul>
    @endif
</body>
</html>
