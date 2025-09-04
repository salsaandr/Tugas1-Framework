<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laravel</title>
    @vite(['resources/css/app.css', 'resources/js/app.js']) 
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <a href="{{ url('/home') }}" class="nav-link">Home</a>
            <a href="{{ url('/laravel') }}" class="nav-link">Laravel</a>
        </div>
    </nav>

    <main class="container content">
        <div class="hero">
            <img src="{{ asset('https://cdn.sanity.io/images/8edntncj/production/f160d852408b9edc8eab0deb188bf8aeb57f892d-2200x1100.png?rect=275,0,1650,1100&w=600&h=400') }}" alt="Logo Laravel" class="hero-img">
        </div>

        <h1 class="title">Apa Itu Laravel?</h1>
        <p>Laravel adalah <b>framework aplikasi web berbasis PHP</b> yang dirancang untuk mempermudah developer membangun aplikasi modern.</p>

        <h2 class="subtitle">Fitur Utama Laravel</h2>
        <ul class="feature-list">
            <li><b>MVC (Model-View-Controller) →</b> membuat kode lebih rapi dan terstruktur.</li>
            <li><b>Sintaks elegan & ekspresif →</b> mudah dibaca dan dipelihara.</li>
            <li><b>Routing sederhana →</b> memetakan URL ke fungsi/aksi dengan mudah.</li>
            <li><b>ORM Eloquent →</b> interaksi dengan database tanpa query SQL mentah.</li>
            <li><b>Fitur bawaan lengkap →</b> autentikasi, session, middleware, Blade template, API, queue, dan testing.</li>
            <li><b>Ekosistem luas →</b> banyak package tersedia untuk berbagai kebutuhan.</li>
            <li><b>Komunitas besar →</b> dokumentasi dan dukungan komunitas melimpah.</li>
        </ul>

        <p class="conclusion">
            Singkatnya, <i>Laravel</i> adalah alat bantu yang mempercepat dan mempermudah pembuatan aplikasi web dengan PHP, sehingga hasilnya lebih rapi, aman, dan modern.
        </p>
    </main>

    <footer class="footer">
        <p>© 2025 MyLaravel Project</p>
    </footer>
</body>
</html>
