<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student System</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">
    <!-- Outer Box -->
    <div class="flex w-11/12 max-w-6xl min-h-[600px] bg-white rounded-xl shadow-2xl overflow-hidden border border-orange-200">
        <!-- Left Side -->
        <div class="w-1/2 bg-gradient-to-br from-orange-600 via-yellow-500 to-amber-400 flex items-center justify-center text-white p-10">
            <div class="text-center">
                <h1 class="text-4xl font-bold mb-4">Welcome to Student System</h1>
                <p class="text-lg opacity-90">Where learning meets simplicity and style.</p>
            </div>
        </div>

        <!-- Right Side -->
        <div class="w-1/2 flex items-center justify-center bg-white p-10">
            <div class="text-center space-y-6">
                <h2 class="text-2xl font-semibold text-gray-800">Get Started</h2>
                <p class="text-gray-600">Choose your next step below:</p>
                <div class="space-x-4">
                    <a href="{{ route('login') }}" class="bg-orange-600 hover:bg-orange-500 text-white font-semibold py-2 px-6 rounded-lg shadow-lg shadow-orange-300/50 transition duration-200 ease-in-out">
                        Log In
                    </a>
                    <a href="{{ route('register') }}" class="bg-white border border-orange-500 text-orange-600 font-semibold py-2 px-6 rounded-lg hover:bg-orange-50 transition duration-200 ease-in-out">
                        Register
                    </a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
