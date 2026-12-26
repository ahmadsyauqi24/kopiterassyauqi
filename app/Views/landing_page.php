<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KopiTeras | Kalcer Warkop</title>

    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Space+Grotesk:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <style>
        :root {
            --bg: #F4F4F0;
            --text: #111111;
            --accent: #FF4500;
            --border: 3px solid #111111;
        }

        * { margin:0; padding:0; box-sizing:border-box; scroll-behavior: smooth; }

        body {
            font-family: 'Space Grotesk', sans-serif;
            background: var(--bg);
            color: var(--text);
            overflow-x: hidden;
        }

        /* ANIMASI FADE IN */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .hero, .about, .location {
            animation: fadeIn 0.8s ease-out forwards;
        }

        /* RUNNING TEXT */
        .marquee-top {
            background: var(--accent);
            color: white;
            padding: 8px 0;
            overflow: hidden;
            white-space: nowrap;
            border-bottom: var(--border);
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 2px;
            font-size: 0.9rem;
            position: relative;
            z-index: 10;
        }
        .marquee-content {
            display: inline-block;
            animation: scroll-left 15s linear infinite;
        }
        .marquee-content span { margin: 0 20px; }

        @keyframes scroll-left {
            0% { transform: translateX(0); }
            100% { transform: translateX(-50%); }
        }

        /* NAVBAR */
        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 5%;
            background: var(--bg);
            border-bottom: var(--border);
            position: sticky;
            top: 0;
            z-index: 999;
        }
        .logo {
            font-family: 'Bebas Neue', cursive;
            font-size: 2.5rem;
            color: var(--text);
            text-decoration: none;
            letter-spacing: 1px;
            display: flex;
            align-items: center;
            gap: 10px;
            transition: 0.2s;
        }
        .logo:hover { transform: scale(1.02); }
        .logo i { color: var(--accent); }
        .nav-links { display: flex; gap: 30px; list-style: none; }
        .nav-links a { 
            text-decoration: none; 
            color: var(--text); 
            font-weight: 700; 
            text-transform: uppercase;
            transition: 0.2s;
            position: relative;
        }
        .nav-links a::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 0%;
            height: 2px;
            background: var(--accent);
            transition: 0.3s;
        }
        .nav-links a:hover::after { width: 100%; }
        .nav-links a:hover { color: var(--accent); }

        .wrapper { max-width: 1200px; margin: auto; width: 100%; padding: 0 5%; }

        /* HERO SECTION */
        .hero {
            display: flex;
            align-items: center;
            min-height: 85vh;
            gap: 40px;
            padding: 60px 0;
        }
        .hero-text { flex: 1; }
        .hero-text h1 {
            font-family: 'Bebas Neue', cursive;
            font-size: 6rem;
            line-height: 0.9;
            margin-bottom: 20px;
            text-transform: uppercase;
        }
        .hero-text h1 span { color: var(--accent); }
        .hero-text p {
            font-size: 1.1rem;
            margin-bottom: 40px;
            font-weight: 600;
            max-width: 450px;
        }

        /* BUTTON */
        .btn-kalcer {
            display: inline-block;
            background: var(--accent);
            color: white;
            padding: 15px 35px;
            font-weight: 700;
            text-transform: uppercase;
            text-decoration: none;
            border: var(--border);
            box-shadow: 6px 6px 0px var(--text);
            transition: 0.1s;
            font-size: 1.1rem;
            cursor: pointer;
        }
        .btn-kalcer:hover {
            transform: translate(4px, 4px);
            box-shadow: 2px 2px 0px var(--text);
            background: #e63e00;
        }

        .hero-img { flex: 1; display: flex; justify-content: center; }
        .img-brutal {
            width: 100%;
            max-width: 450px;
            height: 550px;
            object-fit: cover;
            border: var(--border);
            box-shadow: 12px 12px 0px var(--text);
            transition: 0.3s;
        }
        .img-brutal:hover {
            transform: translate(-4px, -4px);
            box-shadow: 16px 16px 0px var(--text);
        }

        /* SECTION TITLE */
        .sec-title {
            font-family: 'Bebas Neue', cursive;
            font-size: 4rem;
            text-transform: uppercase;
            margin-bottom: 30px;
            text-align: center;
            letter-spacing: 2px;
        }

        /* ABOUT */
        .about { padding: 100px 0; border-top: var(--border); background: white; }
        .about-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 60px; align-items: center; }
        .about-text p { font-size: 1.1rem; line-height: 1.6; margin-bottom: 20px; font-weight: 600; }
        
        .facility-tags { display: flex; flex-wrap: wrap; gap: 10px; margin-top: 20px; }
        .tag {
            border: 2px solid var(--text);
            padding: 5px 15px;
            font-weight: 700;
            text-transform: uppercase;
            font-size: 0.85rem;
            background: var(--bg);
            transition: 0.2s;
        }
        .tag:hover {
            background: var(--accent);
            color: white;
            border-color: var(--accent);
            transform: translateY(-3px);
        }

        /* LOCATION & GALLERY */
        .location { padding: 100px 0; border-top: var(--border); background: var(--bg); }
        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 0;
            border: var(--border);
            margin-bottom: 40px;
        }
        .gallery-grid img {
            width: 100%;
            height: 250px;
            object-fit: cover;
            border: 1px solid var(--text);
            filter: grayscale(20%);
            transition: 0.3s;
        }
        .gallery-grid img:hover { 
            filter: grayscale(0%); 
            transform: scale(1.02); 
            z-index: 10; 
            position: relative; 
        }

        .map-container {
            width: 100%;
            height: 450px;
            border: var(--border);
            box-shadow: 8px 8px 0px var(--text);
            transition: 0.2s;
        }
        .map-container:hover {
            box-shadow: 4px 4px 0px var(--text);
            transform: translate(4px, 4px);
        }

        /* FOOTER */
        footer {
            background: var(--text);
            color: var(--bg);
            padding: 60px 0;
            text-align: center;
            border-top: var(--border);
        }
        .footer-logo {
            font-family: 'Bebas Neue', cursive;
            font-size: 3rem;
            margin-bottom: 20px;
            display: block;
            transition: 0.2s;
        }
        .footer-logo:hover {
            color: var(--accent);
            transform: scale(1.02);
        }
        .footer-socials { display: flex; justify-content: center; gap: 25px; margin-bottom: 30px; }
        .footer-socials a {
            color: var(--bg);
            font-size: 2rem;
            transition: 0.2s;
        }
        .footer-socials a:hover { color: var(--accent); transform: translateY(-5px) scale(1.1); }

        /* RESPONSIVE */
        @media(max-width:900px) {
            .hero, .about-grid { 
                flex-direction: column; 
                text-align: center; 
                grid-template-columns: 1fr;
            }
            .hero-text h1 { font-size: 4rem; }
            .nav-links { display: none; }
            .img-brutal { box-shadow: 6px 6px 0px var(--text); height: 400px; }
            .gallery-grid img { height: 200px; }
            .hero-text p { margin: 0 auto 40px auto; }
            .sec-title { font-size: 3rem; }
            .about-text h2.sec-title { text-align: center !important; }
        }

        @media(max-width:480px) {
            .hero-text h1 { font-size: 3rem; }
            .btn-kalcer { padding: 12px 25px; font-size: 0.9rem; }
            .sec-title { font-size: 2.5rem; }
            .footer-logo { font-size: 2rem; }
        }
    </style>
