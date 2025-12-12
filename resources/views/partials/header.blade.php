<header>
    <nav>
        <!-- Logo -->
        <div class="logo">
            <a href="{{ route('home') }}">
                <img src="{{ asset('images/logo.png') }}" alt="Logo">
            </a>
        </div>

        <!-- Menu -->
        <ul>
            <li><a href="{{ route('home') }}">Kryesore</a></li>
            <li><a href="{{ route('services') }}">Shërbimet</a></li>
            <li><a href="{{ route('prices') }}">Çmimet</a></li>
            <li><a href="{{ route('about') }}">Rreth nesh</a></li>
            <li><a href="{{ route('contact') }}">Kontakto</a></li>
        </ul>
    </nav>
</header>

<style>
    header {
        padding: 15px 40px;
        background-color: white;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }

    nav {
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    /* Logo */
    .logo img {
        height: 80px;
    }

   /* Menu */
nav ul {
    display: flex;
    list-style: none;
    margin: 0 50px; /* hapësira jashtë */
    padding: 50px 35px; /* rrit lartësinë e menusë */
    gap: 20px; /* hapësira midis link-eve */
    background-color: #006837;
    border-radius: 10px;
    font-size: 18px; /* madhësia e tekstit */
    width: 100%; /* menuja zgjatet sa gjerësia e parent-it */
    justify-content: space-between;
}


nav ul li a {
    text-decoration: none;
    color: white; /* Teksti i bardhë */
    font-size: 20px;
    transition: color 0.3s;
}


    nav ul li a:hover {
        color: #cce5cc; /* Efekt hover më i lehtë */
    }

    /* Responsive */
    @media (max-width: 768px) {
        nav {
            flex-direction: column;
            align-items: flex-start;
            gap: 15px;
        }

        nav ul {
            flex-direction: column;
            width: 100%;
            border-radius: 10px;
        }
    }
</style>
