
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Easy Note</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 text-gray-800 min-h-screen flex items-center justify-center">

    <div class="bg-white p-8 rounded-xl shadow-sm w-full max-w-md">
        <h1 class="text-3xl font-bold text-center text-gray-900 mb-2">Easy Note</h1>
        <p class="text-gray-500 text-center mb-6">Create your account</p>

        <form action="/register" method="POST">
            @csrf

            <label class="block mb-2">Name</label>
            <input type="text" name="name" required
                class="w-full border rounded-lg px-3 py-2 mb-4">

            <label class="block mb-2">Email</label>
            <input type="email" name="email" required
                class="w-full border rounded-lg px-3 py-2 mb-4">

            <label class="block mb-2">Password</label>
            <input type="password" name="password" required
                class="w-full border rounded-lg px-3 py-2 mb-4">

            <label class="block mb-2">Confirm Password</label>
            <input type="password" name="password_confirmation" required
                class="w-full border rounded-lg px-3 py-2 mb-5">

            <button type="submit"
                class="w-full bg-blue-600 hover:bg-blue-700 text-white py-2 rounded-lg">
                Register
            </button>
        </form>

        <p class="text-center text-sm text-gray-500 mt-5">
            Already have an account?
            <a href="/login" class="text-blue-600 hover:underline">Login</a>
        </p>
    </div>

</body>
</html>
