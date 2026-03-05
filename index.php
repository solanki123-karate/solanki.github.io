<!DOCTYPE html>
<html>
<head>
    <title>Maharshi Karate Academy</title>
    <style>
        :root {
            --primary: #c62828;
            --secondary: #1a237e;
            --accent: #ffd700;
            --dark: #0a0a0a;
            --light: #f8f9fa;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #e4edf5 100%);
            color: #333;
            line-height: 1.6;
        }

        /* HEADER */
        header {
            background: linear-gradient(to right, var(--dark), var(--secondary));
            color: white;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .logo img {
            height: 60px;
            width: 60px;
            border-radius: 50%;
            border: 3px solid var(--accent);
            padding: 2px;
            transition: transform 0.3s ease;
        }

        .logo:hover img {
            transform: rotate(5deg);
        }

        .logo-text h2 {
            margin: 0;
            font-size: 1.8rem;
            background: linear-gradient(to right, var(--accent), #fff);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .logo-text small {
            color: #ccc;
            font-size: 0.9rem;
            letter-spacing: 1px;
        }

        nav {
            display: flex;
            gap: 20px;
        }

        nav a {
            color: white;
            text-decoration: none;
            font-weight: 600;
            padding: 8px 16px;
            border-radius: 4px;
            transition: all 0.3s ease;
            position: relative;
        }

        nav a:hover {
            color: var(--accent);
            background: rgba(255, 255, 255, 0.1);
        }

        nav a::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            width: 0;
            height: 2px;
            background: var(--accent);
            transition: all 0.3s ease;
            transform: translateX(-50%);
        }

        nav a:hover::after {
            width: 80%;
        }

        /* HERO SECTION */
        .hero {
            background: linear-gradient(rgba(10, 10, 10, 0.85), rgba(26, 35, 126, 0.8)),
                        url('assets/images/group.jpg') center/cover no-repeat;
            color: white;
            padding: 120px 20px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: radial-gradient(circle at center, transparent 0%, rgba(0,0,0,0.3) 100%);
        }

        .hero-content {
            position: relative;
            z-index: 2;
            max-width: 800px;
            margin: 0 auto;
        }

        .hero h1 {
            font-size: 3.5rem;
            margin-bottom: 20px;
            text-transform: uppercase;
            letter-spacing: 2px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
            animation: fadeInUp 1s ease;
        }

        .hero p {
            font-size: 1.3rem;
            margin-bottom: 30px;
            color: var(--accent);
            font-weight: 300;
            animation: fadeInUp 1s ease 0.2s both;
        }

        .hero-buttons {
            animation: fadeInUp 1s ease 0.4s both;
        }

        /* SECTIONS */
        .section {
            padding: 80px 20px;
            text-align: center;
            background: white;
            margin: 40px auto;
            border-radius: 15px;
            max-width: 1200px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            position: relative;
            overflow: hidden;
        }

        .section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: linear-gradient(to right, var(--primary), var(--secondary));
        }

        .section h2 {
            font-size: 2.5rem;
            margin-bottom: 30px;
            color: var(--secondary);
            position: relative;
            display: inline-block;
        }

        .section h2::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 4px;
            background: var(--primary);
            border-radius: 2px;
        }

        .section p {
            font-size: 1.1rem;
            max-width: 800px;
            margin: 0 auto 30px;
            color: #555;
        }

        /* TRAINER SECTION */
        .trainer {
            background: linear-gradient(135deg, rgba(26, 35, 126, 0.9), rgba(198, 40, 40, 0.9)),
                        url('assets/images/trainer.jpg') center/cover no-repeat fixed;
            color: white;
            padding: 100px 20px;
            text-align: center;
            position: relative;
        }

        .trainer::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(45deg, rgba(0,0,0,0.2) 0%, transparent 100%);
        }

        .trainer-content {
            position: relative;
            z-index: 2;
            max-width: 800px;
            margin: 0 auto;
        }

        .trainer h2 {
            font-size: 2.8rem;
            margin-bottom: 20px;
            color: var(--accent);
        }

        /* FEATURES GRID */
        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
            margin-top: 50px;
            padding: 20px;
        }

        .feature {
            background: #f8f9fa;
            padding: 30px;
            border-radius: 10px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            border-top: 4px solid var(--primary);
        }

        .feature:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
        }

        .feature h3 {
            color: var(--secondary);
            margin-bottom: 15px;
            font-size: 1.5rem;
        }

        .feature p {
            color: #666;
            margin: 0;
        }

        /* BUTTONS */
        .btn {
            display: inline-block;
            margin: 10px;
            padding: 14px 32px;
            background: linear-gradient(to right, var(--primary), var(--secondary));
            color: white;
            text-decoration: none;
            border-radius: 50px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            position: relative;
            overflow: hidden;
        }

        .btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s ease;
        }

        .btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
        }

        .btn:hover::before {
            left: 100%;
        }

        .btn-outline {
            background: transparent;
            border: 2px solid white;
            color: white;
        }

        .btn-outline:hover {
            background: white;
            color: var(--secondary);
        }

        /* FOOTER */
        footer {
            background: linear-gradient(to right, var(--dark), var(--secondary));
            color: white;
            padding: 60px 20px 30px;
            margin-top: 60px;
        }

        .footer-content {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 40px;
            margin-bottom: 40px;
        }

        .footer-section h3 {
            color: var(--accent);
            margin-bottom: 20px;
            font-size: 1.5rem;
            position: relative;
            padding-bottom: 10px;
        }

        .footer-section h3::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 50px;
            height: 3px;
            background: var(--primary);
        }

        .footer-section p, .footer-section a {
            color: #ddd;
            margin-bottom: 10px;
            display: block;
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .footer-section a:hover {
            color: var(--accent);
            padding-left: 5px;
        }

        .social-links {
            display: flex;
            gap: 15px;
            margin-top: 15px;
        }

        .social-links a {
            width: 40px;
            height: 40px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
        }

        .social-links a:hover {
            background: var(--primary);
            transform: translateY(-3px);
        }

        .map-container {
            margin-top: 20px;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }

        iframe {
            width: 100%;
            height: 250px;
            border: 0;
        }

        .copyright {
            text-align: center;
            padding-top: 30px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            color: #aaa;
            font-size: 0.9rem;
        }

        /* ANIMATIONS */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* RESPONSIVE */
        @media (max-width: 768px) {
            header {
                flex-direction: column;
                padding: 15px;
            }
            
            nav {
                margin-top: 15px;
                flex-wrap: wrap;
                justify-content: center;
            }
            
            .hero h1 {
                font-size: 2.5rem;
            }
            
            .section {
                padding: 50px 15px;
                margin: 20px;
            }
            
            .features-grid {
                grid-template-columns: 1fr;
            }
        }

        /* DECORATIVE ELEMENTS */
        .karate-symbol {
            position: absolute;
            opacity: 0.03;
            font-size: 20rem;
            z-index: 1;
            user-select: none;
        }

        .section:nth-child(odd) .karate-symbol {
            right: 5%;
            bottom: 5%;
        }

        .section:nth-child(even) .karate-symbol {
            left: 5%;
            top: 5%;
        }
    </style>
</head>

<body>

<!-- HEADER -->
<header>
    <div class="logo">
        <img src="./images/logo.jpg" alt="Maharshi Karate Academy Logo">
        <div class="logo-text">
            <h2>Maharshi Karate Academy</h2>
            <small>Traditional Karate Training</small>
        </div>
    </div>

    <nav>
        <a href="user/register.php">Register</a>
        <a href="user/login.php">Student Login</a>
        <a href="admin/login.php">Admin</a>
        <a href="user/gallery.php">Gallery</a>
    </nav>
</header>

<!-- HERO -->
<div class="hero">
    <div class="hero-content">
        <h1>Train Your Body. Train Your Mind.</h1>
        <p>Discipline • Strength • Confidence • Excellence</p>
        <div class="hero-buttons">
            <a href="user/register.php" class="btn">Start Your Journey</a>
            <a href="user/gallery.php" class="btn btn-outline">View Gallery</a>
        </div>
    </div>
</div>

<!-- ABOUT -->
<div class="section">
    <div class="karate-symbol">🥋</div>
    <h2>About Our Academy</h2>
    <p>
        Maharshi Karate Academy combines traditional martial arts values with modern training techniques. 
        We focus on holistic development - building physical strength, mental discipline, and character 
        excellence in students of all ages under professional guidance.
    </p>
    <div class="features-grid">
        <div class="feature">
            <h3>Expert Instructors</h3>
            <p>Learn from certified black belt instructors with decades of experience</p>
        </div>
        <div class="feature">
            <h3>Traditional Values</h3>
            <p>Respect, discipline, and honor integrated into every lesson</p>
        </div>
        <div class="feature">
            <h3>Modern Facility</h3>
            <p>State-of-the-art training equipment and safe practice environment</p>
        </div>
    </div>
</div>

<!-- TRAINER SECTION -->
<div class="trainer">
    <div class="trainer-content">
        <h2>Professional Karate Training</h2>
        <p style="font-size: 1.2rem; color: #fff;">Certified Black Belt Instructors • Traditional Karate • Modern Techniques</p>
        <p style="margin-top: 20px; font-size: 1.1rem;">Our trainers are dedicated to helping you achieve your full potential</p>
        <a href="user/register.php" class="btn" style="margin-top: 30px;">Meet Our Trainers</a>
    </div>
</div>

<!-- WHY JOIN -->
<div class="section">
    <div class="karate-symbol">⚡</div>
    <h2>Why Choose Karate?</h2>
    <p>
        Karate is more than just self-defense - it's a journey of personal transformation
    </p>
    <div class="features-grid">
        <div class="feature">
            <h3>Physical Fitness</h3>
            <p>Improves strength, flexibility, coordination, and overall health</p>
        </div>
        <div class="feature">
            <h3>Self-Defense</h3>
            <p>Practical skills to protect yourself and loved ones with confidence</p>
        </div>
        <div class="feature">
            <h3>Mental Focus</h3>
            <p>Enhances concentration, discipline, and stress management</p>
        </div>
        <div class="feature">
            <h3>Character Building</h3>
            <p>Develops respect, humility, perseverance, and leadership qualities</p>
        </div>
    </div>
</div>

<!-- FOOTER -->
<footer>
    <div class="footer-content">
        <div class="footer-section">
            <h3>Contact Information</h3>
            <p>📍 Kalavad Road, Rajkot - 360005</p>
            <p>📞 <a href="tel:9876543210">+91 98765 43210</a></p>
            <p>📧 <a href="mailto:maharshikarate@gmail.com">maharshikarate@gmail.com</a></p>
            <p>🕒 Mon-Sat: 6 AM - 9 PM | Sun: 8 AM - 12 PM</p>
        </div>

        <div class="footer-section">
            <h3>Quick Links</h3>
            <a href="user/register.php">New Registration</a>
            <a href="user/login.php">Student Portal</a>
            <a href="admin/login.php">Admin Panel</a>
            <a href="user/gallery.php">Photo Gallery</a>
        </div>

        <div class="footer-section">
            <h3>Follow Us</h3>
            <p>Stay connected for updates and events</p>
            <div class="social-links">
                <a href="#" target="_blank" title="Facebook">📘</a>
                <a href="#" target="_blank" title="Instagram">📸</a>
                <a href="#" target="_blank" title="YouTube">▶️</a>
                <a href="#" target="_blank" title="Twitter">🐦</a>
            </div>
        </div>
    </div>

    <div class="map-container">
        <iframe 
            src="https://www.google.com/maps?q=Kalavad%20Road%20Rajkot%20Humming%20Bird&output=embed">
        </iframe>
    </div>

    <div class="copyright">
        <p>© 2024 Maharshi Karate Academy. All rights reserved. | Traditional Karate Training Since 2010</p>
    </div>
</footer>

<script>
    // Simple animation on scroll
    document.addEventListener('DOMContentLoaded', function() {
        const sections = document.querySelectorAll('.section, .trainer');
        
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = 1;
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, {
            threshold: 0.1
        });

        sections.forEach(section => {
            section.style.opacity = 0;
            section.style.transform = 'translateY(20px)';
            section.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
            observer.observe(section);
        });

        // Add current year to copyright
        const yearSpan = document.querySelector('.copyright p');
        if (yearSpan) {
            yearSpan.innerHTML = yearSpan.innerHTML.replace('2024', new Date().getFullYear());
        }
    });
</script>

</body>
</html>