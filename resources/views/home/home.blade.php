<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=h, initial-scale=1.0">
    <title>Home</title>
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
        <h1 class="title">Framework Web</h1>
        <p class="conclusion">Framework web adalah <b>kerangka kerja</b> yang membantu developer membangun website atau aplikasi web dengan lebih cepat, terstruktur, dan mudah dipelihara ibaratnya seperti pondasi dan peralatan siap pakai, sehingga tidak perlu membuat semuanya dari nol. </p>

        <h2 class="subtitle">Manfaat Framework Web</h2>
        <ul class="feature-list">
            <li><b>Mempercepat pengembangan</b> -- sudah ada fitur dasar seperti routing, autentikasi, dan koneksi database.</li>
            <li><b>Kode lebih terstruktur</b> -- mudah dibaca, dipahami dan dipelihara.</li>
            <li><b>Keamanan lebih baik</b> -- banyak Framework melindungi dari SQL injection, XSS, CSRF, dll.</li>
            <li><b>Mendukung kerja tim</b> -- standar penulisan kode jelas sehingga memudahkan kolaborasi.</li>
        </ul>

        <h2 class="subtitle">Contoh Framework Web Populer</h2>
        <ul class="feature-list">
            <li>Laravel (PHP)</li>
            <li>Django (Python)</li>
            <li>Express.js (Node.js)</li>
            <li>Spring Book (Java)</li>
            <li>React.js (JavaScript - Frontend)</li>
        </ul>
    </main>

    <footer class="footer">
        <p>© 2025 MyLaravel Project</p>
    </footer>

</body>
</html>