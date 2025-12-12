@extends('layouts.app')

@section('title', 'Home')

@section('content')

<!-- HomeLabel Section -->
<section class="homelabel-section">
    <div class="homelabel-content">
        <p class="homelabel-subtitle">HomeCheck Albania</p>
        <h2 class="homelabel-title">
            Kontroll profesional i banesës tuaj, pa pasur nevojë të shkoni personalisht në Shqipëri
        </h2>
        <p class="homelabel-description">
            Për pronarët jashtë shtetit që duan qetësi, siguri dhe një banesë nën kontroll të rregullt.
        </p>
        <a href="{{ url('shopping') }}" class="homelabel-button">Shiko paketat</a>
    </div>
    <div class="homelabel-image">
        <img src="{{ asset('images/home2.jpg') }}" alt="home 2" />
    </div>
</section>

<!-- Home Cards Section -->
<div class="home-container">
    <div class="home-card">
        <span class="badge">NEW</span>
        <img src="{{ asset('images/reporting.jpg') }}" alt="reporting" class="home-image">
        <div class="home-info">
            <div class="rating">
                <div class="stars">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                </div>
                <span class="reviews">57 Reviews</span>
            </div>
            <p class="category">HomeCheck Albania</p>
            <h2 class="home-title">Raportim i detajuar</h2>
        </div>
    </div>

    <div class="home-card">
        <img src="{{ asset('images/cleaning.jpg') }}" alt="cleaning" class="home-image">
        <div class="home-info">
            <div class="rating">
                <div class="stars">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                </div>
                <span class="reviews">40 Reviews</span>
            </div>
            <p class="category">HomeCheck Albania</p>
            <h2 class="home-title">Shërbime mirëmbajtjeje</h2>
        </div>
    </div>

    <div class="home-card">
        <span class="badge">NEW</span>
        <img src="{{ asset('images/airbnb.jpg') }}" alt="airbnb" class="home-image">
        <div class="home-info">
            <div class="rating">
                <div class="stars">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                </div>
                <span class="reviews">336 Reviews</span>
            </div>
            <p class="category">HomeCheck Albania</p>
            <h2 class="home-title">Mbështetje për hostët (Airbnb & Qira)</h2>
        </div>
    </div>
</div>
<!-- HomeLabel Section -->
<section class="homelabel-section">
    <div class="homelabel-image1">
        <img src="{{ asset('images/home3.jpg') }}" alt="home 3" />
    </div>
    <div class="homelabel-content">
        <p class="homelabel-subtitle">HomeCheck Albania</p>
        <h2 class="homelabel-title">
         Si lindi ideja e HomeCheck Albania?
        </h2>
        <p class="homelabel-description">
        Shumë shqiptarë që jetojnë jashtë vendit kanë banesa në Shqipëri, por nuk kanë mundësi t’i kontrollojnë rregullisht. Zakonisht duhet të gjejnë një person të besueshëm ose të paguajnë tarifa të larta tek agjenci të ndryshme, gjë që shpesh krijon pasiguri dhe mungesë transparence. HomeCheck Albania e zgjidh këtë problem duke ofruar inspektime profesionale, vizita periodike dhe raporte të detajuara me foto dhe video, në mënyrë që pronarët të jenë gjithmonë të sigurt dhe të informuar për gjendjen e pronës së tyre kudo që ndodhen.        </p>
    </div>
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
</style>
@endpush
