@extends('layouts.app')

@section('title', 'Services')

@section('content')
<section class="about-hero">
    <h1>Services</h1>
    <p>Home / <span>Services</span></p>
</section>
<div class="section-divider"></div>

<section class="about-services">
<div class="icon-circle">1</div>
    <h2>Rreth shërbimeve HomeCheck Albania</h2>

    <div class="about-text">
        <p>
            Ne jemi përpjekur që shërbimet që ofrojmë të jenë në ndihmë të të gjithë pronarëve,
            sidomos atyre që ndodhen larg pronës së tyre. Prioriteti ynë kryesor është gjendja
            e pronës suaj, edhe kur ju nuk jeni fizikisht pranë.
        </p>
    </div>

    <p class="description">
        Shërbimi ynë konsiston në inspektimin e banesës suaj në kohë reale, sipas paketës që
        keni zgjedhur. Ne hyjmë në apartament dhe kryejmë një kontroll të shpejtë dhe të
        detajuar për çdo problem të mundshëm.
    </p>

    <h3>Çfarë përfshin inspektimi:</h3>

    <ul class="service-list">
        <li>Verifikimi i lagështisë dhe mykut</li>
        <li>Kontroll i bojlerit dhe pajisjeve elektrike</li>
        <li>Kontroll i dritave dhe energjisë elektrike</li>
        <li>Kontroll i frigoriferit</li>
        <li>Kontroll i dritareve dhe mbylljeve</li>
        <li>Kontroll për hyrje të paautorizuara</li>
        <li>Verifikim i sendeve personale</li>
        <li>Vlerësim për nevojë pastrimi ose dëmtime</li>
    </ul>

    <p class="description">
        Gjatë çdo inspektimi, gjendja e pronës dokumentohet me <strong>foto dhe video</strong>,
        të cilat ju dërgohen menjëherë në <strong>kohë reale</strong>.
    </p>

    <div class="service-images">
        <img src="{{ asset('images/aiservices.png') }}" alt="Inspektim banese">
        <img src="{{ asset('images/garden.png') }}" alt="Kontroll i pronës">
    </div>
</section>
<section class="extra-services">
    <div class="icon-circle">2</div>

    <h2>Shërbime shtesë <span>(pa abonim të detyrueshëm)</span></h2>

    <p class="intro">
        Përveç shërbimeve bazë të inspektimit dhe monitorimit, HomeCheck Albania ofron edhe
        një gamë shërbimesh shtesë, të cilat aktivizohen vetëm sipas nevojës suaj.
    </p>

    <p class="intro">
        Po planifikoni të vini për pushime në Shqipëri dhe dëshironi që banesa juaj t’ju presë
        e pastër, e rregulluar dhe gati për përdorim?  
        Mjafton të na kontaktoni të paktën <strong>2 ditë më parë</strong> dhe ne kujdesemi për gjithçka.
    </p>


    <h3>Çfarë përfshijnë shërbimet shtesë:</h3>

    <ul class="extra-list">
        <li>Pastrim bazë i apartamentit</li>
        <li>Larje tapetesh</li>
        <li>Pastrim oborresh dhe ambiente të jashtme</li>
        <li>Inventar i plotë i banesës</li>
        <li>Raport urgjence</li>
        <li>Pritje teknikësh / usta</li>
        <li>Kontroll pas qiramarrësve & Airbnb</li>
    </ul>

    <p class="final-note">
        Ju thjesht na kontaktoni, ndërsa ne sigurohemi që prona juaj të jetë në
        <strong>gjendje perfekte</strong>, edhe kur ju jeni larg.
    </p>

</section>
<div class="section-divider"></div>
<div class="pricing-header">
    <div class="mini-title">
        <span class="mini-line"></span>
        <span class="mini-text">Pricing Table</span>
    </div>

    <h2 class="main-title">Our Pricing Model</h2>
</div>


