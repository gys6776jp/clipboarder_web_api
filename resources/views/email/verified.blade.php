<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>メール認証完了</title>
    <script>
        const params = new URLSearchParams(window.location.search);
        const ROUTE_TYPE_REGISTER = "register";
        const ROUTE_TYPE_FORGOT = "forgot";
        const routeType = params.has('route') ? params.get('route') : ROUTE_TYPE_REGISTER;
        const token = params.has('token') ? params.get('token') : "";
        const email = params.has('email') ? params.get('email') : "";
        let redirectUrl = "";
        if (ROUTE_TYPE_REGISTER === routeType) {
            redirectUrl = "{{ config('app.url') }}";
        } else if (ROUTE_TYPE_FORGOT === routeType) {
            redirectUrl = "{{ config('app.url') }}/input-new-pw?token=" + token + "&email=" + email;
        } else {
            redirectUrl = "{{ config('app.url') }}";
        }

        // 3秒後に指定されたURLへリダイレクト
        setTimeout(function() {
            window.location.href = redirectUrl;
        }, 3000);

        function redirectNow() {
            window.location.href = redirectUrl;
        }
    </script>
</head>
<body>
    @if (session('status'))
        <div style="background-color: #cce5ff; padding: 10px; border: 1px solid #b8daff; color: #004085;">
            {{ session('status') }}
        </div>
    @endif

    <p>3秒後に指定されたページへ移動します...</p>
    <button onclick="redirectNow()" style="margin-top: 10px;">すぐにページへ進む</button>
</body>
</html>
