<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SAE'IA 2024</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/css/bootstrap.min.css" integrity="sha512-jnSuA4Ss2PkkikSOLtYs8BlYIeeIK1h99ty4YfvRPAlzr377vr3CXDb7sb7eEEBYjDtcYj+AjBH3FLv5uSJuXg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/2.11.8/umd/popper.min.js" integrity="sha512-TPh2Oxlg1zp+kz3nFA0C5vVC6leG/6mm1z9+mA81MI5eaUVqasPLO8Cuk4gMF4gUfP5etR73rgU/8PNMsSesoQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <link rel="stylesheet" href="{{ asset('css/accueil.css') }}">
</head>
<body>
    <!-- Header -->
    @include('partials.header')
    <!-- Video Background with Hero Content -->
    <div class="img-background">
        <!-- Hero Content -->
        <div class="hero-content">
            <h1>{{ __('messages.organizers_head') }}</h1>
        </div>
    </div>

    <!-- AI World Section -->
    <section class="ai-world-section">
        <div class="left-image">
            <img src="{{ asset('assets/umpLogo.png') }}" style="width: 200px;" alt="AI World Event">
        </div>
        <div class="right-content">
            <h2>{{ __('messages.university') }}</h2>
            <p>{{ __('messages.university_description') }}</p>
        </div>
</section>
<div class="line-separator"></div>
<section class="ai-world-section">
    <div class="left-content">
        <h2>{{ __('messages.region') }}</h2>
        <p>{{ __('messages.region_description') }}</p>
    </div>
    <div class="right-image">
        <img src="{{ asset('assets/oriental1.png') }}" style="width: 200px;" alt="Région de l'oriental">
    </div>
</section>
<div class="line-separator"></div>
<section class="ai-world-section">
    <div class="left-image">
        <img src="{{ asset('assets/alflogo.png') }}" style="width: 350px;" alt="Anna-Lindh-Foundation">
    </div>
    <div class="right-content">
        <h2>{{ __('messages.foundation') }}</h2>
        <p>{{ __('messages.foundation_description') }}</p>
    </div>
</section>
<div class="line-separator"></div>
<section class="ai-world-section">
    <div class="left-content">
        <h2>{{ __('messages.afriqai') }}</h2>
        <p>{{ __('messages.afriqai_description') }}</p>
    </div>
    <div class="right-image">
        <img src="{{ asset('assets/afriqai1.png') }}" style="width: 400px;" alt="Mia">
    </div>
</section>

<div class="line-separator"></div>
<section class="ai-world-section">
<div class="left-image">
        <img src="{{ asset('assets/europIA1.png') }}" style="width: 400px;" alt="EuropIA">
    </div>
    <div class="right-content">
        <h2>{{ __('messages.europia') }}</h2>
        <p>{{ __('messages.europia_description') }}</p>
    </div>
</section>

<div class="line-separator"></div>
<section class="ai-world-section">
    <div class="left-content">
        <h2>{{ __('messages.ai_house') }}</h2>
        <p>{{ __('messages.ai_house_description') }}</p>
    </div>
    <div class="right-image">
        <img src="{{ asset('assets/miaLogo.png') }}" style="width: 200px;" alt="Mia">
    </div>
</section>

 <!-- footer -->
    @include('partials.footer')
  <!-- end of footer-->

    <script src="{{ asset('js/script.js') }}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/js/bootstrap.min.js" integrity="sha512-ykZ1QQr0Jy/4ZkvKuqWn4iF3lqPZyij9iRv6sGqLRdTPkY69YX6+7wvVGmsdBbiIfN/8OdsI7HABjvEok6ZopQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

</body>
</html>
