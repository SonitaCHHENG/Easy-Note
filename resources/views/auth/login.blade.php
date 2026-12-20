<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Easy Note</title>
</head>
<body>
    
    <h1>Easy Note</h1>
    <h2>Create an Account</h2>

    <form action="/register" method="Post">
        @csrf 

        <div>
            <label>Name</label>
            <input type="text" name="name" value="{{old ('name')}}" required>

            @error('name')
                <p>{{ $message}}</p>
            @enderror
        </div>

        <div>
            <label>Email</label>
            <input type="email" name="email" value="{{old('email')}}" required>
            @error('email')
                <p>{{$message}}</p>
            @enderror
        </div>

        <div>
            <label>Password</label>
            <input type="password" name = "password" required>
        </div>

        <div>
            <label>Confirm Password</label>
            <input type="password" name="password_confirmation" required>
        </div>

        <button type = "subit"> Register </button>

    </form>

    <p>
        Already have an account?
        <a href="/login"> Login here</a>
    </p>
</body>
</html>