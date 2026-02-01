<footer class="footer">
    <div class="footer-top">
        <!-- Left -->
        <div class="footer-col footer-brand">
            <div class="brand">
                    <svg xmlns="http://www.w3.org/2000/svg" height="24" width="24" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="size-6">
  <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 12 8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
</svg>
                <h2>HomeCheck</h2>
            </div>
            <p>
                For overseas owners who want peace, security and an apartment
                under regular control.
            </p>

            <div class="socials">
                <a href="#"><i class="fab fa-facebook-f"></i></a>
                <a href="#"><i class="fab fa-twitter"></i></a>
                <a href="#"><i class="fab fa-pinterest-p"></i></a>
                <a href="#"><i class="fab fa-instagram"></i></a>
                <a href="#"><i class="fab fa-youtube"></i></a>
            </div>
        </div>

        <!-- Company -->
        <div class="footer-col">
            <h3>Company</h3>
            <ul>
                <li><a href="#">Our Team</a></li>
                <li><a href="#">Pricing</a></li>
                <li><a href="#">Testimonial</a></li>
                <li><a href="#">FAQs</a></li>
                <li><a href="#">Contact Us</a></li>
            </ul>
        </div>

        <!-- Contact -->
        <div class="footer-col">
            <h3>Contact</h3>
            <ul class="contact-info">
                <li>+355 69 XXX XXX</li>
                <li>info@homecheck.com</li>
                <li>Shkodër, Albania</li>
            </ul>
        </div>

        <!-- Newsletter -->
        <div class="footer-col">
            <h3>Get the latest information</h3>
            <form class="newsletter">
                <input type="email" placeholder="Email address">
                <button type="submit">➜</button>
            </form>
        </div>
    </div>

    <!-- Bottom bar -->
    <div class="footer-bottom">
        <p>Copyright © 2025 HomeCheck. All Rights Reserved.</p>
        <div class="bottom-links">
            <a href="#">User Terms & Conditions</a>
            <span>|</span>
            <a href="#">Privacy Policy</a>
        </div>
    </div>
</footer>


<style>
.footer {
    font-family: 'Poppins', sans-serif;
}

/* TOP */
.footer-top {
    background: #0f766e;
    color: #fff;
    padding: 60px 80px;
    display: flex;
    flex-wrap: wrap;
    gap: 40px;
}

.footer-col {
    flex: 1;
    min-width: 220px;
}

.footer-brand .brand {
    display: flex;
    align-items: center;
    gap: 10px;
}

.footer-brand h2 {
    font-size: 24px;
}

.footer-brand p {
    margin: 15px 0;
    font-size: 14px;
    line-height: 1.6;
}

/* Social icons */
.socials {
    display: flex;
    gap: 10px;
}

.socials a {
    width: 36px;
    height: 36px;
    background: #1e8f86;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    transition: 0.3s;
}

.socials a:hover {
    background: #ffd84d;
    color: #000;
}

/* Lists */
.footer-col h3 {
    margin-bottom: 15px;
    font-size: 18px;
}

.footer-col ul {
    list-style: none;
    padding: 0;
}

.footer-col ul li {
    margin-bottom: 10px;
    font-size: 14px;
}

.footer-col ul li a {
    color: white;
    text-decoration: none;
}

.footer-col ul li a:hover {
    text-decoration: underline;
}

/* Newsletter */
.newsletter {
    display: flex;
    margin-top: 10px;
}

.newsletter input {
    flex: 1;
    padding: 12px;
    border-radius: 6px 0 0 6px;
    border: none;
    outline: none;
}

.newsletter button {
    background: #ffd84d;
    border: none;
    padding: 0 18px;
    font-size: 18px;
    border-radius: 0 6px 6px 0;
    cursor: pointer;
}

/* BOTTOM */
.footer-bottom {
    background: #ffd84d;
    color: #000;
    padding: 15px 80px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-size: 14px;
}

.footer-bottom a {
    color: #000;
    text-decoration: none;
}

.footer-bottom a:hover {
    text-decoration: underline;
}

/* =========================
   RESPONSIVE - PHONE
========================= */
@media (max-width: 768px) {
  .footer-top {
    padding: 35px 20px;
    gap: 25px;
    flex-direction: column; /* kolona një poshtë tjetrës */
  }

  .footer-col {
    width: 100%;
    min-width: 100%;
  }

  .newsletter {
    max-width: 100%;
  }

  .footer-bottom {
    padding: 15px 20px;
    flex-direction: column;
    text-align: center;
  }

  .bottom-links {
    justify-content: center;
  }
}

/* =========================
   RESPONSIVE - SMALL PHONES
========================= */
@media (max-width: 480px) {
  .footer-brand h2 {
    font-size: 20px;
  }

  .footer-col h3 {
    font-size: 16px;
  }

  .newsletter input {
    padding: 11px;
  }

  .newsletter button {
    padding: 0 14px;
  }
}

</style>
