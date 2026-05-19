<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="icon" type="image/pgn" href="{{ asset('domingshub.png') }}">
</head>
<body>
    @yield('AuthContent')    
    <x-flash-message />
</body>
</html>