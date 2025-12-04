<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <div>
        @if (session('redirect_qr'))
        <div style="margin-left: 50px">
            <span>{{ session('redirect_qr') }}</span>
        </div>
    @endif
    </div>
</body>
</html>
