<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Perpustakaan</title>
</head>
<body style="margin:0; font-family:Arial, sans-serif;">

    <nav style="background-color:#007bff; color:white; padding:15px;">
        <strong>Perpustakaan</strong>
    </nav>

    <main style="padding:20px;">
        @yield('content')
    </main>

   {{-- footer --}}


    <footer style="background-color:gray; text-align:center; padding:10px; position:fixed; bottom:0; width:100%;">
        &copy; {{ date('Y') }} Perpustakaan. All rights reserved.
    </footer>



{{-- end footer --}}

</body>
</html>
