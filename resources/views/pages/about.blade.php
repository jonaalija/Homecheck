@extends('layouts.app')

@section('title', 'About Us')

@section('content')

<!-- Hero / Breadcrumb -->
<section class="about-hero">
    <h1>About Us</h1>
    <p>Home / <span>About Us</span></p>
</section>

<!-- About Section -->
<section class="about-section">
    <div class="about-container">

        <!-- Left: Image -->
        <div class="about-image">
            <img src="{{ asset('images/abt.jpg') }}" alt="Cleaning Service">
            <div class="play-button">▶</div>
        </div>

        <!-- Right: Content -->
        <div class="about-content">
            <small class="section-label">— About Us</small>

            <h2>
                Your Top Choice for <br>
                <span>Inspecting Services</span>
            </h2>

            <p>
                Our business offers a professional, reliable and transparent
                apartment inspection, monitoring and reporting service in Albania, 
                dedicated especially to owners living abroad and unable to personally 
                supervise their properties.

                We carry out periodic scheduled visits, visual and technical
                inspections of apartments, carefully documenting every aspect of the 
                apartment’s condition through quality photographs and videos. Each inspection 
                is accompanied by detailed, clear and structured reports, delivered in digital 
                format, to provide the owner with an accurate and reliable overview of their property.

                Our goal is to create peace of mind, security and trust, by becoming your eyes and
                ears in Albania and ensuring that your property is always under professional care.
            </p>

            <!-- Stats -->
            <div class="about-stats">
                <div>
                    <h3>6500+</h3>
                    <span>Mission Completed</span>
                </div>
                <div>
                    <h3>60+</h3>
                    <span>Expert Inspecting </span>
                </div>
                <div>
                    <h3>99%</h3>
                    <span>Satisfied Customer</span>
                </div>
            </div>

            <!-- Signature -->
            <div class="about-signature">
                <strong> Fatjona Alija</strong>
                <span>Fatjona Alija • CEO</span>
            </div>
        </div>

    </div>
</section>
<section class="why-choose">
    <div class="why-header">
        <div>
            <span class="section-label">— Why Choose Us</span>
            <h2>
                Why Choose Our <br>
                <span>Green Energy Solutions</span>
            </h2>
        </div>

        <a href="#" class="quote-btn">Get A Quote</a>
    </div>

    <div class="why-content">
        <!-- IMAGE -->
        <div class="why-image">
            <img src="{{ asset('images/abt1.jpg') }}" alt="Cleaning Service">

            <div class="image-tags">
                <span>House Cleaning</span>
                <span>Glass Cleaning</span>
                <span class="active">Kitchen Cleaning</span>
                <span>Office Cleaning</span>
                <span>Carpet Cleaning</span>
                <span>Floor Cleaning</span>
            </div>
        </div>

        <!-- FEATURES -->
        <div class="why-features">
            <div class="feature-box">
                <div class="icon">
                <svg xmlns="http://www.w3.org/2000/svg" 
                weight="40"
                height="40"
                fill="none" viewBox="0 0 24 24" stroke-width="1.5" 
                stroke="currentColor" class="size-6">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
</svg>
</div>
                <h4>Affordable Price</h4>
                <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit</p>
            </div>

            <div class="feature-box">
                <div class="icon">👷</div>
                <h4>Professional Team</h4>
                <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit</p>
            </div>

            <div class="feature-box">
                <div class="icon">💼</div>
                <h4>15+ Years Experience</h4>
                <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit</p>
            </div>

            <div class="feature-box">
                <div class="icon">🏆</div>
                <h4>Award Winning</h4>
                <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit</p>
            </div>
        </div>
    </div>
</section>


@endsection
<style>
    /* HERO */
.about-hero {
    background: #f7f9f9;
    padding: 80px 20px;
    text-align: center;
}

.about-hero h1 {
    font-size: 42px;
    font-weight: 700;
    margin-bottom: 10px;
    color: #1e1e1e;
}

.about-hero p {
    font-size: 15px;
    color: #777;
}

.about-hero span {
    color: #0b6f68;
    font-weight: 600;
}

/* MAIN SECTION */
.about-section {
    padding: 100px 20px;
    background: #fff;
}

.about-container {
    max-width: 1200px;
    margin: auto;
    display: flex;
    align-items: center;
    gap: 80px;
}

/* IMAGE */
.about-image {
    position: relative;
    width: 420px;
    height: 420px;
    border-radius: 50%;
    overflow: hidden;
}

.about-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.play-button {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    background: #fff;
    width: 70px;
    height: 70px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 22px;
    color: #0b6f68;
    cursor: pointer;
    box-shadow: 0 10px 30px rgba(0,0,0,0.15);
}

/* CONTENT */
.about-content {
    flex: 1;
}

.section-label {
    color: #0b6f68;
    font-weight: 600;
    font-size: 14px;
    letter-spacing: 1px;
}

.about-content h2 {
    font-size: 40px;
    font-weight: 700;
    margin: 15px 0 20px;
    line-height: 1.2;
}

.about-content h2 span {
    color: #0b6f68;
}

.about-content p {
    font-size: 16px;
    color: #666;
    max-width: 520px;
    margin-bottom: 40px;
}

/* STATS */
.about-stats {
    display: flex;
    gap: 50px;
    margin-bottom: 40px;
}

.about-stats h3 {
    font-size: 32px;
    color: #0b6f68;
    margin-bottom: 5px;
}

.about-stats span {
    font-size: 14px;
    color: #777;
}

/* SIGNATURE */
.about-signature strong {
    font-family: 'Brush Script MT', cursive;
    font-size: 26px;
    display: block;
    margin-bottom: 5px;
}

.about-signature span {
    font-size: 14px;
    color: #0b6f68;
}
/* WHY CHOOSE US */
.why-choose {
    padding: 100px 20px;
    background: #fff;
}

.why-header {
    max-width: 1200px;
    margin: auto;
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 60px;
}

.why-header h2 {
    font-size: 42px;
    font-weight: 700;
    line-height: 1.2;
}

.why-header h2 span {
    color: #0b6f68;
}

.quote-btn {
    background: #ffd84d;
    color: #000;
    padding: 14px 26px;
    border-radius: 30px;
    font-weight: 600;
    text-decoration: none;
}

/* CONTENT */
.why-content {
    max-width: 1200px;
    margin: auto;
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 60px;
    align-items: center;
}

/* IMAGE */
.why-image {
    position: relative;
    border-radius: 20px;
    overflow: hidden;
}

.why-image img {
    width: 100%;
    border-radius: 20px;
}

.image-tags {
    position: absolute;
    bottom: 15px;
    left: 15px;
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
}

.image-tags span {
    background: rgba(255,255,255,0.9);
    padding: 6px 14px;
    border-radius: 20px;
    font-size: 13px;
}

.image-tags .active {
    background: #0b6f68;
    color: #fff;
}

/* FEATURES */
.why-features {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 40px;
}

.feature-box .icon {
    font-size: 32px;
    margin-bottom: 15px;
}

.feature-box h4 {
    font-size: 20px;
    margin-bottom: 10px;
}

.feature-box p {
    font-size: 15px;
    color: #666;
}

/* RESPONSIVE */
@media (max-width: 992px) {
    .why-content {
        grid-template-columns: 1fr;
    }

    .why-header {
        flex-direction: column;
        gap: 20px;
        text-align: center;
    }
}

/* RESPONSIVE */
@media (max-width: 992px) {

    </style>
