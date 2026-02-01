@extends('layouts.app')

@section('title', 'Home')

@section('content')

<section class="hero">
    <div class="hero-content">
        <span class="hero-badge">
            The Best Inspection Services Solution
        </span>

        <h1>
           Professional inspection of your home,
          <span>without being in Albania</span>
        </h1>

        <p>
           For overseas owners who want peace, security
           and a home under regular inspection.
        </p>

        <div class="hero-actions">
            <a href="{{ url('shopping') }}" class="btn-primary">
            View packages →
            </a>
            <a href="#" class="btn-link">
            All services
            </a>
        </div>
    </div>

    <div class="hero-images">
        <div class="main-image">
            
            <img src="{{ asset('images/insp.jpg') }}" alt="Home inspection">
        </div>

        <div class="side-image">
            <img src="{{ asset('images/home2.jpg') }}" alt="Inspection">
        </div>
    </div>
</section>


<section class="services">
    <div class="services-header">
        <div>
            <span class="section-tag">— Our Services</span>
            <h2>
                Explore <br>
                <span>Our Services</span>
            </h2>
        </div>

        <a href="#" class="services-btn">
            View all →
        </a>
    </div>

    <div class="services-cards">
        <!-- Card 1 -->
        <div class="service-card light">
            <h3>Detailed reporting</h3>
            <p>Detailed reports with photos and descriptions for every inspection of the property.</p>

            <div class="image-box">
                <img src="{{ asset('images/reporting.jpg') }}" alt="">
                <span class="icon-btn">✔</span>
            </div>
        </div>

        <!-- Card 2 -->
        <div class="service-card dark">
            <h3>Maintenance & Cleaning</h3>
            <p>Professional services for property maintenance and cleaning.</p>

            <div class="image-box">
                <img src="{{ asset('images/cleaning.jpg') }}" alt="">
                <span class="icon-btn yellow">✔</span>
            </div>
        </div>

        <!-- Card 3 -->
        <div class="service-card dark">
            <h3>Airbnb Support</h3>
            <p>Management and support for properties with short-term rentals.</p>

            <div class="image-box">
                <img src="{{ asset('images/airbnb.jpg') }}" alt="">
                <span class="icon-btn yellow">✔</span>
            </div>
        </div>
    </div>
</section>
<!-- OUR PROCESS -->
<section class="process">
    <span class="section-tag">— Our Process</span>
    <h2>
        Here’s <span>How It Works</span>
    </h2>

    <div class="process-steps">
        <div class="process-step">
            <div class="icon">
                <svg xmlns="http://www.w3.org/2000/svg"
     width="30"
     height="30"
     fill="none"
     viewBox="0 0 24 24"
     stroke-width="2"
     stroke="currentColor"
     class="size-6">
  <path stroke-linecap="round" stroke-linejoin="round"
        d="M11.35 3.836c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 0 0 .75-.75 2.25 2.25 0 0 0-.1-.664m-5.8 0A2.251 2.251 0 0 1 13.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m8.9-4.414c.376.023.75.05 1.124.08 1.131.094 1.976 1.057 1.976 2.192V16.5A2.25 2.25 0 0 1 18 18.75h-2.25m-7.5-10.5H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V18.75m-7.5-10.5h6.375c.621 0 1.125.504 1.125 1.125v9.375m-8.25-3 1.5 1.5 3-3.75" />
</svg>

<span>01</span>
            </div>
            <h4>Book a Service</h4>
            <p>Through our website you can register and pay for a service you need.</p>
        </div>

        <div class="line"></div>

        <div class="process-step">
            <div class="icon">
                <svg xmlns="http://www.w3.org/2000/svg" 
     width="30"
     height="30"
     fill="none"
     viewBox="0 0 24 24"
     stroke-width="2"
     stroke="currentColor"
     class="size-6">
  <path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 0 0 3.741-.479 3 3 0 0 0-4.682-2.72m.94 3.198.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0 1 12 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 0 1 6 18.719m12 0a5.971 5.971 0 0 0-.941-3.197m0 0A5.995 5.995 0 0 0 12 12.75a5.995 5.995 0 0 0-5.058 2.772m0 0a3 3 0 0 0-4.681 2.72 8.986 8.986 0 0 0 3.74.477m.94-3.197a5.971 5.971 0 0 0-.94 3.197M15 6.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm6 3a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Zm-13.5 0a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Z" />
