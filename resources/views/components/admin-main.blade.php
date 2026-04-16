<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>SKANEGU | {{ $title ?? 'Page' }}</title>
    <link rel="stylesheet" href="{{ asset('assets/vendor/bootstrap/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendor/fontawesome/all.min.css') }}">
</head>

<body>
    <main>
        {{ $slot }}
    </main>

    <script src="{{ asset('assets/vendor/bootstrap/bootstrap.min.js') }}"></script>
     <script src="{{ asset('assets/vendor/fontawesome/all.min.js') }}"></script>
</body>

</html>
