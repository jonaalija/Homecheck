<!DOCTYPE html>
<html lang="sq">
<head>
    <meta charset="UTF-8">
    <title>Header HomeCheck</title>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        /* General */
        header {
            background-color: white;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            font-family: Arial, sans-serif;
        }

        /* Tape */
        .tape {
            background-color: #0c706a;
            padding: 8px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 14px;
        }

        .contact-info span {
            margin-right: 20px;
            color: white;
        }

        .contact-info i {
            color: #ffd642;
            margin-right: 5px;
        }

        /* Social icons */
        .social-icons a {
            color: #ffd642;
            margin-left: 15px;
            font-size: 16px;
            transition: transform 0.3s;
        }

        .social-icons a:hover {
            transform: scale(1.2);
        }

        /* Nav */
        nav {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 15px 40px;
            gap: 20px;
        }

        /* Logo */
        .logo img {
            height: 80px;
        }

        /* Menu */
        nav ul {
            display: flex;
            list-style: none;
            margin: 0 50px;
            padding: 20px 35px;
            gap: 20px;
            background-color: #0c706a;
            border-radius: 10px;
            width: 100%;
            justify-content: space-between;
        }

        nav ul li a {
            text-decoration: none;
            color: white;
            font-size: 18px;
            transition: color 0.3s;
        }

        nav ul li a:hover {
            color: #cce5cc;
        }

        /* CTA Button */
        .cta-btn {
            background-color: #ffd642;
            color: #006837;
            padding: 12px 25px;
            border-radius: 8px;
            font-weight: bold;
            text-decoration: none;
            white-space: nowrap;
            transition: background 0.3s, transform 0.3s;
        }

        .cta-btn:hover {
            background-color: #e6c200;
            transform: translateY(-2px);
        }

        /* =========================
   RESPONSIVE - PHONE (Hamburger)
========================= */
@media (max-width: 768px) {

    /* Tape stacks */
    .tape {
        flex-direction: column;
        text-align: center;
        padding: 12px 16px;
    }

    .contact-info span {
        display: block;
        margin: 4px 0;
    }

    /* Nav layout */
    .nav {
        padding: 12px 16px;
        flex-wrap: wrap;
        align-items: center;
    }

    .logo img {
        height: 60px;
    }

    /* Show hamburger */
    .menu-toggle {
        display: block;
        margin-left: auto;
    }

    /* Menu becomes dropdown */
    .nav-menu {
        display: none;              /* hidden by default */
        width: 100%;
        margin: 12px 0 0;
        padding: 12px;
        flex-direction: column;
        align-items: flex-start;
        gap: 10px;
        border-radius: 12px;
    }

    .nav-menu.open {
        display: flex;              /* show when open */
    }

    .nav-menu li {
        width: 100%;
    }

    .nav-menu li a {
        display: block;
        width: 100%;
        padding: 10px 12px;
        border-radius: 10px;
        font-size: 16px;
    }

    .nav-menu li a:hover {
        background: rgba(255, 214, 66, 0.18);
        color: #fff;
    }

    /* CTA takes full width under menu */
    .cta-btn {
        width: 100%;
        text-align: center;
        margin-top: 12px;
    }
}

/* =========================
   SMALL PHONES
========================= */
@media (max-width: 480px) {
    .logo img {
        height: 54px;
    }
}
        
    </style>
</head>
<body>

<header>
    <!-- Tape -->
    <div class="tape">
        <div class="contact-info">
            <span><i class="fas fa-envelope"></i> info@homecheck.com</span>
            <span><i class="fas fa-phone"></i> +355 69 XXX XXX</span>
        </div>

        <div class="social-icons">
            <a href="#"><i class="fab fa-facebook-f"></i></a>
            <a href="#"><i class="fab fa-instagram"></i></a>
            <a href="#"><i class="fab fa-linkedin-in"></i></a>
        </div>
    </div>

    <!-- Navigation -->
    <nav>
        <div class="logo">
            <a href="{{ route('home') }}">
                <img src="{{ asset('images/logo.png') }}" alt="Logo">
            </a>
        </div>

        <ul>
            <li><a href="{{ route('home') }}">Home</a></li>
            <li><a href="{{ route('services') }}">Services</a></li>
            <li><a href="{{ route('about') }}">About Us</a></li>
            <li><a href="{{ route('contact') }}">Contact Us</a></li>
        </ul>

        <a href="#" class="cta-btn">Log In</a>
    </nav>
</header>

</body>
</html>
