<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="icon" type="img/png" href="{{ asset('domingshub.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>

<body>
    <x-header />
    <div class="flex h-[calc(100vh-72px)]">
        <x-nav-sidemenu />
        @yield('MailboxContent')
    </div>
    
    <x-compose />
    <x-flash-message />
    <x-phone />
    <x-verify-phone />
</body>

</html>