</svg>
 <span>02</span>
            </div>
            <h4>Team Arrives</h4>
            <p>Our team will arrive at the designated location of your home for investigation.</p>
        </div>

        <div class="line"></div>

        <div class="process-step">
            <div class="icon">
                <svg xmlns="http://www.w3.org/2000/svg" 
                 width="30"
     height="30"
    fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="size-6">
  <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
</svg>
 <span>03</span>
            </div>
            <h4>Inspection Process</h4>
            <p>A detailed inspection of your home is carried out according to your requirements.</p>
        </div>

        <div class="line"></div>

        <div class="process-step">
            <div class="icon">
            <svg xmlns="http://www.w3.org/2000/svg" 
             width="30"
             height="30"
             fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="size-6">
  <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m.75 12 3 3m0 0 3-3m-3 3v-6m-1.5-9H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
</svg>
 <span>04</span>
            </div>
            <h4>Final Result</h4>
            <p>Ultimately, every report about your home is passed to you through the platforms we offer.</p>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="cta">
    <div class="cta-content">
        <h3>
            <span>Book Affordable Services:</span>
            Save Time and Money with Us!
        </h3>
        <a href="{{ url('shopping') }}" class="cta-btn">
            Book a Services
        </a>
    </div>
</section>
<section>
    <br>
    <br>
    <br>
    <br>
    <br>
</section>
@endsection

@push('styles')
<style>
/* HomeLabel Section */
.homelabel-section {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 50px;
    padding: 50px;
    background-color: #b4d8c7;
}

/* Content */
.homelabel-content {
    font-family: 'Poppins', sans-serif;
    max-width: 500px;
    text-align: left;
}

.homelabel-subtitle {
    font-size: 14px;
    color: #006837;
    text-transform: uppercase;
    margin-bottom: 10px;
}

.homelabel-title {
    font-size: 28px;
    font-weight: bold;
    color: #2e2e2e;
    margin-bottom: 15px;
}

.homelabel-description {
    font-size: 16px;
    color: #444;
    line-height: 1.6;
    margin-bottom: 20px;
}

/* Button */
.homelabel-button {
    display: inline-block;
    background: #000000ff;
    color: white;
    padding: 12px 20px;
    text-decoration: none;
    font-size: 14px;
    font-weight: bold;
    border-radius: 5px;
    transition: 0.3s;
}

.homelabel-button:hover {
    background: #4d6b5dff;
}

/* Image */
.homelabel-image img {
    max-width: 500px;
    height: auto;
    border-radius: 10px;
}
.homelabel-image1 img {
    max-width: 400px; /* pak më i vogël horizontalisht */
    max-height: 400px; /* kufizon lartësinë */
    width: 100%; /* mbush hapësirën e kartës */
    height: auto; /* ruan raportin e imazhit */
    object-fit: cover; /* mbush kornizën pa deformim */
    border-radius: 10px;
}


/* Home Cards Section */
.home-container {
    display: flex;
    justify-content: center;
    gap: 20px;
    flex-wrap: wrap;
    padding: 20px;
}

.home-card {
    font-family: 'Poppins', sans-serif;
    background-color: #fff;
    display: flex;
    flex-direction: column;
    justify-content: flex-start; /* Teksti fillon nga maja */
    align-items: center;
    width: 300px;
    height: 350px; /* Uniform height për të gjitha kartat */
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    text-align: center; /* Tekst i qendruar */
    position: relative;
}

/* Badge */
.badge {
    position: absolute;
    top: 10px;
    left: 10px;
    background: black;
    color: white;
    font-size: 12px;
    font-weight: bold;
    padding: 4px 8px;
    border-radius: 3px;
}

/* Imazhi */
.home-image {
    width: 100%;
    height: 200px; /* Uniform height */
    object-fit: cover; /* Ruan raportin dhe mbush kornizën */
    border-radius: 5px;
}

/* Informacioni */
.home-info {
    margin-top: 10px;
    width: 100%; /* Teksti mbush kartën horizontalisht */
}

/* Rating */
.rating {
    display: flex;
    align-items: center;
    gap: 8px;
    justify-content: center;
}

.stars i {
    font-size: 12px;
    color: black;
    transition: color 0.3s ease;
}

.stars i:hover {
    color: gold;
}

