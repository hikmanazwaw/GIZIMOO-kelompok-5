<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f6f8f1">
    <meta name="description" content="GIZIMOO membantu keluarga memantau status gizi ibu hamil dan balita, mengingat jadwal imunisasi, serta terhubung dengan Posyandu dan bidan desa.">
    <title>GIZIMOO — Pantau sehat ibu dan si kecil</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --green: #214f39;
            --green-dark: #173c2a;
            --lime: #d3ef87;
            --cream: #f6f8f1;
            --ink: #20342a;
            --muted: #718078;
            --line: #e8eee4;
        }

        html {
            scroll-behavior: smooth;
            scroll-padding-top: 88px;
        }

        body {
            color: var(--ink);
            font-family: "DM Sans", sans-serif;
            background: #fff;
        }

        h1, h2, h3, h4, .navbar-brand {
            font-family: "Manrope", sans-serif;
        }

        .navbar {
            background: rgba(255, 255, 255, .94);
            backdrop-filter: blur(14px);
        }

        .navbar-brand {
            color: var(--green);
            font-size: 1.45rem;
            font-weight: 800;
            letter-spacing: -.08em;
        }

        .brand-leaf {
            display: inline-flex;
            width: 31px;
            height: 31px;
            align-items: center;
            justify-content: center;
            margin-right: .4rem;
            border-radius: 11px;
            color: var(--green);
            background: var(--lime);
            font-size: 1rem;
            vertical-align: 2px;
        }

        .nav-link {
            color: #53645a;
            font-size: .94rem;
            font-weight: 600;
        }

        .nav-link:hover, .nav-link:focus {
            color: var(--green);
        }

        .btn-gizimoo {
            padding: .8rem 1.25rem;
            border: 0;
            border-radius: 999px;
            color: #fff;
            background: var(--green);
            font-weight: 700;
            transition: background .2s ease, transform .2s ease;
        }

        .btn-gizimoo:hover, .btn-gizimoo:focus {
            color: #fff;
            background: var(--green-dark);
            transform: translateY(-2px);
        }

        .btn-outline-gizimoo {
            padding: .78rem 1.2rem;
            border: 1px solid #d5dfd4;
            border-radius: 999px;
            color: var(--green);
            font-weight: 700;
        }

        .btn-outline-gizimoo:hover {
            border-color: var(--green);
            color: var(--green-dark);
            background: #fff;
        }

        .hero {
            overflow: hidden;
            padding: 5rem 0 5.5rem;
            background:
                radial-gradient(ellipse at 82% 18%, rgba(211, 239, 135, .38), transparent 28%),
                var(--cream);
        }

        .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: .5rem;
            margin-bottom: 1rem;
            color: #597448;
            font-size: .76rem;
            font-weight: 800;
            letter-spacing: .13em;
            text-transform: uppercase;
        }

        .eyebrow-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #a4ca54;
        }

        .hero h1 {
            max-width: 590px;
            margin-bottom: 1.25rem;
            color: var(--green-dark);
            font-size: clamp(2.8rem, 5.7vw, 5rem);
            font-weight: 800;
            letter-spacing: -.075em;
            line-height: 1.05;
        }

        .hero h1 span {
            color: #78a444;
        }

        .hero-copy {
            max-width: 490px;
            color: var(--muted);
            font-size: 1.1rem;
            line-height: 1.8;
        }

        .hero-actions {
            display: flex;
            flex-wrap: wrap;
            gap: .75rem;
            margin-top: 1.8rem;
        }

        .hero-note {
            display: flex;
            align-items: center;
            gap: .7rem;
            margin-top: 1.7rem;
            color: #66776c;
            font-size: .88rem;
        }

        .hero-visual {
            position: relative;
            max-width: 550px;
            margin: 0 auto;
            padding: 1rem;
        }

        .hero-photo {
            width: 100%;
            height: 470px;
            border-radius: 45% 45% 34px 34px;
            object-fit: cover;
            box-shadow: 0 30px 70px rgba(37, 76, 52, .16);
        }

        .floating-card {
            position: absolute;
            display: flex;
            align-items: center;
            gap: .75rem;
            padding: .9rem 1rem;
            border: 1px solid rgba(255, 255, 255, .8);
            border-radius: 18px;
            background: rgba(255, 255, 255, .96);
            box-shadow: 0 15px 40px rgba(32, 52, 42, .12);
        }

        .floating-card-immunization {
            top: 3rem;
            left: -1rem;
        }

        .floating-card-growth {
            right: -.5rem;
            bottom: 2.4rem;
        }

        .floating-icon {
            display: grid;
            width: 43px;
            height: 43px;
            place-items: center;
            border-radius: 14px;
            color: var(--green);
            background: #edf5db;
            font-size: 1.2rem;
        }

        .floating-card small {
            display: block;
            color: var(--muted);
            font-size: .72rem;
        }

        .floating-card strong {
            display: block;
            color: var(--ink);
            font-size: .89rem;
        }

        .section-space {
            padding: 6rem 0;
        }

        .section-label {
            margin-bottom: .8rem;
            color: #70934c;
            font-size: .76rem;
            font-weight: 800;
            letter-spacing: .13em;
            text-transform: uppercase;
        }

        .section-title {
            color: var(--green-dark);
            font-size: clamp(2rem, 3.8vw, 3.3rem);
            font-weight: 800;
            letter-spacing: -.065em;
            line-height: 1.14;
        }

        .section-copy {
            color: var(--muted);
            font-size: 1.02rem;
            line-height: 1.8;
        }

        .about-photo-wrap {
            position: relative;
            padding: 0 1.5rem 1.5rem 0;
        }

        .about-photo {
            width: 100%;
            height: 440px;
            border-radius: 28px;
            object-fit: cover;
        }

        .about-photo-wrap::after {
            position: absolute;
            z-index: -1;
            right: 0;
            bottom: 0;
            width: 62%;
            height: 58%;
            border-radius: 25px;
            background: var(--lime);
            content: "";
        }

        .check-list {
            display: grid;
            gap: .9rem;
            margin-top: 1.6rem;
        }

        .check-item {
            display: flex;
            align-items: flex-start;
            gap: .7rem;
            color: #52635a;
            font-weight: 600;
        }

        .check-item i {
            margin-top: .15rem;
            color: #6d9d3e;
        }

        .features-section {
            background: var(--cream);
        }

        .feature-card, .service-card {
            height: 100%;
            padding: 1.7rem;
            border: 1px solid var(--line);
            border-radius: 22px;
            background: #fff;
            transition: transform .22s ease, box-shadow .22s ease;
        }

        .feature-card:hover, .service-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 45px rgba(33, 79, 57, .09);
        }

        .feature-icon {
            display: grid;
            width: 54px;
            height: 54px;
            margin-bottom: 1.4rem;
            place-items: center;
            border-radius: 17px;
            color: var(--green);
            background: #edf5db;
            font-size: 1.4rem;
        }

        .feature-card h3, .service-card h3 {
            margin-bottom: .65rem;
            color: var(--green-dark);
            font-size: 1.1rem;
            font-weight: 800;
            letter-spacing: -.03em;
        }

        .feature-card p, .service-card p {
            margin-bottom: 0;
            color: var(--muted);
            line-height: 1.7;
        }

        .services-section {
            background: #fff;
        }

        .service-card {
            padding: 2rem;
            border-radius: 24px;
        }

        .service-number {
            display: inline-block;
            margin-bottom: 1.35rem;
            color: #91ad6c;
            font-family: "Manrope", sans-serif;
            font-size: .85rem;
            font-weight: 800;
            letter-spacing: .08em;
        }

        .service-link {
            display: inline-flex;
            align-items: center;
            gap: .45rem;
            margin-top: 1.2rem;
            color: var(--green);
            font-size: .9rem;
            font-weight: 800;
            text-decoration: none;
        }

        .service-link:hover {
            color: #668d3d;
        }

        .cta-section {
            padding: 0 0 6rem;
        }

        .cta-card {
            position: relative;
            overflow: hidden;
            padding: 3.5rem 2rem;
            border-radius: 30px;
            color: #fff;
            background: var(--green);
        }

        .cta-card::after {
            position: absolute;
            top: -105px;
            right: -40px;
            width: 270px;
            height: 270px;
            border: 1px solid rgba(255, 255, 255, .15);
            border-radius: 50%;
            box-shadow: 0 0 0 30px rgba(255, 255, 255, .04), 0 0 0 60px rgba(255, 255, 255, .03);
            content: "";
        }

        .cta-card h2 {
            max-width: 650px;
            margin: 0 auto .8rem;
            font-size: clamp(2rem, 4vw, 3rem);
            font-weight: 800;
            letter-spacing: -.06em;
        }

        .cta-card p {
            color: rgba(255, 255, 255, .75);
        }

        .btn-lime {
            padding: .85rem 1.35rem;
            border: 0;
            border-radius: 999px;
            color: var(--green-dark);
            background: var(--lime);
            font-weight: 800;
        }

        .btn-lime:hover {
            color: var(--green-dark);
            background: #e1f4ae;
        }

        footer {
            padding: 1.7rem 0;
            border-top: 1px solid var(--line);
            color: var(--muted);
            font-size: .88rem;
        }

        .footer-social a {
            display: inline-grid;
            width: 36px;
            height: 36px;
            margin-left: .35rem;
            place-items: center;
            border-radius: 50%;
            color: var(--green);
            background: var(--cream);
            text-decoration: none;
        }

        .footer-social a:hover {
            color: #fff;
            background: var(--green);
        }

        @media (max-width: 991.98px) {
            .navbar-collapse {
                padding: .8rem 0 1rem;
            }

            .hero {
                padding-top: 4rem;
            }

            .hero-visual {
                margin-top: 2.5rem;
            }
        }

        @media (max-width: 575.98px) {
            .hero {
                padding: 3.2rem 0 4rem;
            }

            .hero h1 {
                font-size: 3rem;
            }

            .hero-photo {
                height: 355px;
            }

            .floating-card-immunization {
                left: -.2rem;
            }

            .floating-card-growth {
                right: -.2rem;
            }

            .section-space {
                padding: 4.5rem 0;
            }

            .about-photo {
                height: 340px;
            }

            .cta-section {
                padding-bottom: 4rem;
            }
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg sticky-top border-bottom border-light-subtle" aria-label="Navigasi utama">
        <div class="container py-2">
            <a class="navbar-brand" href="#home" aria-label="GIZIMOO, kembali ke Home">
                <span class="brand-leaf"><i class="bi bi-leaf-fill"></i></span>GIZIMOO
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavigation" aria-controls="mainNavigation" aria-expanded="false" aria-label="Buka navigasi">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNavigation">
                <ul class="navbar-nav mx-auto gap-lg-3">
                    <li class="nav-item"><a class="nav-link" href="#home">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('about') }}">About</a></li>
                    <li class="nav-item"><a class="nav-link" href="#features">Features</a></li>
                    <li class="nav-item"><a class="nav-link" href="#services">Services</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('balita.index') }}">Profil Balita</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('ibu-hamils.index') }}">Ibu Hamil</a></li>
                </ul>
                <a class="btn btn-gizimoo" href="#services">Lihat layanan <i class="bi bi-arrow-up-right ms-1"></i></a>
            </div>
        </div>
    </nav>

    <main>
        <section class="hero" id="home" aria-labelledby="home-title">
            <div class="container">
                <div class="row align-items-center g-4">
                    <div class="col-lg-6">
                        <div class="eyebrow"><span class="eyebrow-dot"></span> Teman sehat ibu &amp; si kecil</div>
                        <h1 id="home-title">Pantau tumbuh kembang. <span>Lebih tenang setiap hari.</span></h1>
                        <p class="hero-copy">GIZIMOO menghubungkan ibu hamil, orang tua balita, dan Posyandu dalam satu tempat — dari pemantauan status gizi hingga pengingat imunisasi dan konsultasi bidan desa.</p>
                        <div class="hero-actions">
                            <a class="btn btn-gizimoo" href="#features">Lihat fitur <i class="bi bi-arrow-right ms-1"></i></a>
                            <a class="btn btn-outline-gizimoo" href="{{ route('about') }}">Tentang GIZIMOO</a>
                        </div>
                        <div class="hero-note">
                            <i class="bi bi-people-fill text-success" aria-hidden="true"></i>
                            <span>Untuk ibu, keluarga, kader, dan Posyandu</span>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="hero-visual">
                            <img class="hero-photo" src="https://images.unsplash.com/photo-1511895426328-dc8714191300?auto=format&fit=crop&w=1200&q=85" alt="Keluarga menghabiskan waktu bersama anak">
                            <div class="floating-card floating-card-immunization">
                                <span class="floating-icon"><i class="bi bi-calendar2-check"></i></span>
                                <span><small>Pengingat imunisasi</small><strong>Jadwal si kecil tercatat</strong></span>
                            </div>
                            <div class="floating-card floating-card-growth">
                                <span class="floating-icon"><i class="bi bi-clipboard2-pulse"></i></span>
                                <span><small>Pantau bersama</small><strong>Ibu, anak &amp; Posyandu</strong></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="section-space" id="about" aria-labelledby="about-title">
            <div class="container">
                <div class="row align-items-center g-5">
                    <div class="col-lg-6">
                        <div class="about-photo-wrap">
                            <img class="about-photo" src="https://images.unsplash.com/photo-1492725764893-90b379c2b6e7?auto=format&fit=crop&w=1100&q=85" alt="Orang tua mendampingi anak dalam suasana hangat">
                        </div>
                    </div>
                    <div class="col-lg-6 ps-lg-5">
                        <div class="section-label">About GIZIMOO</div>
                        <h2 class="section-title mb-3" id="about-title">Pendamping tumbuh kembang ibu dan anak.</h2>
                        <p class="section-copy">GIZIMOO membantu keluarga memantau status gizi ibu hamil dan balita sekaligus mendekatkan mereka dengan layanan Posyandu. Catatan pemantauan, jadwal penting, dan informasi layanan jadi lebih mudah diakses.</p>
                        <p class="section-copy">Keluarga dan kader dapat menggunakan GIZIMOO sebagai pendamping untuk mencatat perkembangan dan menindaklanjuti kebutuhan bersama bidan desa.</p>
                        <div class="check-list">
                            <div class="check-item"><i class="bi bi-check-circle-fill"></i><span>Pemantauan status gizi ibu hamil dan balita</span></div>
                            <div class="check-item"><i class="bi bi-check-circle-fill"></i><span>Catatan kunjungan Posyandu yang lebih teratur</span></div>
                            <div class="check-item"><i class="bi bi-check-circle-fill"></i><span>Koordinasi keluarga dengan bidan desa</span></div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="section-space features-section" id="features" aria-labelledby="features-title">
            <div class="container">
                <div class="row justify-content-center text-center mb-5">
                    <div class="col-lg-7">
                        <div class="section-label">Features</div>
                        <h2 class="section-title mb-3" id="features-title">Pantau kesehatan, jangan lewatkan hal penting.</h2>
                        <p class="section-copy mb-0">Fitur GIZIMOO membantu keluarga tetap terhubung dengan pemantauan dan layanan Posyandu.</p>
                    </div>
                </div>
                <div class="row g-4">
                    <div class="col-md-6 col-lg-4">
                        <article class="feature-card">
                            <div class="feature-icon"><i class="bi bi-clipboard2-pulse"></i></div>
                            <h3>Pantau status gizi</h3>
                            <p>Catat dan ikuti perkembangan status gizi ibu hamil serta pertumbuhan balita dari waktu ke waktu.</p>
                        </article>
                    </div>
                    <div class="col-md-6 col-lg-4">
                        <article class="feature-card">
                            <div class="feature-icon"><i class="bi bi-bell"></i></div>
                            <h3>Pengingat imunisasi</h3>
                            <p>Pengingat jadwal imunisasi membantu orang tua menyiapkan kunjungan balita ke layanan kesehatan.</p>
                        </article>
                    </div>
                    <div class="col-md-6 col-lg-4">
                        <article class="feature-card">
                            <div class="feature-icon"><i class="bi bi-chat-dots"></i></div>
                            <h3>Konsultasi bidan desa</h3>
                            <p>Temukan jalur komunikasi untuk bertanya dan menindaklanjuti kebutuhan bersama bidan desa.</p>
                        </article>
                    </div>
                </div>
            </div>
        </section>

        <section class="section-space services-section" id="services" aria-labelledby="services-title">
            <div class="container">
                <div class="row align-items-end mb-5">
                    <div class="col-lg-7">
                        <div class="section-label">Services</div>
                        <h2 class="section-title mb-0" id="services-title">Layanan terintegrasi untuk keluarga dan Posyandu.</h2>
                    </div>
                    <div class="col-lg-5 mt-3 mt-lg-0">
                        <p class="section-copy mb-0">Satu platform untuk membantu pemantauan, pengingat, dan komunikasi layanan ibu dan anak.</p>
                    </div>
                </div>
                <div class="row g-4">
                    <div class="col-md-6 col-lg-4">
                        <article class="service-card">
                            <span class="service-number">01 / PEMANTAUAN</span>
                            <div class="feature-icon"><i class="bi bi-heart-pulse"></i></div>
                            <h3>Status gizi ibu &amp; balita</h3>
                            <p>Bantu keluarga dan kader mencatat hasil pemantauan ibu hamil serta tumbuh kembang balita di Posyandu.</p>
                            <a class="service-link" href="{{ route('monitoring.index') }}">Lihat cara kerja <i class="bi bi-arrow-right"></i></a>
                        </article>
                    </div>
                    <div class="col-md-6 col-lg-4">
                        <article class="service-card">
                            <span class="service-number">02 / PENGINGAT</span>
                            <div class="feature-icon"><i class="bi bi-calendar2-check"></i></div>
                            <h3>Jadwal Imunisasi Balita dan Ibu Hamil</h3>
                            <p>Bantu orang tua dan ibu hamil memantau jadwal imunisasi, vaksinasi, serta pengingat layanan kesehatan agar tidak melewatkan jadwal penting.</p>
                            <a class="service-link" href="{{ route('reminders.index') }}">Lihat Pengingat <i class="bi bi-arrow-right"></i></a>
                        </article>
                    </div>
                    <div class="col-md-6 col-lg-4">
                        <article class="service-card">
                            <span class="service-number">03 / KONSULTASI</span>
                            <div class="feature-icon"><i class="bi bi-person-lines-fill"></i></div>
                            <h3>Konsultasi bidan desa</h3>
                            <p>Jembatani komunikasi keluarga dengan bidan desa untuk pertanyaan dan tindak lanjut layanan.</p>
                            <a class="service-link" href="#contact">Lihat cara kerja <i class="bi bi-arrow-right"></i></a>
                        </article>
                    </div>
                </div>
            </div>
        </section>

        <section class="cta-section" id="contact" aria-labelledby="contact-title">
            <div class="container">
                <div class="cta-card text-center">
                    <h2 id="contact-title">Pantau bersama, tumbuh lebih sehat.</h2>
                    <p class="mb-4">Mulai dari keluarga, terhubung dengan Posyandu dan bidan desa.</p>
                    <a class="btn btn-lime" href="#services">Jelajahi layanan GIZIMOO <i class="bi bi-arrow-right ms-1"></i></a>
                </div>
            </div>
        </section>
    </main>

    <footer>
        <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">
            <a class="navbar-brand" href="#home"><span class="brand-leaf"><i class="bi bi-leaf-fill"></i></span>GIZIMOO</a>
            <span>© {{ date('Y') }} GIZIMOO. Bersama Posyandu, dampingi ibu dan anak.</span>
            <span class="text-center">Informasi ini mendukung, bukan menggantikan, pemeriksaan tenaga kesehatan.</span>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>