<div class="packages">

    <!-- BASIC -->
    <div class="package-card basic">
        <h3>BASIC</h3>
        <p class="price">15 € <span>/ muaj</span></p>
        <p class="subtitle">Siguri Bazë</p>

        <ul>
            <li>1 inspektim në muaj</li>
            <li>Kontroll i plotë ambienti</li>
            <li>Raport PDF</li>
            <li>15–20 foto</li>
            <li>Njoftim WhatsApp</li>
        </ul>

        <p class="quote">“Minimum kosto, maksimum qetësi”</p>
        <button class="btn-outline">Bli paketën</button>
    </div>

    <!-- STANDARD -->
    <div class="package-card popular">
        <h3>STANDARD</h3>
        <p class="price">30 € <span>/ muaj</span></p>
        <p class="subtitle">Kontroll i Rregullt</p>

        <ul>
            <li>2 inspektime në muaj</li>
            <li>Kontroll pajisjesh</li>
            <li>Raport PDF + video</li>
            <li>Inventar bazë</li>
            <li>WhatsApp direkt</li>
        </ul>

        <p class="quote">“Shtëpia jote sikur të ishe aty”</p>
        <button class="btn-main">Bli paketën</button>
    </div>

    <!-- PREMIUM -->
    <div class="package-card premium">
        <h3>PREMIUM</h3>
        <p class="price">60 € <span>/ muaj</span></p>
        <p class="subtitle">Menaxhim i Plotë</p>

        <ul>
            <li>4 inspektime në muaj</li>
            <li>Raport + video HD</li>
            <li>Kontroll pas qiramarrësve</li>
            <li>Koordinim riparimesh</li>
            <li>Prioritet emergjence</li>
        </ul>

        <p class="quote">“Zgjidhje pa stres”</p>
        <button class="btn-outline">Bli paketën</button>
    </div>

</div>
<div class="section-divider"></div>


@endsection
@push('styles')
<style>
    /* HERO */
.about-hero {
    background: #0c706a;
    padding: 30px 20px;
    text-align: center;
}

.about-hero h1 {
    font-size: 42px;
    font-weight: 700;
    margin-bottom: 10px;
    color: #ffffffff;
}

.about-hero p {
    font-size: 15px;
    color: #e3e3e3ff;
}

.about-hero span {
    color: #ffd642;
    font-weight: 600;
}

 /* =========================
   HERO SECTION
========================= */
.service-hero {
    position: relative;
    text-align: center;
}

.service-hero img {
    width: 100%;
    height: auto;
    display: block;
}

.service-overlay {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    background: rgba(0, 0, 0, 0.45);
    color: white;
    padding: 25px 40px;
    border-radius: 10px;
}

.service-overlay h1 {
    font-size: 32px;
}

/* =========================
   PACKAGES LAYOUT
========================= */
.packages {
    display: flex;
    justify-content: center;
    gap: 30px;
    flex-wrap: wrap;
    margin: 60px 0;
}

/* =========================
   PACKAGE CARD (DEFAULT)
========================= */
.package-card {
    background: #ffffff;
    width: 300px;
    padding: 35px 25px;
    border-radius: 18px;
    text-align: center;
    box-shadow: 0 10px 25px rgba(0,0,0,0.08);
    position: relative;
    transition: all 0.35s ease;
    color: #222;
}

/* TITLE */
.package-card h3 {
    font-size: 22px;
    letter-spacing: 1px;
}

/* PRICE */
.price {
    font-size: 42px;
    font-weight: 700;
    margin: 10px 0;
}

.price span {
    font-size: 16px;
    font-weight: normal;
}

/* SUBTITLE */
.subtitle {
    color: #777;
    margin-bottom: 20px;
    transition: color 0.3s;
}

/* LIST */
.package-card ul {
    list-style: none;
    padding: 0;
    margin: 25px 0;
}

.package-card ul li {
    margin: 10px 0;
    position: relative;
    padding-left: 22px;
}

.package-card ul li::before {
    content: "✔";
    color: #16a085;
    position: absolute;
    left: 0;
    transition: color 0.3s;
}

/* QUOTE */
.quote {
    font-style: italic;
    color: #555;
    margin: 20px 0;
    transition: color 0.3s;
}

/* BUTTON */
.package-card button {
    background: transparent;
    border: 2px solid #16a085;
    color: #16a085;
    padding: 12px 30px;
    border-radius: 30px;
    font-weight: bold;
    cursor: pointer;
    transition: all 0.3s ease;
}

/* =========================
   HOVER EFFECT (ONLY)
========================= */
.package-card:hover {
    background: #0b6b63;
    transform: translateY(-10px);
    color: #ffffff;
}

.package-card:hover .subtitle,
.package-card:hover .quote {
    color: #e0f2f1;
}

.package-card:hover ul li::before {
    color: #f4d03f;
}

.package-card:hover button {
    background: #f4d03f;
    color: #000;
    border-color: #f4d03f;
}
.about-services {
    max-width: 1100px;
    margin: 80px auto;
    padding: 0 20px;
    font-family: Arial, sans-serif;
}

.about-services h2 {
    font-size: 32px;
    margin-bottom: 25px;
}

.about-text {
    display: flex;
    gap: 15px;
    align-items: flex-start;
    margin-bottom: 20px;
}

.icon-circle {
    width: 45px;
    height: 45px;
    background: #f4d03f;
    color: #000;
    font-weight: bold;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
}

.about-text p {
    color: #555;
    line-height: 1.6;
}

