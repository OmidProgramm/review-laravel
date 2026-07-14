<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="{{ asset('front/assets/css/form.css')}}">
    <title>Register</title>
</head>
<body>
    
    <h1>Create Account</h1>

    <div class="responsive-form">
        <form action="/register" method="POST">
            @csrf
            <label for="name">Name:</label>
            <input type="text" id="name" name="name" placeholder="Your name">

            <label for="email">Email:</label>
            <input type="email" id="email" name="email" placeholder="Your email">

            <label>Password</label><br>
            <input type="password" name="password">

            <input type="submit" value="Register">
        </form>
    </div>
</body>
</html>