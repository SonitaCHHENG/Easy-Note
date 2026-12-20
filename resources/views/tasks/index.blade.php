<!DOCTYPE html>
<html>
<head>
    <title>Easy Note</title>
</head>
<body>
    <h1>Welcome to Easy Note!</h1>
    <p>You are logged in.</p>

    <form action="/logout" method="POST">
        @csrf
        <button type="submit">Logout</button>
    </form>
</body>
</html>