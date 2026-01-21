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
            <div class="min-h-screen bg-gray-50 flex items-center justify-center p-4">
                <div class="bg-white shadow-md rounded-lg p-6 text-center w-80">
                    <h2 class="text-xl font-semibold mb-4 text-gray-800">Scan Me</h2>
                    <span>{{ session('redirect_qr') }}</span>
                    <p class="text-sm text-gray-600 mt-3">
                        Open with your camera to access.
                    </p>
                </div>
            </div>
        @endif
    </div>
</body>

</html>
