
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Easy Note</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 min-h-screen flex items-center justify-center">

    <div class="bg-white p-8 rounded-xl shadow-sm w-full max-w-md">
        <h1 class="text-3xl font-bold text-center mb-2">Easy Note</h1>
        <h2 class="text-gray-500 text-center mb-6">Welcome Back</h2>

        <form action="/login" method="POST">
            @csrf

            <label class="block mb-2">Email</label>
            <input type="email" name="email" required
                class="w-full border rounded-lg px-3 py-2 mb-4">

            <label class="block mb-2">Password</label>
            <input type="password" name="password" required
                class="w-full border rounded-lg px-3 py-2 mb-5">

            <button type="submit"
                class="w-full bg-blue-600 text-white py-2 rounded-lg">
                Login
            </button>
        </form>

        <p class="text-center text-sm mt-5">
            Don't have an account?
            <a href="/register" class="text-blue-600">Register here</a>
        </p>
    </div>

</body>
</html>