</head>
<body>

<div class="marquee-top">
    <div class="marquee-content">
        <span>🔥 WARKOP TERAS RUMAH POJOK</span>
        <span>•</span>
        <span>NGGAK PAKE NGANTRI BOS</span>
        <span>•</span>
        <span>FULL AC</span>
        <span>•</span>
        <span>KOPITERAS TARUMAJAYA</span>
        <span>•</span>
        <span>FREE WIFI</span>
        <span>•</span>
        <span>PARKIR LUAS</span>
        <span>•</span>
        <span>🔥 WARKOP TERAS RUMAH POJOK</span>
        <span>•</span>
        <span>NGGAK PAKE NGANTRI BOS</span>
        <span>•</span>
        <span>FULL AC</span>
        <span>•</span>
        <span>KOPITERAS TARUMAJAYA</span>
        <span>•</span>
    </div>
</div>

<nav class="navbar">
    <a href="<?= base_url('/') ?>" class="logo">Kopi<i class="fas fa-coffee"></i>Teras</a>
    <ul class="nav-links">
        <li><a href="#home">Home</a></li>
        <li><a href="#about">Tentang</a></li>
        <li><a href="#location">Lokasi</a></li>
    </ul>
</nav>

<div class="wrapper">
    <section class="hero" id="home">
        <div class="hero-text">
            <h1>Ngopi Santai,<br><span>Tanpa Ribet.</span></h1>
            <p>American comfort meets Warkop lokal. Kopi premium, tempat adem full AC, langsung pesen dari meja lu. Kaga pake lama.</p>
            
            <a href="<?= base_url('menu') ?>" class="btn-kalcer">
                Sikat Menu <i class="fas fa-bolt"></i>
            </a>
        </div>

        <div class="hero-img">
            <img src="<?= base_url('images/hero.jpg') ?>" 
                 onerror="this.src='https://images.unsplash.com/photo-1554118811-1e0d58224f24?auto=format&fit=crop&w=800&q=80'" 
                 class="img-brutal" alt="Kopi Kalcer">
        </div>
    </section>
