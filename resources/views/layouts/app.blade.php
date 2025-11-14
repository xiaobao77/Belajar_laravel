<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    {{-- Mengambil Judul dari halaman yang memanggil --}}
    <title>@yield('title', 'App')</title> 

    {{-- Link CSS Eksternal (Sakura CSS) --}}
    <link rel="stylesheet" href="https://unpkg.com/sakura.css/css/sakura.css">

    <style>
        {{-- Styling untuk container utama --}}
        .container { 
            max-width: 980px; 
            margin: 2rem auto; 
        }

        {{-- Styling untuk Navigasi --}}
        .nav {
            display: flex; 
            flex-wrap: wrap; 
            gap: .75rem; 
            align-items: center; 
        }

        .nav > .right { 
            margin-left: auto; 
            display: flex; 
            gap: .75rem; 
            align-items: center; 
        }

        .nav > .active { 
            font-weight: 700; 
            text-decoration: underline; 
        }

        {{-- Styling untuk elemen card --}}
        .card {
            border: 1px solid #c5c5c5;
            border-radius: .5rem;
            padding: 1rem 1.25rem;
            background: #f6f6f6; 
            display: grid; 
            gap: 1rem;
        }

        {{-- Styling untuk pesan error dan flash message --}}
        .flash { 
            padding: .6rem; 
            border-radius: .4rem; 
            background: #f6f6f6;
        }

        .flash.error { 
            background: #fcc; 
            color: #c00; 
            border: 1px solid #c00;
        }

        .muted { 
            color: #666; 
            font-size: .95rem; 
        }

        .row { 
            display: grid; 
            gap: 1.5rem; 
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); 
        }
    </style>
</head>
<body>
    <div class="container">
        {{-- Memuat komponen navigasi dari partials/nav.blade.php --}}
        @include('partials.nav') 

        <main class="row">
            {{-- Bagian ini diisi oleh konten dari halaman anak (login, home, dashboard) --}}
            @yield('content') 
        </main>

        <footer style="margin-top: 2rem">
            <hr>
            <div class="muted">© Footer</div>
        </footer>
    </div>
</body>
</html>