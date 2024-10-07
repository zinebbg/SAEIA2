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

    <link rel="stylesheet" href="../css/accueil.css">
</head>
<body>
    <!-- Header -->
    @include('partials.header')

    <!-- Video Background with Hero Content -->
    <div class="img-background">
        <!-- Hero Content -->
        <div class="hero-content">
            <h1>{{ __('messages.hero_title_con') }}</h1>
        </div>
    </div>

    <!-- AI World Section -->
    <section class="ai-world-section">
        <div class="left-image">
        <?php
        $langcode1 = isset($_SESSION['lang']) ? $_SESSION['lang'] : 'fr';
        $imagePath1 = $langcode1 === 'fr' ? '../assets/goal.jpg' : '../assets/goals_ang.jpg'; ?>
        <img src="<?= $imagePath1; ?>" alt="AI World Event"/>

        </div>
        <div class="right-content">
            <h2>{{ __('messages.objectives_title') }}</h2>
            <p>{{ __('messages.objectives_description') }}</p>
            <p>{{ __('messages.evaluation_criteria') }}</p>
            <p>{{ __('messages.evaluation_description') }}</p>
        </div>
    </section>

    <section class="ai-world-section">
        <div class="left-image">
            <h2>{{ __('messages.who_can_participate_title') }}</h2>
            <ul>
                @foreach (__('messages.who_can_participate_list') as $item)
                    <li>{{ $item }}</li>
                @endforeach
            </ul>
        </div>
        <div class="right-content">
            <h2>{{ __('messages.diverse_jury_title') }}</h2>
            <ul>
                @foreach (__('messages.diverse_jury_list') as $jury_item)
                    <li>{{ $jury_item }}</li>
                @endforeach
            </ul>
        </div>
    </section>

    <section class="ai-world-section">
        <div class="left-image">
          <?php
        $langcode = isset($_SESSION['lang']) ? $_SESSION['lang'] : 'fr';
        $imagePath = $langcode === 'fr' ? '../assets/concours.jpg' : '../assets/concours_ang.jpg'; ?>
        <img src="<?= $imagePath; ?>" alt="AI World Event"/>
        </div>
        <div class="right-content">
            <h2>{{ __('messages.phases_title') }}</h2>
            <ol>
                @foreach (__('messages.phases_list') as $phase)
                    <li>{{ $phase }}</li>
                @endforeach
            </ol>
        </div>
    </section>

    <section class="ai-world-section">
        <div class="left-content">
            <h2>{{ __('messages.special_offer_title') }}</h2>
            <p>{{ __('messages.special_offer_description') }}</p>
            <p>{{ __('messages.special_stands_offer') }}</p>
        </div>
        <div class="right-content" style="width: 40%;">
            <table class="table table-hover" style="text-align: left;">
                <tbody>
                <tr>
                    <td><span style="color: #0b5394;">{{ __('messages.pass_attendee') }}</span></td>
                    <td><span style="color: #0b5394;">{{ __('messages.pass_attendee_price') }}</span></td>
                </tr>
                <tr>
                    <td><span style="color: #0b5394;">{{ __('messages.pass_premium') }}</span></td>
                    <td><span style="color: #0b5394;">{{ __('messages.pass_premium_price') }}</span></td>
                </tr>
                <tr>
                    <td><span style="color: #0b5394;">{{ __('messages.pass_vip') }}</span></td>
                    <td><span style="color: #0b5394;">{{ __('messages.pass_vip_price') }}</span></td>
                </tr>
                </tbody>
            </table>

            <a href="/inscription" style="color: #4a7ba8;">{{ __('messages.learn_more2') }}</a>
     <br/>
            <a href="https://bit.ly/3AYucGS"><button class="btn btn-override btn-primary">{{ __('messages.participate_button') }}</button></a>
        </div>
    </section>

    <!-- footer -->
    @include('partials.footer')
    <!-- end of footer -->

    <script src="{{ asset('js/script.js') }}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/js/bootstrap.min.js" integrity="sha512-ykZ1QQr0Jy/4ZkvKuqWn4iF3lqPZyij9iRv6sGqLRdTPkY69YX6+7wvVGmsdBbiIfN/8OdsI7HABjvEok6ZopQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

</body>
</html>
