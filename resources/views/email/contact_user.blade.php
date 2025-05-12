<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>【MyClipboarder】お問い合わせありがとうございます</title>
</head>
<body>
    <h2>MyClipboarderに関するお問い合わせありがとうございます</h2>
    <p>{!! nl2br(e($name)) !!} 様</p>
    <p>以下の内容でお問い合わせを受け付けました。</p>
    <p><strong>メールアドレス：</strong>{!! nl2br(e($email)) !!}</p>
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
    <p>お問い合わせいただきありがとうございました。お返事には少々お時間をいただく場合がございますことをご了承ください。</p>
</body>
</html>
