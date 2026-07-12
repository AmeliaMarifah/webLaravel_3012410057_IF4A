<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>@yield('title')</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Merriweather:wght@700;900&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
<style>
    :root{
        --brand-red:#d1220f;
        --brand-dark:#161616;
        --ink:#1a1a1a;
        --muted:#6b6b6b;
        --bg-soft:#f6f5f3;
        --border-soft:#e7e5e1;
    }
    body{
        font-family:'Inter', sans-serif;
        color:var(--ink);
        background:#fff;
    }
    h1,h2,h3,h4,.headline-font{
        font-family:'Merriweather', serif;
    }
    a{ text-decoration:none; }

    /* Topbar */
    .topbar{
        background:var(--brand-dark);
        color:#ddd;
        font-size:.78rem;
    }
    .topbar a{ color:#ddd; }

    /* Navbar */
    .navbar-portal{
        background:#fff;
        border-bottom:3px solid var(--brand-red);
    }
    .brand-logo{
        font-family:'Merriweather', serif;
        font-weight:900;
        font-size:1.7rem;
        color:var(--ink);
        letter-spacing:-.5px;
    }
    .brand-logo span{ color:var(--brand-red); }
    .nav-portal .nav-link{
        color:var(--ink);
        font-weight:600;
        font-size:.9rem;
        text-transform:uppercase;
        letter-spacing:.03em;
        padding:.5rem .85rem !important;
    }
    .nav-portal .nav-link:hover{ color:var(--brand-red); }

    /* Hero / Headline */
    .headline-card{
        position:relative;
        border-radius:.5rem;
        overflow:hidden;
        color:#fff;
        min-height:420px;
        display:flex;
        align-items:flex-end;
    }
    .headline-card img{
        position:absolute; inset:0; width:100%; height:100%; object-fit:cover; z-index:0;
    }
    .headline-card::after{
        content:"";
        position:absolute; inset:0;
        background:linear-gradient(180deg, rgba(0,0,0,0) 30%, rgba(0,0,0,.85) 100%);
        z-index:1;
    }
    .headline-card .headline-body{ position:relative; z-index:2; padding:2rem; }
    .badge-category{
        background:var(--brand-red);
        color:#fff;
        font-weight:700;
        font-size:.72rem;
        text-transform:uppercase;
        letter-spacing:.05em;
        padding:.35em .7em;
        border-radius:.25rem;
    }
    .headline-card h1{
        font-size:1.9rem;
        line-height:1.25;
        font-weight:900;
        margin:.6rem 0 .5rem;
    }
    .meta-info{ font-size:.82rem; color:var(--muted); }
    .headline-card .meta-info{ color:#e4e4e4; }

    /* News cards */
    .news-card{
        border:1px solid var(--border-soft);
        border-radius:.5rem;
        overflow:hidden;
        height:100%;
        transition:box-shadow .15s ease, transform .15s ease;
        background:#fff;
    }
    .news-card:hover{
        box-shadow:0 .5rem 1.2rem rgba(0,0,0,.08);
        transform:translateY(-2px);
    }
    .news-card img{
        width:100%; height:180px; object-fit:cover;
    }
    .news-card .card-body{ padding:1rem 1.1rem 1.2rem; }
    .news-card .card-title{
        font-family:'Merriweather', serif;
        font-weight:700;
        font-size:1.02rem;
        line-height:1.35;
        color:var(--ink);
    }
    .news-card:hover .card-title{ color:var(--brand-red); }
    .news-card .excerpt{
        font-size:.86rem;
        color:var(--muted);
    }
    .section-title{
        border-left:5px solid var(--brand-red);
        padding-left:.6rem;
        font-weight:900;
        font-size:1.15rem;
        text-transform:uppercase;
        letter-spacing:.03em;
        margin-bottom:1.25rem;
    }

    /* Footer */
    footer.site-footer{
        background:var(--brand-dark);
        color:#bbb;
        font-size:.85rem;
    }
    footer.site-footer a{ color:#ddd; }
    footer.site-footer h6{
        color:#fff;
        font-family:'Merriweather', serif;
        text-transform:uppercase;
        font-size:.85rem;
        letter-spacing:.05em;
        margin-bottom:1rem;
    }
</style>
@stack('styles')
</head>
<body>

<div class="topbar py-1">
    <div class="container d-flex justify-content-between">
        <span>{{ now()->translatedFormat('l, d F Y') }}</span>
        <span><i class="bi bi-broadcast"></i> Portal Berita Terpercaya &amp; Terkini</span>
    </div>
</div>

<nav class="navbar navbar-expand-lg navbar-portal py-3 sticky-top">
    <div class="container">
        <a class="brand-logo" href="{{ url('/') }}">Kabar<span>Burung</span></a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navPortal">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse justify-content-end" id="navPortal">
            <ul class="navbar-nav nav-portal">
                <li class="nav-item"><a class="nav-link" href="{{ url('/') }}">Beranda</a></li>
                <li class="nav-item"><a class="nav-link" href="#">Nasional</a></li>
                <li class="nav-item"><a class="nav-link" href="#">Teknologi</a></li>
                <li class="nav-item"><a class="nav-link" href="#">Olahraga</a></li>
                <li class="nav-item"><a class="nav-link" href="#">Ekonomi</a></li>
                @auth
                    <li class="nav-item"><a class="nav-link" href="{{ url('/home') }}">Akun</a></li>
                @else
                    <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Masuk</a></li>
                @endauth
            </ul>
        </div>
    </div>
</nav>

<main>
@yield('body')
</main>

<footer class="site-footer pt-5 pb-4 mt-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4">
                <div class="brand-logo mb-2" style="color:#fff;">Kabar<span>Burung</span></div>
                <p>Portal berita yang menyajikan informasi terkini, akurat, dan terpercaya seputar nasional, teknologi, olahraga, ekonomi, hingga gaya hidup.</p>
            </div>
            <div class="col-lg-2 col-6">
                <h6>Kanal</h6>
                <ul class="list-unstyled">
                    <li class="mb-2"><a href="#">Nasional</a></li>
                    <li class="mb-2"><a href="#">Teknologi</a></li>
                    <li class="mb-2"><a href="#">Olahraga</a></li>
                    <li class="mb-2"><a href="#">Ekonomi</a></li>
                </ul>
            </div>
            <div class="col-lg-2 col-6">
                <h6>Perusahaan</h6>
                <ul class="list-unstyled">
                    <li class="mb-2"><a href="#">Tentang Kami</a></li>
                    <li class="mb-2"><a href="#">Redaksi</a></li>
                    <li class="mb-2"><a href="#">Karier</a></li>
                </ul>
            </div>
            <div class="col-lg-4">
                <h6>Ikuti Kami</h6>
                <div class="d-flex gap-3 fs-5">
                    <a href="#"><i class="bi bi-facebook"></i></a>
                    <a href="#"><i class="bi bi-twitter-x"></i></a>
                    <a href="#"><i class="bi bi-instagram"></i></a>
                    <a href="#"><i class="bi bi-youtube"></i></a>
                </div>
            </div>
        </div>
        <hr class="border-secondary mt-4">
        <p class="text-center mb-0">&copy; {{ date('Y') }} KabarBurung. Dibuat untuk keperluan tugas Dasar Laravel.</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
