@props(['title' => null, 'noindex' => false])
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @if ($noindex)
        <meta name="robots" content="noindex, nofollow">
    @endif
    {{-- Animasi muncul-saat-digulir hanya aktif bila JavaScript berjalan. Jika tidak jalan dalam 3 detik, semua isi ditampilkan. --}}
    <script>
        document.documentElement.classList.add('js');
        setTimeout(function() {
            if (!document.documentElement.hasAttribute('data-reveal-ready')) {
                document.documentElement.classList.add('no-reveal');
            }
        }, 3000);
    </script>
    <title>{{ $title ? $title . ' | ' . config('app.name') : config('app.name') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Playfair+Display:wght@600;700&display=swap"
        rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-white antialiased">
    {{ $slot }}
</body>

</html>
