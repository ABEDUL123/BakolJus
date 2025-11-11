<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome - JuiceFresh</title>
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>🍹</text></svg>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        :root {
            --primary: #FF85A2;
            --secondary: #FFB6C1;
            --accent: #FFD1DC;
            --dark: #8A4F7D;
            --light: #FFF5F7;
            --success: #FF9EBD;
            --pink-light: #FFE4EC;
            --pink-medium: #FFB6C1;
            --pink-dark: #FF69B4;
        }

        body {
            background: linear-gradient(135deg, #FFE4EC 0%, #FFB6C1 50%, #FF85A2 100%);
            min-height: 100vh;
            overflow-x: hidden;
            color: #8A4F7D;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        /* Header & Navigation */
        header {
            padding: 20px 0;
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
            transition: all 0.3s ease;
        }

        header.scrolled {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            box-shadow: 0 5px 20px rgba(255, 133, 162, 0.2);
            padding: 15px 0;
        }

        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            display: flex;
            align-items: center;
            font-size: 1.8rem;
            font-weight: 700;
            color: #8A4F7D;
            text-decoration: none;
        }

        .logo i {
            margin-right: 10px;
            font-size: 2rem;
            background: linear-gradient(135deg, var(--primary), var(--pink-dark));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .nav-links {
            display: flex;
            list-style: none;
        }

        .nav-links li {
            margin-left: 30px;
        }

        .nav-links a {
            color: #8A4F7D;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
            position: relative;
        }

        .nav-links a:hover {
            color: var(--pink-dark);
        }

        .nav-links a::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: -5px;
            left: 0;
            background: linear-gradient(135deg, var(--primary), var(--pink-dark));
            transition: width 0.3s ease;
        }

        .nav-links a:hover::after {
            width: 100%;
        }

        .auth-buttons {
            display: flex;
            gap: 15px;
        }

        .btn {
            padding: 10px 25px;
            border-radius: 50px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s ease;
            display: inline-block;
            cursor: pointer;
        }

        .btn-outline {
            border: 2px solid #8A4F7D;
            color: #8A4F7D;
            background: transparent;
        }

        .btn-outline:hover {
            background: #8A4F7D;
            color: white;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary), var(--pink-dark));
            color: white;
            border: none;
            box-shadow: 0 5px 15px rgba(255, 133, 162, 0.4);
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(255, 133, 162, 0.6);
        }

        /* Hero Section */
        .hero {
            min-height: 100vh;
            display: flex;
            align-items: center;
            padding: 100px 0 50px;
            position: relative;
            overflow: hidden;
        }

        .hero-content {
            flex: 1;
            max-width: 600px;
            z-index: 2;
        }

        .hero h1 {
            font-size: 3.5rem;
            font-weight: 700;
            line-height: 1.2;
            margin-bottom: 20px;
            color: #8A4F7D;
            text-shadow: 2px 2px 4px rgba(255, 255, 255, 0.5);
        }

        .hero p {
            font-size: 1.2rem;
            margin-bottom: 30px;
            line-height: 1.6;
            color: #8A4F7D;
        }

        .hero-buttons {
            display: flex;
            gap: 15px;
            margin-bottom: 40px;
        }

        .hero-image {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            position: relative;
        }

        .juice-glass {
            width: 400px;
            height: 500px;
            position: relative;
            z-index: 2;
            animation: float 6s ease-in-out infinite;
        }

        .glass {
            width: 250px;
            height: 350px;
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.4), rgba(255, 255, 255, 0.2));
            border-radius: 10px 10px 50px 50px;
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            backdrop-filter: blur(10px);
            border: 2px solid rgba(255, 255, 255, 0.5);
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(255, 133, 162, 0.3);
        }

        .juice {
            position: absolute;
            bottom: 0;
            width: 100%;
            background: linear-gradient(135deg, #FF85A2, #FF69B4);
            border-radius: 10px 10px 50px 50px;
            animation: juiceWave 8s ease-in-out infinite;
        }

        .fruit-piece {
            position: absolute;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background: var(--accent);
            animation: float 5s ease-in-out infinite;
            box-shadow: 0 5px 15px rgba(255, 133, 162, 0.3);
        }

        .fruit-piece:nth-child(1) {
            top: 20%;
            left: 20%;
            background: #FF85A2;
            animation-delay: 0s;
        }

        .fruit-piece:nth-child(2) {
            top: 30%;
            right: 25%;
            background: #FF69B4;
            animation-delay: 1s;
        }

        .fruit-piece:nth-child(3) {
            bottom: 40%;
            left: 30%;
            background: #FFB6C1;
            animation-delay: 2s;
        }

        .bubble {
            position: absolute;
            background: rgba(255, 255, 255, 0.6);
            border-radius: 50%;
            animation: bubbleRise 4s linear infinite;
        }

        .bubble:nth-child(4) {
            width: 10px;
            height: 10px;
            left: 20%;
            animation-delay: 0s;
        }

        .bubble:nth-child(5) {
            width: 15px;
            height: 15px;
            right: 30%;
            animation-delay: 1s;
        }

        .bubble:nth-child(6) {
            width: 8px;
            height: 8px;
            left: 40%;
            animation-delay: 2s;
        }

        /* Decorative Elements */
        .decoration {
            position: absolute;
            z-index: 1;
        }

        .heart {
            position: absolute;
            color: rgba(255, 182, 193, 0.6);
            font-size: 2rem;
            animation: float 6s ease-in-out infinite;
        }

        .heart:nth-child(1) {
            top: 10%;
            left: 5%;
            animation-delay: 0s;
        }

        .heart:nth-child(2) {
            top: 20%;
            right: 10%;
            animation-delay: 2s;
        }

        .heart:nth-child(3) {
            bottom: 15%;
            left: 10%;
            animation-delay: 4s;
        }

        /* Features Section */
        .features {
            padding: 100px 0;
            background: rgba(255, 255, 255, 0.3);
            backdrop-filter: blur(10px);
        }

        .section-title {
            text-align: center;
            margin-bottom: 60px;
        }

        .section-title h2 {
            font-size: 2.5rem;
            margin-bottom: 15px;
            background: linear-gradient(135deg, var(--primary), var(--pink-dark));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .section-title p {
            font-size: 1.1rem;
            max-width: 600px;
            margin: 0 auto;
            color: #8A4F7D;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
        }

        .feature-card {
            background: rgba(255, 255, 255, 0.6);
            backdrop-filter: blur(10px);
            border-radius: 25px;
            padding: 30px;
            text-align: center;
            transition: all 0.3s ease;
            border: 2px solid rgba(255, 255, 255, 0.8);
            box-shadow: 0 10px 30px rgba(255, 133, 162, 0.2);
        }

        .feature-card:hover {
            transform: translateY(-10px);
            background: rgba(255, 255, 255, 0.8);
            box-shadow: 0 15px 30px rgba(255, 133, 162, 0.3);
        }

        .feature-icon {
            width: 80px;
            height: 80px;
            margin: 0 auto 20px;
            background: linear-gradient(135deg, var(--primary), var(--pink-dark));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            color: white;
            box-shadow: 0 5px 15px rgba(255, 133, 162, 0.4);
        }

        .feature-card h3 {
            font-size: 1.5rem;
            margin-bottom: 15px;
            color: #8A4F7D;
        }

        .feature-card p {
            color: #8A4F7D;
            line-height: 1.6;
        }

        /* Products Section */
        .products {
            padding: 100px 0;
        }

        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
        }

        .product-card {
            background: rgba(255, 255, 255, 0.6);
            backdrop-filter: blur(10px);
            border-radius: 25px;
            overflow: hidden;
            transition: all 0.3s ease;
            border: 2px solid rgba(255, 255, 255, 0.8);
            box-shadow: 0 10px 30px rgba(255, 133, 162, 0.2);
        }

        .product-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(255, 133, 162, 0.3);
        }

        .product-image {
            height: 200px;
            background: linear-gradient(135deg, var(--primary), var(--pink-dark));
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 4rem;
            color: white;
        }

        .product-content {
            padding: 20px;
        }

        .product-content h3 {
            font-size: 1.3rem;
            margin-bottom: 10px;
            color: #8A4F7D;
        }

        .product-content p {
            color: #8A4F7D;
            margin-bottom: 15px;
            font-size: 0.9rem;
        }

        .product-price {
            font-size: 1.2rem;
            font-weight: 600;
            color: var(--pink-dark);
            margin-bottom: 15px;
        }

        /* CTA Section */
        .cta {
            padding: 100px 0;
            text-align: center;
            background: rgba(255, 255, 255, 0.3);
            backdrop-filter: blur(10px);
        }

        .cta h2 {
            font-size: 2.5rem;
            margin-bottom: 20px;
            color: #8A4F7D;
        }

        .cta p {
            font-size: 1.2rem;
            max-width: 600px;
            margin: 0 auto 30px;
            color: #8A4F7D;
        }

        /* Footer */
        footer {
            background: rgba(255, 255, 255, 0.8);
            padding: 60px 0 30px;
            color: #8A4F7D;
        }

        .footer-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 40px;
            margin-bottom: 40px;
        }

        .footer-column h3 {
            font-size: 1.3rem;
            margin-bottom: 20px;
            color: var(--pink-dark);
        }

        .footer-links {
            list-style: none;
        }

        .footer-links li {
            margin-bottom: 10px;
        }

        .footer-links a {
            color: #8A4F7D;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .footer-links a:hover {
            color: var(--pink-dark);
            padding-left: 5px;
        }

        .social-links {
            display: flex;
            gap: 15px;
            margin-top: 20px;
        }

        .social-links a {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: rgba(255, 133, 162, 0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #8A4F7D;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .social-links a:hover {
            background: var(--pink-dark);
            color: white;
            transform: translateY(-3px);
        }

        .copyright {
            text-align: center;
            padding-top: 30px;
            border-top: 1px solid rgba(255, 133, 162, 0.3);
            color: #8A4F7D;
            font-size: 0.9rem;
        }

        /* Stats Section */
        .stats {
            display: flex;
            gap: 30px;
            margin-top: 20px;
        }

        .stats div {
            text-align: center;
        }

        .stats h3 {
            font-size: 2rem;
            color: var(--pink-dark);
            margin-bottom: 5px;
        }

        .stats p {
            font-size: 0.9rem;
            color: #8A4F7D;
        }

        /* Animations */
        @keyframes float {
            0%, 100% {
                transform: translateY(0);
            }
            50% {
                transform: translateY(-20px);
            }
        }

        @keyframes juiceWave {
            0%, 100% {
                height: 80%;
                border-radius: 10px 10px 50px 50px;
            }
            50% {
                height: 85%;
                border-radius: 15px 15px 55px 55px;
            }
        }

        @keyframes bubbleRise {
            0% {
                transform: translateY(0) scale(1);
                opacity: 0;
            }
            10% {
                opacity: 1;
            }
            90% {
                opacity: 0.5;
            }
            100% {
                transform: translateY(-100px) scale(0.5);
                opacity: 0;
            }
        }

        /* Responsive */
        @media (max-width: 768px) {
            .navbar {
                flex-direction: column;
                gap: 20px;
            }

            .nav-links {
                margin: 20px 0;
            }

            .hero {
                flex-direction: column;
                text-align: center;
            }

            .hero h1 {
                font-size: 2.5rem;
            }

            .hero-buttons {
                justify-content: center;
            }

            .juice-glass {
                width: 300px;
                height: 400px;
                margin-top: 40px;
            }

            .stats {
                justify-content: center;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header id="header">
        <div class="container">
            <nav class="navbar">
                <a href="#" class="logo">
                    <i class="fas fa-glass-cheers"></i>
                    JuiceFresh
                </a>
                <ul class="nav-links">
                    <li><a href="#home">Home</a></li>
                    <li><a href="#features">Fitur</a></li>
                    <li><a href="#products">Produk</a></li>
                    <li><a href="#about">Tentang</a></li>
                    <li><a href="#contact">Kontak</a></li>
                </ul>
                <div class="auth-buttons">
                    <a href="login" class="btn btn-outline">Masuk</a>
                    <a href="register" class="btn btn-primary">Daftar</a>
                </div>
            </nav>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="hero" id="home">
        <div class="container">
            <div class="hero-content">
                <h1>Rasakan Kesegaran Alami Dalam Setiap Tegukan</h1>
                <p>JuiceFresh menghadirkan jus buah terbaik dengan kualitas premium. Dibuat dari buah-buahan segar pilihan tanpa bahan pengawet untuk kesehatan optimal Anda.</p>
                <div class="hero-buttons">
                    <a href="#products" class="btn btn-primary">Lihat Produk</a>
                    <a href="#about" class="btn btn-outline">Tentang Kami</a>
                </div>
                <div class="stats">
                    <div>
                        <h3>500+</h3>
                        <p>Pelanggan Puas</p>
                    </div>
                    <div>
                        <h3>50+</h3>
                        <p>Varian Rasa</p>
                    </div>
                    <div>
                        <h3>100%</h3>
                        <p>Bahan Alami</p>
                    </div>
                </div>
            </div>
            <div class="hero-image">
                <div class="juice-glass">
                    <div class="glass">
                        <div class="juice"></div>
                        <div class="fruit-piece"></div>
                        <div class="fruit-piece"></div>
                        <div class="fruit-piece"></div>
                        <div class="bubble"></div>
                        <div class="bubble"></div>
                        <div class="bubble"></div>
                    </div>
                </div>
                <!-- Decorative Hearts -->
                <div class="heart"><i class="fas fa-heart"></i></div>
                <div class="heart"><i class="fas fa-heart"></i></div>
                <div class="heart"><i class="fas fa-heart"></i></div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features" id="features">
        <div class="container">
            <div class="section-title">
                <h2>Mengapa Memilih JuiceFresh?</h2>
                <p>Kami berkomitmen memberikan yang terbaik untuk kesehatan dan kepuasan Anda</p>
            </div>
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-leaf"></i>
                    </div>
                    <h3>100% Alami</h3>
                    <p>Dibuat dari buah-buahan segar pilihan tanpa tambahan bahan pengawet atau pemanis buatan.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-heart"></i>
                    </div>
                    <h3>Sehat & Bergizi</h3>
                    <p>Kaya vitamin dan mineral yang dibutuhkan tubuh untuk menjaga kesehatan sehari-hari.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-bolt"></i>
                    </div>
                    <h3>Segar Setiap Saat</h3>
                    <p>Diproses dengan teknologi modern untuk menjaga kesegaran dan nutrisi buah.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Products Section -->
    <section class="products" id="products">
        <div class="container">
            <div class="section-title">
                <h2>Produk Unggulan Kami</h2>
                <p>Berbagai pilihan rasa yang menyegarkan untuk setiap selera</p>
            </div>
            <div class="products-grid">
                <div class="product-card">
                    <div class="product-image">
                        <i class="fas fa-apple-alt"></i>
                    </div>
                    <div class="product-content">
                        <h3>Apple Blast</h3>
                        <p>Perpaduan apel hijau dan merah dengan sentuhan mint yang menyegarkan.</p>
                        <div class="product-price">Rp 25.000</div>
                        <a href="#" class="btn btn-primary" style="padding: 8px 20px; font-size: 0.9rem;">Pesan Sekarang</a>
                    </div>
                </div>
                <div class="product-card">
                    <div class="product-image">
                        <i class="fas fa-lemon"></i>
                    </div>
                    <div class="product-content">
                        <h3>Tropical Mix</h3>
                        <p>Kombinasi jeruk, nanas, dan mangga yang memberikan rasa tropis yang eksotis.</p>
                        <div class="product-price">Rp 28.000</div>
                        <a href="#" class="btn btn-primary" style="padding: 8px 20px; font-size: 0.9rem;">Pesan Sekarang</a>
                    </div>
                </div>
                <div class="product-card">
                    <div class="product-image">
                        <i class="fas fa-seedling"></i>
                    </div>
                    <div class="product-content">
                        <h3>Green Detox</h3>
                        <p>Campuran bayam, mentimun, apel hijau, dan lemon untuk detox alami.</p>
                        <div class="product-price">Rp 30.000</div>
                        <a href="#" class="btn btn-primary" style="padding: 8px 20px; font-size: 0.9rem;">Pesan Sekarang</a>
                    </div>
                </div>
                <div class="product-card">
                    <div class="product-image">
                        <i class="fas fa-watermelon"></i>
                    </div>
                    <div class="product-content">
                        <h3>Berry Delight</h3>
                        <p>Perpaduan stroberi, blueberry, dan raspberry dengan yogurt rendah lemak.</p>
                        <div class="product-price">Rp 32.000</div>
                        <a href="#" class="btn btn-primary" style="padding: 8px 20px; font-size: 0.9rem;">Pesan Sekarang</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta" id="about">
        <div class="container">
            <h2>Siap Menikmati Kesegaran JuiceFresh?</h2>
            <p>Bergabunglah dengan ribuan pelanggan kami yang telah merasakan manfaat dan kenikmatan jus buah segar dari JuiceFresh.</p>
            <a href="register.html" class="btn btn-primary" style="padding: 12px 40px;">Daftar Sekarang</a>
        </div>
    </section>

    <!-- Footer -->
    <footer id="contact">
        <div class="container">
            <div class="footer-content">
                <div class="footer-column">
                    <h3>JuiceFresh</h3>
                    <p>Menghadirkan kesegaran alami buah-buahan premium dalam setiap tetes jus untuk kesehatan dan vitalitas Anda.</p>
                    <div class="social-links">
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-tiktok"></i></a>
                    </div>
                </div>
                <div class="footer-column">
                    <h3>Quick Links</h3>
                    <ul class="footer-links">
                        <li><a href="#home">Home</a></li>
                        <li><a href="#features">Fitur</a></li>
                        <li><a href="#products">Produk</a></li>
                        <li><a href="#about">Tentang Kami</a></li>
                        <li><a href="#contact">Kontak</a></li>
                    </ul>
                </div>
                <div class="footer-column">
                    <h3>Kontak Kami</h3>
                    <ul class="footer-links">
                        <li><i class="fas fa-map-marker-alt"></i> Jl. Buduran Prasung No.43, Sidoarjo</li>
                        <li><i class="fas fa-phone"></i> +62 822-3923-2969</li>
                        <li><i class="fas fa-envelope"></i> hello@juicefresh.com</li>
                        <li><i class="fas fa-clock"></i> Buka Setiap Hari: 08.00 - 22.00</li>
                    </ul>
                </div>
            </div>
            <div class="copyright">
                <p>&copy; 2024 JuiceFresh. All rights reserved. Dibuat dengan <i class="fas fa-heart" style="color: var(--pink-dark);"></i> untuk kesehatan Anda</p>
            </div>
        </div>
    </footer>

    <script>
        // Header scroll effect
        window.addEventListener('scroll', function() {
            const header = document.getElementById('header');
            if (window.scrollY > 50) {
                header.classList.add('scrolled');
            } else {
                header.classList.remove('scrolled');
            }
        });

        // Smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Animate elements on scroll
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, observerOptions);

        // Observe elements to animate
        document.querySelectorAll('.feature-card, .product-card').forEach(el => {
            el.style.opacity = '0';
            el.style.transform = 'translateY(20px)';
            el.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
            observer.observe(el);
        });
    </script>
</body>
</html><?php /**PATH C:\laragon\www\TokoJus\resources\views/welcome.blade.php ENDPATH**/ ?>