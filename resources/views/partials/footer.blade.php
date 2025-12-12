<footer>
    <div class="footer-container">
        <!-- Kolona e majte: Pershkrimi dhe Kontaktet -->
        <div class="footer-left">
            <h2>HomeCheck Albania</h2>
            <p>Welcome to HomeCheck Albania - Për pronarët jashtë shtetit që duan qetësi, siguri dhe një apartament nën kontroll të rregullt.</p>
            <p>📞 +1 23 456 789</p>
            <p>📧 support@homecheck.com</p>
            <p>📍 Shkoder</p>
        </div>

        <!-- Quick Links -->
        <div class="footer-links">
            <h3>HomeCheck</h3>
            <ul>
                <li><a href="#">Kryesore</a></li>
                <li><a href="#">Sherbimet</a></li>
                <li><a href="#">Rreth nesh</a></li>
                <li><a href="#">Cmimet</a></li>
                <li><a href="#">Kontakto</a></li>
            </ul>
        </div>

        <!-- My Account -->
        <div class="footer-account">
            <h3>My Account</h3>
            <ul>
                <li><a href="#">Sign In</a></li>
                <li><a href="#">Shiko detajet</a></li>
                <li><a href="#">Help</a></li>
            </ul>
        </div>

        <!-- Install App -->
        <div class="footer-install">
            <h3>Install App</h3>
            <p>From App Store or Google Play</p>
            <div class="app-images">
            <img src="{{ asset('install.png') }}" alt="Download App">
            </div>
            <p>Secured Payment Gateways</p>
            <img src="{{ asset('secured-payment.png') }}" alt="Payment Methods">
        </div>

        <!-- Social Media -->
        <div class="footer-social">
            <h3>Follow Us</h3>
            <div class="social-icons">
                <a href="#"><i class="fab fa-facebook"></i></a>
                <a href="#"><i class="fab fa-twitter"></i></a>
                <a href="#"><i class="fab fa-instagram"></i></a>
                <a href="#"><i class="far fa-envelope"></i></a>
                <a href="#"><i class="fab fa-youtube"></i></a>
            </div>
        </div>
    </div>

    <div class="footer-bottom">
        <p>© 2025 HomeCheck Albania. All Rights Reserved.</p>
    </div>
</footer>

<style>
footer {
    background-color: #111;
    color: white;
    padding: 40px 80px;
    font-family: 'Poppins', sans-serif;
}

.footer-container {
    display: flex;
    flex-wrap: wrap;
    justify-content: space-between;
}

.footer-container > div {
    flex: 1;
    margin: 10px;
    min-width: 200px;
}

.footer-container h2, .footer-container h3 {
    margin-bottom: 15px;
}

.footer-container p {
    font-size: 14px;
    line-height: 1.6;
}

.footer-links ul,
.footer-account ul {
    list-style: none;
    padding: 0;
}

.footer-links ul li,
.footer-account ul li {
    margin-bottom: 10px;
}

.footer-links ul li a,
.footer-account ul li a {
    color: white;
    text-decoration: none;
    transition: 0.3s ease;
}

.footer-links ul li a:hover,
.footer-account ul li a:hover {
    color: #3c8ab9;
}

.footer-install img {
    width: 150px;
    margin-top: 10px;
}

.app-images img {
    width: 100%;
    max-width: 180px;
}

.footer-social .social-icons {
    display: flex;
    gap: 10px;
}

.footer-social .social-icons a {
    color: white;
    font-size: 20px;
    transition: 0.3s;
}

.footer-social .social-icons a:hover {
    color: #3c8ab9;
}

.footer-bottom {
    text-align: center;
    margin-top: 20px;
    padding-top: 15px;
    border-top: 1px solid #444;
    font-size: 14px;
}

/* Responsive për celular */
@media (max-width: 768px) {
    .footer-container {
        flex-direction: column;
        align-items: center;
    }
    .footer-container > div {
        margin: 15px 0;
    }
}
</style>