.description {
    color: #666;
    line-height: 1.7;
    margin-bottom: 25px;
}

.about-services h3 {
    font-size: 22px;
    margin-bottom: 20px;
}

/* LIST */
.service-list {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 12px 25px;
    list-style: none;
    padding: 0;
    margin-bottom: 40px;
}

.service-list li {
    position: relative;
    padding-left: 28px;
    color: #444;
}

.service-list li::before {
    content: "✔";
    position: absolute;
    left: 0;
    color: #f4d03f;
    font-weight: bold;
}

/* IMAGES */
.service-images {
    display: flex;
    gap: 25px;
    flex-wrap: wrap;
}

.service-images img {
    width: 100%;
    max-width: 520px;
    border-radius: 18px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
}
.extra-services {
    max-width: 1100px;
    margin: 80px auto;
    padding: 0 20px;
    font-family: Arial, sans-serif;
}

.extra-services h2 {
    font-size: 32px;
    margin-bottom: 20px;
}

.extra-services h2 span {
    font-size: 16px;
    color: #777;
    font-weight: normal;
}

.intro {
    color: #666;
    line-height: 1.7;
    margin-bottom: 18px;
}

/* LIST */
.extra-services h3 {
    font-size: 22px;
    margin: 35px 0 20px;
}

.extra-list {
    list-style: none;
    padding: 0;
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 12px 30px;
}

.extra-list li {
    position: relative;
    padding-left: 28px;
    color: #444;
}

.extra-list li::before {
    content: "";
    width: 12px;
    height: 12px;
    background: #0b6b63;
    border-radius: 50%;
    position: absolute;
    left: 0;
    top: 6px;
}

/* FINAL NOTE */
.final-note {
    margin-top: 30px;
    color: #555;
    font-size: 16px;
}
.section-divider {
    width: 100%;
    max-width: 1100px;
    height: 1px;
    background: #e6e6e6;
    margin: 60px auto;
}
.pricing-header {
    text-align: center;
    margin: 70px 0 30px;
}

.mini-title {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    color: #555;
    font-size: 14px;
    letter-spacing: 0.3px;
    margin-bottom: 10px;
}

.mini-line {
    width: 18px;
    height: 2px;
    background: #0b6b63; /* jeshile si te dizajni */
    border-radius: 2px;
}

.main-title {
    font-size: 42px;
    font-weight: 700;
    margin: 0;
    color: #0b6b63;
}
/* =========================
   RESPONSIVE - SERVICES PAGE
========================= */
@media (max-width: 768px) {

  /* HERO */
  .about-hero {
    padding: 35px 16px;
  }

  .about-hero h1 {
    font-size: 30px;
  }

  .about-hero p {
    font-size: 14px;
  }

  /* SECTIONS SPACING */
  .about-services,
  .extra-services {
    margin: 45px auto;
    padding: 0 16px;
  }

  .about-services h2,
  .extra-services h2 {
    font-size: 26px;
    line-height: 1.2;
  }

  .about-services h3,
  .extra-services h3 {
    font-size: 18px;
  }

  /* ICON CIRCLE (kur e ke jashtë about-text) */
  .about-services > .icon-circle,
  .extra-services > .icon-circle {
    margin: 0 0 14px 0;   /* e vendos bukur sipër titullit */
  }

  /* LISTS -> 1 COLUMN */
  .service-list,
  .extra-list {
    grid-template-columns: 1fr;
    gap: 10px;
  }

  /* IMAGES -> 1 PER ROW + SMALLER */
  .service-images {
    justify-content: center;
    gap: 14px;
  }

  .service-images img {
    max-width: 420px;  /* zvogëloje nëse do edhe më shumë */
  }

  /* PRICING HEADER */
  .pricing-header {
    margin: 45px 0 20px;
    padding: 0 16px;
  }

  .main-title {
    font-size: 30px;
    line-height: 1.2;
  }

  /* PACKAGES */
  .packages {
    margin: 35px 0;
    gap: 16px;
    padding: 0 16px;
  }

  .package-card {
    width: 100%;
    max-width: 380px; /* kartat mos bëhen shumë të gjera */
    padding: 28px 20px;
  }

  .price {
    font-size: 36px;
  }

  /* DIVIDER */
  .section-divider {
    margin: 40px auto;
  }
}

/* =========================
   RESPONSIVE - VERY SMALL PHONES
========================= */
@media (max-width: 480px) {

  .about-hero h1 {
    font-size: 26px;
  }

  .about-services h2,
  .extra-services h2 {
    font-size: 23px;
  }

  .main-title {
    font-size: 26px;
  }

  .service-images img {
    max-width: 100%;
  }

  .package-card button {
    width: 100%;
  }
}


</style>
@endpush