.reviews {
    font-size: 12px;
    color: #666;
}

/* Kategoria dhe titulli */
.category {
    color: #d28b5a;
    font-size: 14px;
    font-weight: bold;
}

.home-title {
    font-size: 18px;
    font-weight: 600;
    min-height: 50px; /* Uniform height për të gjitha titujt */
    margin: 5px 0;
}

/* Responsive për celular */
@media (max-width: 768px) {
    .home-container {
        flex-direction: column;
        align-items: center;
    }
    .home-card {
        width: 90%;
        height: auto;
    }
    .home-image {
        height: 180px;
    }
}


/* Responsive */
@media (max-width: 768px) {
    .homelabel-section {
        flex-direction: column;
        text-align: center;
    }
    .homelabel-content {
        max-width: 100%;
    }
    .homelabel-image img {
        max-width: 100%;
    }
    .home-container {
        flex-direction: column;
        align-items: center;
    }
}
.hero {
    display: grid;
    grid-template-columns: 1fr 1fr;
    align-items: center;
    padding: 80px 80px;
    background: #f9fdfc;
    gap: 40px;
}

/* LEFT CONTENT */
.hero-badge {
    display: inline-block;
    background: #e6f4f1;
    color: #0c706a;
    padding: 8px 16px;
    border-radius: 20px;
    font-size: 14px;
    margin-bottom: 20px;
}

.hero-content h1 {
    font-size: 48px;
    line-height: 1.2;
    margin-bottom: 20px;
    color: #222;
}

.hero-content h1 span {
    color: #0c706a;
}

.hero-content p {
    font-size: 18px;
    color: #666;
    max-width: 520px;
    margin-bottom: 30px;
}

.hero-actions {
    display: flex;
    align-items: center;
    gap: 25px;
}

.btn-primary {
    background: #ffd642;
    color: #222;
    padding: 14px 28px;
    border-radius: 30px;
    font-weight: bold;
    text-decoration: none;
    transition: transform 0.3s;
}

.btn-primary:hover {
    transform: translateY(-2px);
}

.btn-link {
    color: #222;
    font-weight: 500;
    text-decoration: underline;
}

/* RIGHT IMAGES */
.hero-images {
    position: relative;
    display: flex;
    align-items: center;
    gap: 30px;
}

.main-image {
    position: relative;
}

.main-image img {
    width: 360px;
    height: 460px;
    object-fit: cover;
    border-radius: 100px;
}

.side-image img {
    width: 200px;
    height: 260px;
    object-fit: cover;
    border-radius: 70px;
}

/* FLOATING BADGES */
.badge {
    position: absolute;
    background: white;
    padding: 10px 16px;
    border-radius: 20px;
    font-size: 14px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    white-space: nowrap;
}

.badge-top {
    top: 40px;
    right: -80px;
}

.badge-bottom {
    bottom: 60px;
    left: -80px;
}

/* RESPONSIVE */
@media (max-width: 992px) {
    .hero {
        grid-template-columns: 1fr;
        text-align: center;
    }

    .hero-actions {
        justify-content: center;
    }

    .hero-images {
        justify-content: center;
    }

    .badge {
        display: none;
    }
}
.services {
    background: #0c706a;
    padding: 80px;
    color: white;
}

/* HEADER */
.services-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 50px;
}

.section-tag {
    font-size: 14px;
    opacity: 0.8;
}

.services-header h2 {
    font-size: 42px;
    margin-top: 10px;
}

.services-header h2 span {
    color: #ffd642;
}

.services-btn {
    background: #ffd642;
    color: #222;
    padding: 14px 26px;
    border-radius: 30px;
    font-weight: bold;
    text-decoration: none;
}

/* CARDS */
.services-cards {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 30px;
}

.service-card {
    border-radius: 20px;
    padding: 30px;
}

.service-card h3 {
    margin-bottom: 10px;
}

.service-card p {
    font-size: 15px;
    opacity: 0.85;
    margin-bottom: 25px;
}

/* Light & Dark cards */
.service-card.light {
    background: white;
    color: #222;
}

.service-card.dark {
    background: #2e8b82;
}

/* IMAGE */
.image-box {
    position: relative;
}

.image-box img {
    width: 100%;
    height: 230px;
    object-fit: cover;
    border-radius: 15px;
}