</div>

<section class="about" id="about">
    <div class="wrapper">
        <div class="about-grid">
            <div class="about-img">
                <img src="<?= base_url('images/about.jpg') ?>" 
                     onerror="this.src='https://images.unsplash.com/photo-1497935586351-b67a49e012bf?auto=format&fit=crop&w=800&q=80'" 
                     class="img-brutal" alt="Suasana Warkop">
            </div>
            <div class="about-text">
                <h2 class="sec-title" style="text-align: left;">Dari Teras Ke Skena.</h2>
                <p>Kita bukan sekadar tempat ngopi. Berawal dari teras rumah pojokan, kita bawa kualitas kafe bintang lima tapi tetep dengan *vibe* warkop yang jujur dan gak kaku.</p>
                <p>Nongkrong, nugas, atau sekadar buang penat? Sini merapat.</p>
                
                <div class="facility-tags">
                    <div class="tag"><i class="fas fa-snowflake"></i> Indoor AC</div>
                    <div class="tag"><i class="fas fa-wifi"></i> Free WiFi</div>
                    <div class="tag"><i class="fas fa-motorcycle"></i> Parkir Aman</div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="location" id="location">
    <div class="wrapper">
        <h2 class="sec-title">Spot Nongkrong Kita</h2>
        
        <div class="gallery-grid">
            <img src="<?= base_url('images/gmaps1.jpg') ?>" 
                 onerror="this.src='https://images.unsplash.com/photo-1559925393-8be0ec4767c8?auto=format&fit=crop&w=500&q=60'" 
                 alt="Dokumentasi 1">
            <img src="<?= base_url('images/gmaps2.jpg') ?>" 
                 onerror="this.src='https://images.unsplash.com/photo-1600093463592-8e36ae95ef56?auto=format&fit=crop&w=500&q=60'" 
                 alt="Dokumentasi 2">
            <img src="<?= base_url('images/gmaps3.jpg') ?>" 
                 onerror="this.src='https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?auto=format&fit=crop&w=500&q=60'" 
                 alt="Dokumentasi 3">
            <img src="<?= base_url('images/gmaps4.jpg') ?>" 
                 onerror="this.src='https://images.unsplash.com/photo-1509042239860-f550ce710b93?auto=format&fit=crop&w=500&q=60'" 
                 alt="Dokumentasi 4">
        </div>

        <p style="text-align: center; font-weight: 700; font-size: 1.2rem; margin-bottom: 20px;">
            <i class="fas fa-map-marker-alt" style="color: var(--accent);"></i> Jl. Pasar Modern, Pusaka Rakyat, Tarumajaya, Bekasi.
        </p>

        <div class="map-container">
            <iframe 
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3966.861751145107!2d106.9934789!3d-6.1492659!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e6989000a6e031b%3A0x1bbdb18bc5d28b8a!2sWARKOP%20TERAS%20RUMAH%20POJOK!5e0!3m2!1sen!2sid!4v1715000000000!5m2!1sen!2sid" 
                width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy">
            </iframe>
        </div>
    </div>
</section>

<footer>
    <div class="wrapper">
        <span class="footer-logo">KOPITERAS.</span>
        
        <div class="footer-socials">
            <a href="https://instagram.com/" target="_blank"><i class="fab fa-instagram"></i></a>
            <a href="https://wa.me/6287782633061" target="_blank"><i class="fab fa-whatsapp"></i></a>
            <a href="mailto:kopiteras@gmail.com"><i class="fas fa-envelope"></i></a>
        </div>
        
        <p style="font-weight: 600; font-size: 1.1rem; color: var(--accent); margin-bottom: 5px;">OPEN: 09:00 - 23:30 WIB</p>
        <p style="font-size: 0.9rem; opacity: 0.7;">© 2024 KopiTeras Tarumajaya. NO BULLSHIT. JUST COFFEE.</p>
    </div>
</footer>

</body>
</html>