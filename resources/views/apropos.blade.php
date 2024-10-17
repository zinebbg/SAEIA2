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
    <script src="../js/script.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/js/bootstrap.min.js" integrity="sha512-ykZ1QQr0Jy/4ZkvKuqWn4iF3lqPZyij9iRv6sGqLRdTPkY69YX6+7wvVGmsdBbiIfN/8OdsI7HABjvEok6ZopQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

    <link rel="stylesheet" href="{{ asset('css/accueil.css') }}">
</head>
<body>
    <!-- Header -->
    @include('partials.header')
    <!-- Video Background with Hero Content -->
    <div class="img-background">
        <!-- Hero Content -->
        <div class="hero-content">
            <h1>{{ __('messages.hero_title_sub') }}</h1>
        </div>
    </div>

    <!-- AI World Section -->
    <section class="ai-world-section">
        <div class="left-image">
            <img src="{{ asset('assets/panel3.jpg') }}" alt="AI Africo-Europeen Event">
        </div>
        <div class="right-content">
            <p>{{ __('messages.ai_world_section1_text1') }}</p>
            <p>{{ __('messages.ai_world_section1_text2') }}</p>
            <p>{{ __('messages.ai_world_section1_text3') }}</p>
            <p>{{ __('messages.ai_world_section1_text4') }}</p>
        </div>
    </section>
    <div class="line-separator"></div>
    <section class="ai-world-section">
        <div class="left-content">
            <p>{{ __('messages.ai_world_section2_text1') }}</p>
            <p>{{ __('messages.ai_world_section2_text2') }}</p>
            <p>{{ __('messages.ai_world_section2_text3') }}</p>
            <p>{{ __('messages.ai_world_section2_text4') }}</p>
        </div>
        <div class="right-image">
            <img src="{{ asset('assets/panel4.jpg') }}" alt="l'Oriental Marocain">
        </div>
    </section>

    <!-- footer -->
    @include('partials.footer')
    <!-- end of footer-->
    <script src="{{ asset('js/script.js') }}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/js/bootstrap.min.js" integrity="sha512-ykZ1QQr0Jy/4ZkvKuqWn4iF3lqPZyij9iRv6sGqLRdTPkY69YX6+7wvVGmsdBbiIfN/8OdsI7HABjvEok6ZopQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
</body>
</html>
