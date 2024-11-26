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
            <h1>{{ __('messages.partners') }}</h1>
        </div>
    </div>


    <section class="intervenants-section">
        <div class="container">
            <div class="row">
                <div class="column card">
                    <a href="https://commission.europa.eu/index_fr">
                        <img src="{{ asset('assets/commissionEuro.png') }}" alt="commissionEuro">
                    </a>
                </div>
                <div class="column card">
                    <a href="https://flyinglabs.org/">
                    <img src="{{ asset('assets/flyingLab.png') }}" alt="Flying Lab">
                    </a>
                </div>
                <div class="column card">
                    <a href="https://apebi.org.ma/">
                    <img src="{{ asset('assets/apebi.png') }}" alt="Apebi">
                    </a>
                </div>
                <div class="column card">
                    <a href="https://iamai-club.com/">
                    <img src="{{ asset('assets/iamai1.jpeg') }}" alt="iamai club">
                    </a>
                </div>
              </div>
              <div class="row">
                <div class="column card">
                    <a href="https://www.quest-it.com/en/">
                    <img src="{{ asset('assets/questit.png') }}" alt="questit">
                    </a>
                </div>
                <div class="column card">
                   <a href="https://irevolution.com/">
                    <img src="{{ asset('assets/irevolution.png') }}" alt="irevolution">
                    </a>
                </div>
                <div class="column card">
                    <a href="https://siyact.com/">
                    <img src="{{ asset('assets/siya.png') }}" alt="siya ACT">
                    </a>
                </div>
                <div class="column card">
                    <a href="https://ziwig.com/">
                    <img src="{{ asset('assets/ziwig.png') }}" alt="ziwig">
                    </a>
                </div>
                
              </div>
              <div class="row">
                <div class="column card">
                    <a href="https://lifewithartificials.com/">
                    <img src="{{ asset('assets/startup.jpg') }}" alt="lifewithartificials">
                    </a>
                </div>
                <div class="column card">
                    <a href="https://smiafrica.ma/home-fr">
                    <img src="{{ asset('assets/miafrica.jpg') }}" alt="smiafrica">
                    </a>
                </div>
                <div class="column card">
                    <a href="https://smiafrica.ma/home-fr">
                    <img src="{{ asset('assets/crafters.png') }}" alt="AI Crafters">
                    </a>
                </div>
              </div>
        </div>
    </section>

 <!-- footer -->
     @include('partials.footer')
  <!-- end of footer-->

     <script src="{{ asset('js/script.js') }}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/js/bootstrap.min.js" integrity="sha512-ykZ1QQr0Jy/4ZkvKuqWn4iF3lqPZyij9iRv6sGqLRdTPkY69YX6+7wvVGmsdBbiIfN/8OdsI7HABjvEok6ZopQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

</body>
</html>

