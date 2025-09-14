<!DOCTYPE html>
<html lang="zxx">
<head>
    <meta charset="UTF-8">
    <meta name="description" content="HVAC Template">
    <meta name="keywords" content="HVAC, unica, creative, html">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Mekina.net | Template</title>

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Lato:wght@300;400;700;900&display=swap" rel="stylesheet">

    <!-- CSS Styles -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/4.6.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/elegant-icons.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ asset('css/nice-select.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ asset('css/magnific-popup.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ asset('css/jquery-ui.min.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ asset('css/owl.carousel.min.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ asset('css/slicknav.min.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ asset('css/custom.css') }}" type="text/css">
    <style>
        .bg-theme {
            background-color: #dc143c !important;
            color: #ffffff !important;
        }
        .btn-theme {
            background-color: #dc143c !important;
            border-color: #dc143c !important;
            color: #ffffff !important;
            font-size: 1rem !important;
        }
        .text-theme {
            color: #dc143c !important;
        }
        .btn-theme:hover {
            background-color: #a0112a !important;
            border-color: #a0112a !important;
            color: #ffffff !important;
        }
        .card-header {
            border-bottom: 1px solid #dc143c !important;
        }
        .card {
            border: 1px solid #dc143c !important;
        }
        .close {
            color: #ffffff !important;
            opacity: 1;
        }
    </style>
</head>
<body>
    <!-- Page Preloder -->
    <div id="preloder">
        <div class="loader"></div>
    </div>

    <!-- Offcanvas Menu Begin -->
    <div class="offcanvas-menu-overlay"></div>
    <div class="offcanvas-menu-wrapper">
        <div class="offcanvas__widget">
            <a href="#" class="search-switch"><i class="fa fa-search"></i></a>
            @auth
                <a href="{{ route('dashboard') }}"><i class="fa fa-user"></i></a>
            @else
                <a href="#" class="login-modal-trigger" data-toggle="modal" data-target="#loginModal"><i class="fa fa-user"></i></a>
            @endauth
            @auth
                <a href="{{ route('dashboard') }}" class="primary-btn">Dashboard</a>
            @else
                <a href="#" class="primary-btn login-modal-trigger" data-toggle="modal" data-target="#loginModal">Post Car</a>
            @endauth
        </div>
        <div class="offcanvas__logo">
            <a href="{{ url('/') }}"><img src="{{ asset('img/logo.png') }}" alt="Mekina.net"></a>
        </div>
        <div id="mobile-menu-wrap"></div>
        <ul class="offcanvas__widget__add">
            <li><i class="fa fa-clock-o"></i> Week day: 08:00 am to 18:00 pm</li>
            <li><i class="fa fa-envelope-o"></i> Info.mekina@gmail.com</li>
        </ul>
        <div class="offcanvas__phone__num">
            <i class="fa fa-phone"></i>
            <span>(+12) 345 678 910</span>
        </div>
        <div class="offcanvas__social">
            <a href="#"><i class="fa fa-facebook"></i></a>
            <a href="#"><i class="fa fa-twitter"></i></a>
            <a href="#"><i class="fa fa-google"></i></a>
            <a href="#"><i class="fa fa-instagram"></i></a>
        </div>
    </div>
    <!-- Offcanvas Menu End -->

    <!-- Header Section Begin -->
    <header class="header">
        <div class="header__top">
            <div class="container">
                <div class="row">
                    <div class="col-lg-7">
                        <ul class="header__top__widget">
                            <li><i class="fa fa-clock-o"></i> Week day: 08:00 am to 18:00 pm</li>
                            <li><i class="fa fa-envelope-o"></i> Info.mekina@gmail.com</li>
                        </ul>
                    </div>
                    <div class="col-lg-5">
                        <div class="header__top__right">
                            <div class="header__top__phone">
                                <i class="fa fa-phone"></i>
                                <span>(+12) 345 678 910</span>
                            </div>
                            <div class="header__top__social">
                                <a href="#"><i class="fa fa-facebook"></i></a>
                                <a href="#"><i class="fa fa-twitter"></i></a>
                                <a href="#"><i class="fa fa-google"></i></a>
                                <a href="#"><i class="fa fa-instagram"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="container">
            <div class="row">
                <div class="col-lg-2">
                    <div class="header__logo">
                        <a href="{{ url('/') }}"><img src="{{ asset('img/logo.png') }}" alt="Mekina.net"></a>
                    </div>
                </div>
                <div class="col-lg-10">
                    <div class="header__nav">
                        <nav class="header__menu">
                            <ul>
                                <li class="active"><a href="{{ url('/') }}">Home</a></li>
                                <li class="dropdown position-static">
                                    <a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="font-weight:bold;">
                                        Popular <i class="fas fa-chevron-down ml-1"></i>
                                    </a>
                                    <div class="dropdown-menu cars-dropdown w-100 mt-0 border-0 shadow p-4">
                                        <div class="row">
                                            <div class="col-md-8">
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <h6 class="dropdown-header">Categories</h6>
                                                        <ul class="list-unstyled">
                                                            <li><a href="#" class="dropdown-item">
                                                                <i class="fas fa-car mr-2"></i>Not used in Ethiopia
                                                            </a></li>
                                                            <li><a href="#" class="dropdown-item">
                                                                <i class="fas fa-check-circle mr-2"></i>Used in Ethiopia
                                                            </a></li>
                                                            <li><a href="#" class="dropdown-item">
                                                                <i class="fas fa-star mr-2"></i>Brand new
                                                            </a></li>
                                                            <li><a href="#" class="dropdown-item">
                                                                <i class="fas fa-key mr-2"></i>Cars for rent
                                                            </a></li>
                                                        </ul>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <h6 class="dropdown-header">Popular Brands</h6>
                                                        <ul class="list-unstyled">
                                                            <li><a href="#" class="dropdown-item">
                                                                <i class="fas fa-car mr-2"></i>Jetour X70
                                                            </a></li>
                                                            <li><a href="#" class="dropdown-item">
                                                                <i class="fas fa-car mr-2"></i>Suzuki Dzire
                                                            </a></li>
                                                            <li><a href="#" class="dropdown-item">
                                                                <i class="fas fa-car mr-2"></i>Suzuki Swift
                                                            </a></li>
                                                            <li><a href="#" class="dropdown-item">
                                                                <i class="fas fa-car mr-2"></i>Toyota Corolla
                                                            </a></li>
                                                        </ul>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-4 text-center border-left">
                                                <div class="dropdown-promo">
                                                    <img src="{{ asset('img/car-promotion.png') }}" alt="Cars Promotion" class="img-fluid mb-3">
                                                    <h6>Looking to sell your car?</h6>
                                                    <p class="text-muted small">Get the best price for your vehicle</p>
                                                    @auth
                                                        <a href="{{ route('dashboard') }}" class="btn btn-danger btn-sm">
                                                            <i class="fas fa-plus mr-2"></i>Post Your Car
                                                        </a>
                                                    @else
                                                        <a href="#" class="btn btn-danger btn-sm login-modal-trigger" data-toggle="modal" data-target="#loginModal">
                                                            <i class="fas fa-plus mr-2"></i>Post Your Car
                                                        </a>
                                                    @endauth
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </li>
                                <li class="dropdown position-static">
                                    <a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="font-weight:bold;">
                                        Cars <i class="fas fa-chevron-down ml-1"></i>
                                    </a>
                                    <div class="dropdown-menu cars-dropdown w-100 mt-0 border-0 shadow p-4">
                                        <div class="row">
                                            <div class="col-md-8">
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <h6 class="dropdown-header">Browse by Category</h6>
                                                        <ul class="list-unstyled">
                                                            <li><a href="{{ url('/cars/all') }}" class="dropdown-item">
                                                                <i class="fas fa-car mr-2"></i>All cars
                                                            </a></li>
                                                            <li><a href="{{ url('/cars/private-sellers') }}" class="dropdown-item">
                                                                <i class="fas fa-user mr-2"></i>Private sellers cars
                                                            </a></li>
                                                            <li><a href="{{ url('/cars/dealership') }}" class="dropdown-item">
                                                                <i class="fas fa-store mr-2"></i>Dealership cars
                                                            </a></li>
                                                            <li><a href="{{ url('/cars/broker') }}" class="dropdown-item">
                                                                <i class="fas fa-handshake mr-2"></i>Broker cars
                                                            </a></li>
                                                            <li><a href="{{ url('/cars/search') }}" class="dropdown-item">
                                                                <i class="fas fa-search mr-2"></i>Search cars
                                                            </a></li>
                                                        </ul>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <h6 class="dropdown-header">Popular Car Types</h6>
                                                        <ul class="list-unstyled">
                                                            <li><a href="{{ url('/cars/sedan') }}" class="dropdown-item">
                                                                <i class="fas fa-car mr-2"></i>Sedan Cars
                                                            </a></li>
                                                            <li><a href="{{ url('/cars/suv') }}" class="dropdown-item">
                                                                <i class="fas fa-car-side mr-2"></i>SUV Cars
                                                            </a></li>
                                                            <li><a href="{{ url('/cars/hatchback') }}" class="dropdown-item">
                                                                <i class="fas fa-car mr-2"></i>Hatchback Cars
                                                            </a></li>
                                                            <li><a href="{{ url('/cars/luxury') }}" class="dropdown-item">
                                                                <i class="fas fa-gem mr-2"></i>Luxury Cars
                                                            </a></li>
                                                            <li><a href="{{ url('/cars/electric') }}" class="dropdown-item">
                                                                <i class="fas fa-bolt mr-2"></i>Electric Cars
                                                            </a></li>
                                                        </ul>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-4 text-center border-left">
                                                <div class="dropdown-promo">
                                                    <img src="{{ asset('img/car-promotion.png') }}" alt="Cars Promotion" class="img-fluid mb-3">
                                                    <h6>Explore more cars!</h6>
                                                    <p class="text-muted small">Find your perfect vehicle today</p>
                                                    <a href="#" class="btn btn-danger btn-sm login-modal-trigger" data-toggle="modal" data-target="#loginModal">
                                                        <i class="fas fa-plus mr-2"></i>Browse Cars
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </li>
                                <li class="dropdown position-static">
                                    <a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="font-weight:bold;">
                                        Sellers <i class="fas fa-chevron-down ml-1"></i>
                                    </a>
                                    <div class="dropdown-menu cars-dropdown w-100 mt-0 border-0 shadow p-4">
                                        <div class="row">
                                            <div class="col-md-8">
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <h6 class="dropdown-header">Seller Types</h6>
                                                        <ul class="list-unstyled">
                                                            <li><a href="{{ url('/sellers/dealerships') }}" class="dropdown-item">
                                                                <i class="fas fa-store mr-2"></i>Dealerships
                                                            </a></li>
                                                            <li><a href="{{ url('/sellers/brokers') }}" class="dropdown-item">
                                                                <i class="fas fa-handshake mr-2"></i>Brokers
                                                            </a></li>
                                                            <li><a href="{{ url('/sellers/importers-exporters') }}" class="dropdown-item">
                                                                <i class="fas fa-shipping-fast mr-2"></i>Importers / Exporters
                                                            </a></li>
                                                            <li><a href="{{ url('/sellers/private') }}" class="dropdown-item">
                                                                <i class="fas fa-user mr-2"></i>Private Sellers
                                                            </a></li>
                                                        </ul>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <h6 class="dropdown-header">Browse Sellers</h6>
                                                        <ul class="list-unstyled">
                                                            <li><a href="{{ url('/sellers/all') }}" class="dropdown-item">
                                                                <i class="fas fa-users mr-2"></i>All Sellers
                                                            </a></li>
                                                            <li><a href="{{ url('/sellers/verified') }}" class="dropdown-item">
                                                                <i class="fas fa-certificate mr-2"></i>Verified Sellers
                                                            </a></li>
                                                            <li><a href="{{ url('/sellers/top-rated') }}" class="dropdown-item">
                                                                <i class="fas fa-star mr-2"></i>Top Rated Sellers
                                                            </a></li>
                                                            <li><a href="{{ url('/sellers/near-me') }}" class="dropdown-item">
                                                                <i class="fas fa-map-marker-alt mr-2"></i>Sellers Near Me
                                                            </a></li>
                                                        </ul>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-4 text-center border-left">
                                                <div class="dropdown-promo">
                                                    <img src="{{ asset('img/car-promotion.png') }}" alt="Sellers Promotion" class="img-fluid mb-3">
                                                    <h6>Connect with sellers!</h6>
                                                    <p class="text-muted small">Find trusted sellers near you</p>
                                                    <a href="#" class="btn btn-danger btn-sm login-modal-trigger" data-toggle="modal" data-target="#loginModal">
                                                        <i class="fas fa-plus mr-2"></i>Contact Sellers
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </li>
                                <li class="dropdown position-static">
                                    <a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="font-weight:bold;">
                                        Sell <i class="fas fa-chevron-down ml-1"></i>
                                    </a>
                                    <div class="dropdown-menu sell-dropdown mt-0 border-0 shadow p-4" style="min-width: 300px;">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <ul class="list-unstyled">
                                                    <li>
                                                        @auth
                                                            <a href="{{ route('dashboard') }}" class="dropdown-item">
                                                                <i class="fas fa-plus mr-2"></i>Publish your car
                                                            </a>
                                                        @else
                                                            <a href="#" class="dropdown-item login-modal-trigger" data-toggle="modal" data-target="#loginModal">
                                                                <i class="fas fa-plus mr-2"></i>Publish your car
                                                            </a>
                                                        @endauth
                                                    </li>
                                                    <li><a href="{{ url('/how-to-sell') }}" class="dropdown-item">
                                                        <i class="fas fa-question-circle mr-2"></i>How to sell your car ?
                                                    </a></li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </li>
                            </ul>
                        </nav>
                        <div class="header__nav__widget">
                            <div class="header__nav__widget__btn">
                                <div class="dropdown position-static">
                                    <a href="#" class="search-switch dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        <i class="fa fa-search"></i>
                                    </a>
                                    <div class="dropdown-menu cars-dropdown w-100 mt-0 border-0 shadow p-4">
                                        <div class="row">
                                            <div class="col-md-8">
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <h6 class="dropdown-header">Search By</h6>
                                                        <ul class="list-unstyled">
                                                            <li><a href="{{ url('/search/cars') }}" class="dropdown-item">
                                                                <i class="fas fa-car mr-2"></i>Cars
                                                            </a></li>
                                                            <li><a href="{{ url('/search/sellers') }}" class="dropdown-item">
                                                                <i class="fas fa-users mr-2"></i>Sellers
                                                            </a></li>
                                                            <li><a href="{{ url('/search/brands') }}" class="dropdown-item">
                                                                <i class="fas fa-tag mr-2"></i>Brands
                                                            </a></li>
                                                            <li><a href="{{ url('/search/models') }}" class="dropdown-item">
                                                                <i class="fas fa-car-side mr-2"></i>Models
                                                            </a></li>
                                                        </ul>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <h6 class="dropdown-header">Search Options</h6>
                                                        <form class="search-form" action="{{ url('/search') }}" method="GET">
                                                            <div class="input-group mb-3">
                                                                <input type="text" name="q" class="form-control" placeholder="Search cars, brands, models..." aria-label="Search">
                                                                <div class="input-group-append">
                                                                    <button class="btn btn-outline-secondary" type="submit">
                                                                        <i class="fas fa-search"></i>
                                                                    </button>
                                                                </div>
                                                            </div>
                                                        </form>
                                                        <ul class="list-unstyled">
                                                            <li><a href="{{ url('/search/advanced') }}" class="dropdown-item">
                                                                <i class="fas fa-filter mr-2"></i>Advanced Search
                                                            </a></li>
                                                            <li><a href="{{ url('/search/near-me') }}" class="dropdown-item">
                                                                <i class="fas fa-map-marker-alt mr-2"></i>Near Me
                                                            </a></li>
                                                        </ul>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-4 text-center border-left">
                                                <div class="dropdown-promo">
                                                    <img src="{{ asset('img/car-promotion.png') }}" alt="Search Promotion" class="img-fluid mb-3">
                                                    <h6>Find what you need!</h6>
                                                    <p class="text-muted small">Search cars, sellers, and more</p>
                                                    <a href="#" class="btn btn-danger btn-sm" onclick="document.getElementById('searchContainer').style.display='block';">
                                                        <i class="fas fa-search mr-2"></i>Start Full Search
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @auth
                                <a href="{{ route('dashboard') }}" class="primary-btn">Dashboard</a>
                                <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                                    @csrf
                                    <button type="submit" class="primary-btn" style="background: none; border: none; color: inherit;">Logout</button>
                                </form>
                            @else
                                <a href="#" class="primary-btn login-modal-trigger" data-toggle="modal" data-target="#loginModal">Post Car</a>
                            @endauth
                        </div>
                    </div>
                </div>
            </div>
            <div class="canvas__open">
                <span class="fa fa-bars"></span>
            </div>
        </div>
    </header>
    <!-- Header Section End -->

    <!-- Search Container Begin -->
    <div class="search-container" id="searchContainer" style="display: none;">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8 col-md-10">
                    <div class="search-box-wrapper">
                        <form class="search-form" action="{{ url('/search') }}" method="GET">
                            <div class="search-input-group">
                                <input type="text" name="q" id="searchInput" class="search-input" placeholder="Search cars, brands, models..." autocomplete="off">
                                <button type="submit" class="search-btn">
                                    <i class="fas fa-search"></i>
                                </button>
                                <button type="button" class="search-close" id="searchClose">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Search Container End -->

    <!-- Hero Section Begin -->
    <section class="hero spad set-bg" data-setbg="{{ asset('img/hero-bg.jpg') }}">
        <div class="container">
            <div class="row">
                <div class="col-lg-7">
                    <div class="hero__text">
                        <div class="hero__text__title">
                            <span>FIND YOUR DREAM CAR</span>
                            <h2>Porsche Cayenne S</h2>
                        </div>
                        <div class="hero__text__price">
                            <div class="car-model">Model 2019</div>
                            <h2>$399<span>/Month</span></h2>
                        </div>
                        <a href="#" class="primary-btn"><img src="{{ asset('img/wheel.png') }}" alt=""> Test Drive</a>
                        <a href="#" class="primary-btn more-btn">Learn More</a>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="hero__tab">
                        <ul class="nav nav-tabs" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link active" data-toggle="tab" href="#tabs-1" role="tab">Car Rental</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" data-toggle="tab" href="#tabs-2" role="tab">Buy Car</a>
                            </li>
                        </ul>
                        <div class="tab-content">
                            <div class="tab-pane active" id="tabs-1" role="tabpanel">
                                <div class="hero__tab__form">
                                    <h2>Find Your Dream Car</h2>
                                    <form>
                                        @csrf
                                        <div class="select-list">
                                            <div class="select-list-item">
                                                <p>Select Year</p>
                                                <select name="year">
                                                    <option data-display=" ">Select Year</option>
                                                    <option value="2025">2025</option>
                                                    <option value="2024">2024</option>
                                                    <option value="2023">2023</option>
                                                    <option value="2022">2022</option>
                                                    <option value="2021">2021</option>
                                                    <option value="2020">2020</option>
                                                    <option value="2019">2019</option>
                                                    <option value="2018">2018</option>
                                                    <option value="2017">2017</option>
                                                    <option value="2016">2016</option>
                                                    <option value="2015">2015</option>
                                                </select>
                                            </div>
                                            <div class="select-list-item">
                                                <p>Select Brand</p>
                                                <select name="brand">
                                                    <option data-display=" ">Select Brand</option>
                                                    <option value="acura">Acura</option>
                                                    <option value="audi">Audi</option>
                                                    <option value="bentley">Bentley</option>
                                                    <option value="bmw">BMW</option>
                                                    <option value="bugatti">Bugatti</option>
                                                </select>
                                            </div>
                                            <div class="select-list-item">
                                                <p>Select Model</p>
                                                <select name="model">
                                                    <option data-display=" ">Select Model</option>
                                                    <option value="q3">Q3</option>
                                                    <option value="a4">A4</option>
                                                    <option value="aventador">AVENTADOR</option>
                                                </select>
                                            </div>
                                            <div class="select-list-item">
                                                <p>Select Mileage</p>
                                                <select name="mileage">
                                                    <option data-display=" ">Select Mileage</option>
                                                    <option value="27">27</option>
                                                    <option value="25">25</option>
                                                    <option value="15">15</option>
                                                    <option value="10">10</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="car-price">
                                            <p>Price Range:</p>
                                            <div class="price-range-wrap">
                                                <div class="price-range"></div>
                                                <div class="range-slider">
                                                    <div class="price-input">
                                                        <input type="text" id="amount" name="price_range">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <button type="submit" class="site-btn">Searching</button>
                                    </form>
                                </div>
                            </div>
                            <div class="tab-pane" id="tabs-2" role="tabpanel">
                                <div class="hero__tab__form">
                                    <h2>Buy Your Dream Car</h2>
                                    <form>
                                        @csrf
                                        <div class="select-list">
                                            <div class="select-list-item">
                                                <p>Select Year</p>
                                                <select name="year">
                                                    <option data-display=" ">Select Year</option>
                                                    <option value="2025">2025</option>
                                                    <option value="2024">2024</option>
                                                    <option value="2023">2023</option>
                                                    <option value="2022">2022</option>
                                                    <option value="2021">2021</option>
                                                    <option value="2020">2020</option>
                                                    <option value="2019">2019</option>
                                                    <option value="2018">2018</option>
                                                    <option value="2017">2017</option>
                                                    <option value="2016">2016</option>
                                                    <option value="2015">2015</option>
                                                </select>
                                            </div>
                                            <div class="select-list-item">
                                                <p>Select Brand</p>
                                                <select name="brand">
                                                    <option data-display=" ">Select Brand</option>
                                                    <option value="acura">Acura</option>
                                                    <option value="audi">Audi</option>
                                                    <option value="bentley">Bentley</option>
                                                    <option value="bmw">BMW</option>
                                                    <option value="bugatti">Bugatti</option>
                                                </select>
                                            </div>
                                            <div class="select-list-item">
                                                <p>Select Model</p>
                                                <select name="model">
                                                    <option data-display=" ">Select Model</option>
                                                    <option value="q3">Q3</option>
                                                    <option value="a4">A4</option>
                                                    <option value="aventador">AVENTADOR</option>
                                                </select>
                                            </div>
                                            <div class="select-list-item">
                                                <p>Select Mileage</p>
                                                <select name="mileage">
                                                    <option data-display=" ">Select Mileage</option>
                                                    <option value="27">27</option>
                                                    <option value="25">25</option>
                                                    <option value="15">15</option>
                                                    <option value="10">10</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="car-price">
                                            <p>Price Range:</p>
                                            <div class="price-range-wrap">
                                                <div class="price-range"></div>
                                                <div class="range-slider">
                                                    <div class="price-input">
                                                        <input type="text" id="amount" name="price_range">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <button type="submit" class="site-btn">Searching</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Hero Section End -->

    <!-- Login Modal -->
    <div class="modal fade" id="loginModal" tabindex="-1" aria-labelledby="loginModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-theme">
                    <h5 class="modal-title" id="loginModalLabel">Login to Mekina.net</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body p-4">
                    @if($errors->any())
                        <div class="alert alert-danger">
                            @foreach($errors->all() as $error)
                                <p class="mb-0">{{ $error }}</p>
                            @endforeach
                        </div>
                    @endif
                    @if(session('status'))
                        <div class="alert alert-success">
                            {{ session('status') }}
                        </div>
                    @endif
                    <form method="POST" action="{{ route('login') }}">
                        @csrf
                        <div class="mb-3">
                            <label for="email" class="form-label">Email Address</label>
                            <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" required style="border-color: #dc143c;">
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" class="form-control" id="password" name="password" required style="border-color: #dc143c;">
                        </div>
                        <div class="mb-3 form-check">
                            <input type="checkbox" class="form-check-input" id="remember" name="remember" {{ old('remember') ? 'checked' : '' }}>
                            <label class="form-check-label" for="remember">Remember Me</label>
                        </div>
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-theme w-100">Login</button>
                        </div>
                    </form>
                    <hr class="my-4" style="border-color: #dc143c;">
                    <div class="text-center">
                        <p class="mb-0">Don't have an account? 
                            <a href="#" class="register-modal-trigger text-theme" data-toggle="modal" data-target="#registerModal" data-dismiss="modal">Create Account</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Register Modal -->
    <div class="modal fade" id="registerModal" tabindex="-1" aria-labelledby="registerModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-theme">
                    <h5 class="modal-title" id="registerModalLabel">Create Account - Mekina.net</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body p-4">
                    @if($errors->any())
                        <div class="alert alert-danger">
                            @foreach($errors->all() as $error)
                                <p class="mb-0">{{ $error }}</p>
                            @endforeach
                        </div>
                    @endif
                    <form method="POST" action="{{ route('register') }}">
                        @csrf
                        <div class="mb-3">
                            <label for="name" class="form-label">Full Name</label>
                            <input type="text" class="form-control" id="name" name="name" value="{{ old('name') }}" required style="border-color: #dc143c;">
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Email Address</label>
                            <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" required style="border-color: #dc143c;">
                        </div>
                        <div class="mb-3">
                            <label for="phone" class="form-label">Phone</label>
                            <input type="tel" class="form-control" id="phone" name="phone" value="{{ old('phone') }}" required style="border-color: #dc143c;">
                        </div>
                        <div class="mb-3">
                            <label for="seller_type" class="form-label">Seller Type</label>
                            <select class="form-select" id="seller_type" name="seller_type" required style="border-color: #dc143c;">
                                <option value="" selected disabled>Select Seller Type</option>
                                <option value="private" @selected(old('seller_type') == 'private')>individual</option>
                                <option value="dealership" @selected(old('seller_type') == 'dealership')>Dealer</option>
                                <option value="broker" @selected(old('seller_type') == 'broker')>Broker</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" class="form-control" id="password" name="password" required style="border-color: #dc143c;">
                        </div>
                        <div class="mb-3">
                            <label for="password_confirmation" class="form-label">Confirm Password</label>
                            <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required style="border-color: #dc143c;">
                        </div>
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-theme btn-lg">Create Account</button>
                        </div>
                    </form>
                    <hr class="my-4" style="border-color: #dc143c;">
                    <div class="text-center">
                        <p class="mb-0">Already have an account? 
                            <a href="#" class="login-modal-trigger text-theme" data-toggle="modal" data-target="#loginModal" data-dismiss="modal">Login Here</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
   <!-- Hero Section End -->
@if (Route::currentRouteName() === 'home')
    @isset($carTypes)
        <section class="car-types spad" style="background: #f9f9f9; padding: 50px 0; border: 1px solid #ddd;">  <!-- Temporary style for visibility -->
            <div class="container">
                <div class="row">
                    <div class="col-12 text-center mb-4">
                        <h2>Car Types</h2>  <!-- Add a title -->
                    </div>
                    @if ($carTypes->isEmpty())
                        <div class="col-12"><p>No car types available.</p></div>
                    @else
                        @foreach($carTypes as $type)
                            <div class="col-lg-2 col-md-4 col-sm-6">
                                <div class="car-type-item text-center p-3 border rounded">
                                    <a href="{{ url('/cars/' . $type->key) }}">
                                        <img src="{{ asset($type->image) }}" alt="{{ $type->type }}" class="img-fluid mb-2" style="height: 100px; object-fit: cover;">
                                        <h6>{{ $type->type }}</h6>
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    @endif
                </div>
            </div>
        </section>
    @else
        <p>Debug: $carTypes is not defined.</p>  <!-- Debug message -->
    @endisset
@endif




    <!-- Services Section Begin -->
    <section class="services spad">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="section-title">
                        <span>Our Services</span>
                        <h2>What We Offers</h2>
                        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor</p>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-3 col-md-6 col-sm-6">
                    <div class="services__item">
                        <img src="{{ asset('img/services/services-1.png') }}" alt="">
                        <h5>Rental A Cars</h5>
                        <p>Consectetur adipiscing elit incididunt ut labore et dolore magna aliqua. Risus commodo
                            viverra maecenas.</p>
                        <a href="#"><i class="fa fa-long-arrow-right"></i></a>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-6">
                    <div class="services__item">
                        <img src="{{ asset('img/services/services-2.png') }}" alt="">
                        <h5>Buying A Cars</h5>
                        <p>Consectetur adipiscing elit incididunt ut labore et dolore magna aliqua. Risus commodo
                            viverra maecenas.</p>
                        <a href="#"><i class="fa fa-long-arrow-right"></i></a>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-6">
                    <div class="services__item">
                        <img src="{{ asset('img/services/services-3.png') }}" alt="">
                        <h5>Car Maintenance</h5>
                        <p>Consectetur adipiscing elit incididunt ut labore et dolore magna aliqua. Risus commodo
                            viverra maecenas.</p>
                        <a href="#"><i class="fa fa-long-arrow-right"></i></a>
                    </div>
                </div>
                <div class="col-md-3 col-md-6 col-sm-6">
                    <div class="services__item">
                        <img src="{{ asset('img/services/services-4.png') }}" alt="">
                        <h5>Support 24/7</h5>
                        <p>Consectetur adipiscing elit incididunt ut labore et dolore magna aliqua. Risus commodo
                            viverra maecenas.</p>
                        <a href="#"><i class="fa fa-long-arrow-right"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Services Section End -->

    <!-- Feature Section Begin -->
    <section class="feature spad">
        <div class="container">
            <div class="row">
                <div class="col-lg-4">
                    <div class="feature__text">
                        <div class="section-title">
                            <span>Our Feature</span>
                            <h2>We Are a Trusted Name In Auto</h2>
                        </div>
                        <div class="feature__text__desc">
                            <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt
                                ut labore et</p>
                            <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt
                                ut labore et dolore magna aliqua. Quis ipsum suspendisse ultrices gravida. Risus commodo
                                viverra maecenas accumsan lacus vel facilisis.</p>
                        </div>
                        <div class="feature__text__btn">
                            <a href="#" class="primary-btn">About Us</a>
                            <a href="#" class="primary-btn partner-btn">Our Partners</a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 offset-lg-4">
                    <div class="row">
                        <div class="col-lg-6 col-md-6">
                            <div class="cta__item set-bg" data-setbg="{{ asset('img/cta/cta-1.jpg') }}">
                                <h4>Do You Want To Buy A Car</h4>
                                <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod</p>
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-6">
                            <div class="cta__item set-bg" data-setbg="{{ asset('img/cta/cta-2.jpg') }}">
                                <h4>Do You Want To Rent A Car</h4>
                                <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row feature__items">
                <div class="col-lg-6 col-md-4 col-6">
                    <div class="feature__item">
                        <div class="feature__item__icon">
                            <img src="{{ asset('img/feature/feature-1.png') }}" alt="">
                        </div>
                        <h6>Engine</h6>
                    </div>
                </div>
                <div class="col-lg-6 col-md-4 col-6">
                    <div class="feature__item">
                        <div class="feature__item__icon">
                            <img src="{{ asset('img/feature/feature-2.png') }}" alt="">
                        </div>
                        <h6>Turbo</h6>
                    </div>
                </div>
                <div class="col-lg-6 col-md-4 col-6">
                    <div class="feature__item">
                        <div class="feature__item__icon">
                            <img src="{{ asset('img/feature/feature-3.png') }}" alt="">
                        </div>
                        <h6>Colling</h6>
                    </div>
                </div>
                <div class="col-lg-6 col-md-4 col-6">
                    <div class="feature__item">
                        <div class="feature__item__icon">
                            <img src="{{ asset('img/feature/feature-4.png') }}" alt="">
                        </div>
                        <h6>Suspension</h6>
                    </div>
                </div>
                <div class="col-lg-6 col-md-4 col-6">
                    <div class="feature__item">
                        <div class="feature__item__icon">
                            <img src="{{ asset('img/feature/feature-5.png') }}" alt="">
                        </div>
                        <h6>Electrical</h6>
                    </div>
                </div>
                <div class="col-lg-6 col-md-4 col-6">
                    <div class="feature__item">
                        <div class="feature__item__icon">
                            <img src="{{ asset('img/feature/feature-6.png') }}" alt="">
                        </div>
                        <h6>Brakes</h6>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Feature Section End -->

    <!-- Car Section Begin -->
    <section class="car spad">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="section-title">
                        <span>Our Car</span>
                        <h2>Best Vehicle Offers</h2>
                    </div>
                    <ul class="filter__controls">
                        <li class="active" data-filter="*">Most Researched</li>
                        <li data-filter=".sale">Latest on sale</li>
                    </ul>
                </div>
            </div>
            <div class="row car-filter">
                <div class="col-lg-3 col-md-4 col-sm-6 mix">
                    <div class="car__item">
                        <div class="car__item__pic__slider owl-carousel">
                            <img src="{{ asset('img/cars/car-1.jpg') }}" alt="">
                            <img src="{{ asset('img/cars/car-8.jpg') }}" alt="">
                            <img src="{{ asset('img/cars/car-6.jpg') }}" alt="">
                            <img src="{{ asset('img/cars/car-3.jpg') }}" alt="">
                        </div>
                        <div class="car__item__text">
                            <div class="car__item__text__inner">
                                <div class="label-date">2016</div>
                                <h5><a href="#">Porsche cayenne turbo s</a></h5>
                                <ul>
                                    <li><span>35,000</span> mi</li>
                                    <li>Auto</li>
                                    <li><span>700</span> hp</li>
                                </ul>
                            </div>
                            <div class="car__item__price">
                                <span class="car-option">For Rent</span>
                                <h6>$218<span>/Month</span></h6>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-4 col-sm-6 mix sale">
                    <div class="car__item">
                        <div class="car__item__pic__slider owl-carousel">
                            <img src="{{ asset('img/cars/car-2.jpg') }}" alt="">
                            <img src="{{ asset('img/cars/car-8.jpg') }}" alt="">
                            <img src="{{ asset('img/cars/car-6.jpg') }}" alt="">
                            <img src="{{ asset('img/cars/car-4.jpg') }}" alt="">
                        </div>
                        <div class="car__item__text">
                            <div class="car__item__text__inner">
                                <div class="label-date">2020</div>
                                <h5><a href="#">Toyota camry asv50l-jeteku</a></h5>
                                <ul>
                                    <li><span>35,000</span> mi</li>
                                    <li>Auto</li>
                                    <li><span>700</span> hp</li>
                                </ul>
                            </div>
                            <div class="car__item__price">
                                <span class="car-option sale">For Sale</span>
                                <h6>$73,900</h6>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Car Section End -->

    <!-- Chooseus Section Begin -->
    <section class="chooseus spad">
        <div class="container">
            <div class="row">
                <div class="col-lg-5">
                    <div class="chooseus__text">
                        <div class="section-title">
                            <h2>Why People Choose Us</h2>
                            <p>Duis aute irure dolorin reprehenderits volupta velit dolore fugiat nulla pariatur
                                excepteur sint occaecat cupidatat.</p>
                        </div>
                        <ul>
                            <li><i class="fa fa-check-circle"></i> Lorem ipsum dolor sit amet, consectetur adipiscing
                                elit.</li>
                            <li><i class="fa fa-check-circle"></i> Integer et nisl et massa tempor ornare vel id orci.
                            </li>
                            <li><i class="fa fa-check-circle"></i> Nunc consectetur ligula vitae nisl placerat tempus.
                            </li>
                            <li><i class="fa fa-check-circle"></i> Curabitur quis ante vitae lacus varius pretium.</li>
                        </ul>
                        <a href="#" class="primary-btn">About Us</a>
                    </div>
                </div>
            </div>
        </div>
        <div class="chooseus__video set-bg">
            <img src="{{ asset('img/chooseus-video.png') }}" alt="">
            <a href="https://www.youtube.com/watch?v=Xd0Ok-MkqoE"
                class="play-btn video-popup"><i class="fa fa-play"></i></a>
        </div>
    </section>
    <!-- Chooseus Section End -->

    <!-- Latest Blog Section Begin -->
    <section class="latest spad">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="section-title">
                        <span>Our Blog</span>
                        <h2>Latest News Updates</h2>
                        <p>Sign up for the latest Automobile Industry information and more. Duis aute<br /> irure
                            dolorin reprehenderits volupta velit dolore fugiat.</p>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-4 col-md-6">
                    <div class="latest__blog__item">
                        <div class="latest__blog__item__pic set-bg" data-setbg="{{ asset('img/latest-blog/lb-1.jpg') }}">
                            <ul>
                                <li>By Polly Williams</li>
                                <li>Dec 19, 2018</li>
                                <li>Comment</li>
                            </ul>
                        </div>
                        <div class="latest__blog__item__text">
                            <h5>Benjamin Franklin S Method Of Habit Formation</h5>
                            <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt
                                ut labore et dolore magna aliqua. Risus commodo viverra maecenas accumsan lacus vel
                                facilisis.</p>
                            <a href="#">View More <i class="fa fa-long-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="latest__blog__item">
                        <div class="latest__blog__item__pic set-bg" data-setbg="{{ asset('img/latest-blog/lb-2.jpg') }}">
                            <ul>
                                <li>By Mattie Ramirez</li>
                                <li>Dec 19, 2018</li>
                                <li>Comment</li>
                            </ul>
                        </div>
                        <div class="latest__blog__item__text">
                            <h5>How To Set Intentions That Energize You</h5>
                            <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt
                                ut labore et dolore magna aliqua. Risus commodo viverra maecenas accumsan lacus vel
                                facilisis.</p>
                            <a href="#">View More <i class="fa fa-long-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="latest__blog__item">
                        <div class="latest__blog__item__pic set-bg" data-setbg="{{ asset('img/latest-blog/lb-3.jpg') }}">
                            <ul>
                                <li>By Nicholas Brewer</li>
                                <li>Dec 19, 2018</li>
                                <li>Comment</li>
                            </ul>
                        </div>
                        <div class="latest__blog__item__text">
                            <h5>Burning Desire Golden Key Or Red Herring</h5>
                            <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt
                                ut labore et dolore magna aliqua. Risus commodo viverra maecenas accumsan lacus vel
                                facilisis.</p>
                            <a href="#">View More <i class="fa fa-long-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Latest Blog Section End -->

    <!-- Cta Begin -->
    <div class="cta">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 col-md-6">
                    <div class="cta__item set-bg" data-setbg="{{ asset('img/cta/cta-1.jpg') }}">
                        <h4>Do You Want To Buy A Car</h4>
                        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod</p>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6">
                    <div class="cta__item set-bg" data-setbg="{{ asset('img/cta/cta-2.jpg') }}">
                        <h4>Do You Want To Rent A Car</h4>
                        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Cta End -->

    <!-- Footer Section Begin -->
    <footer class="footer set-bg" data-setbg="{{ asset('img/footer-bg.jpg') }}">
        <div class="container">
            <div class="footer__contact">
                <div class="row">
                    <div class="col-lg-6 col-md-6">
                        <div class="footer__contact__title">
                            <h2>Contact Us Now!</h2>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-6">
                        <div class="footer__contact__option">
                            <div class="option__item"><i class="fa fa-phone"></i> (+12) 345 678 910</div>
                            <div class="option__item email"><i class="fa fa-envelope-o"></i> Info.mekina@gmail.com</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-4 col-md-4">
                    <div class="footer__about">
                        <div class="footer__logo">
                            <a href="#"><img src="{{ asset('img/footer-logo.png') }}" alt="Mekina.net"></a>
                        </div>
                        <p>Any questions? Let us know in store at 625 Gloria Union, California, United Stated or call us
                            on (+1) 96 123 8888</p>
                        <div class="footer__social">
                            <a href="#" class="facebook"><i class="fa fa-facebook"></i></a>
                            <a href="#" class="twitter"><i class="fa fa-twitter"></i></a>
                            <a href="#" class="google"><i class="fa fa-google"></i></a>
                            <a href="#" class="skype"><i class="fa fa-skype"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-2 offset-lg-1 col-md-3">
                    <div class="footer__widget">
                        <h5>Infomation</h5>
                        <ul>
                            <li><a href="#"><i class="fa fa-angle-right"></i> Purchase</a></li>
                            <li><a href="#"><i class="fa fa-angle-right"></i> Payment</a></li>
                            <li><a href="#"><i class="fa fa-angle-right"></i> Shipping</a></li>
                            <li><a href="#"><i class="fa fa-angle-right"></i> Return</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-2 col-md-3">
                    <div class="footer__widget">
                        <h5>Infomation</h5>
                        <ul>
                            <li><a href="#"><i class="fa fa-angle-right"></i> Hatchback</a></li>
                            <li><a href="#"><i class="fa fa-angle-right"></i> Sedan</a></li>
                            <li><a href="#"><i class="fa fa-angle-right"></i> SUV</a></li>
                            <li><a href="#"><i class="fa fa-angle-right"></i> Crossover</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="footer__brand">
                        <h5>Top Brand</h5>
                        <ul>
                            <li><a href="#"><i class="fa fa-angle-right"></i> Abarth</a></li>
                            <li><a href="#"><i class="fa fa-angle-right"></i> Acura</a></li>
                            <li><a href="#"><i class="fa fa-angle-right"></i> Alfa Romeo</a></li>
                            <li><a href="#"><i class="fa fa-angle-right"></i> Audi</a></li>
                        </ul>
                        <ul>
                            <li><a href="#"><i class="fa fa-angle-right"></i> BMW</a></li>
                            <li><a href="#"><i class="fa fa-angle-right"></i> Chevrolet</a></li>
                            <li><a href="#"><i class="fa fa-angle-right"></i> Ferrari</a></li>
                            <li><a href="#"><i class="fa fa-angle-right"></i> Honda</a></li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="footer__copyright__text">
                <p>Copyright &copy;<script>document.write(new Date().getFullYear());</script> All rights reserved | This template is made with <i class="fa fa-heart" aria-hidden="true"></i> by <a href="https://mekina.net" target="_blank">Mekina.net</a></p>
            </div>
        </div>
    </footer>
    <!-- Footer Section End -->

    <!-- Search Begin -->
    <div class="search-model">
        <div class="h-100 d-flex align-items-center justify-content-center">
            <div class="search-close-switch">+</div>
            <form class="search-model-form">
                <input type="text" id="search-input" placeholder="Search here.....">
            </form>
        </div>
    </div>
    <!-- Search End -->

    <!-- Js Plugins -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/4.6.2/js/bootstrap.min.js"></script>
    <script src="{{ asset('js/jquery.nice-select.min.js') }}"></script>
    <script src="{{ asset('js/jquery-ui.min.js') }}"></script>
    <script src="{{ asset('js/jquery.magnific-popup.min.js') }}"></script>
    <script src="{{ asset('js/mixitup.min.js') }}"></script>
    <script src="{{ asset('js/jquery.slicknav.js') }}"></script>
    <script src="{{ asset('js/owl.carousel.min.js') }}"></script>
    <script src="{{ asset('js/main.js') }}"></script>
    <script src="{{ asset('js/script.js') }}"></script>
</body>
</html>