/* ICON */
.icon-btn {
    position: absolute;
    bottom: 15px;
    right: 15px;
    background: #0c706a;
    color: white;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
}

.icon-btn.yellow {
    background: #ffd642;
    color: #222;
}

/* RESPONSIVE */
@media (max-width: 992px) {
    .services {
        padding: 40px 20px;
    }

    .services-cards {
        grid-template-columns: 1fr;
    }

    .services-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 20px;
    }
}
/* PROCESS SECTION */
.process {
    padding: 80px;
    text-align: center;
    background: #ffffff;
}

.process h2 {
    font-size: 42px;
    margin: 15px 0 60px;
}

.process h2 span {
    color: #0c706a;
}

.process-steps {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 25px;
}

.process-step {
    max-width: 220px;
}

.process-step h4 {
    margin: 15px 0 8px;
}

.process-step p {
    font-size: 14px;
    color: #666;
}

/* ICON */
.process-step .icon {
    width: 80px;
    height: 80px;
    background: #0c706a;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 28px;
    position: relative;
    margin: 0 auto;
}

.process-step .icon span {
    position: absolute;
    top: -5px;
    right: -5px;
    background: #ffd642;
    color: #222;
    font-size: 12px;
    width: 26px;
    height: 26px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
}

/* LINE */
.line {
    width: 60px;
    height: 2px;
    background: #ccc;
}

/* CTA */
.cta {
    background: #0c706a;
    padding: 50px 80px;
}

.cta-content {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.cta h3 {
    color: white;
    font-size: 32px;
}

.cta h3 span {
    color: #ffd642;
}

/* CTA BUTTON */
.cta-btn {
    background: #ffd642;
    color: #222;
    padding: 14px 30px;
    border-radius: 30px;
    font-weight: bold;
    text-decoration: none;
}

/* RESPONSIVE */
/* =========================
   RESPONSIVE - PHONE
========================= */
@media (max-width: 768px) {

  /* PAGE PADDING */
  .hero,
  .services,
  .process,
  .cta {
    padding: 40px 20px !important;
  }

  /* HERO */
  .hero {
    grid-template-columns: 1fr;
    gap: 25px;
    text-align: center;
  }

  .hero-content h1 {
    font-size: 32px;
    line-height: 1.25;
  }

  .hero-content p {
    font-size: 16px;
    margin: 0 auto 22px;
  }

  .hero-actions {
    justify-content: center;
    flex-wrap: wrap;
    gap: 12px;
  }

  .btn-primary,
  .services-btn,
  .cta-btn {
    width: 100%;
    max-width: 320px;
    justify-content: center;
    display: inline-flex;
  }

  /* HERO IMAGES */
  .hero-images {
    justify-content: center;
    gap: 14px;
  }

  .main-image img {
    width: 250px;
    height: 320px;
    border-radius: 70px;
  }

  .side-image img {
    width: 150px;
    height: 200px;
    border-radius: 55px;
  }

  /* SERVICES SECTION */
  .services-header {
    flex-direction: column;
    align-items: flex-start;
    gap: 15px;
  }

  .services-header h2 {
    font-size: 32px;
  }

  .services-cards {
    grid-template-columns: 1fr;
    gap: 18px;
  }

  .service-card {
    padding: 22px;
  }

  .image-box img {
    height: 200px;
  }

  /* PROCESS SECTION */
  .process h2 {
    font-size: 32px;
    margin-bottom: 35px;
  }

  .process-steps {
    flex-direction: column;
    gap: 25px;
  }

  .line {
    display: none;
  }

  .process-step {
    max-width: 320px;
  }

  /* CTA */
  .cta-content {
    flex-direction: column;
    text-align: center;
    gap: 18px;
  }

  .cta h3 {
    font-size: 24px;
    line-height: 1.3;
  }
}

/* =========================
   RESPONSIVE - SMALL PHONES
========================= */
@media (max-width: 480px) {

  .hero-content h1 {
    font-size: 28px;
  }

  .hero-badge {
    font-size: 12px;
    padding: 7px 14px;
  }

  .main-image img {
    width: 220px;
    height: 290px;
    border-radius: 60px;
  }

  .side-image img {
    width: 135px;
    height: 180px;
    border-radius: 50px;
  }

  .services-header h2,
  .process h2 {
    font-size: 28px;
  }
}


</style>
@endpush
