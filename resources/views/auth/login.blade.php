
<?php session_start(); ?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FAE'IA 2024</title>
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
        <h1>{{ __('messages.title_confirm_inscription') }}</h1>
    </div>
</div>


<section class="formulaire-section" id="formulaire">
    <div class="container">
        <form data-testid="renderer-form" action="{{  url('/login') }}" method="POST">
            @csrf
            <h2 class="text-center">Login</h2>

            <!-- Email -->
            <div data-testid="dynamic-input-wrapper" class="element-form">
                <div data-testid="dynamic-input-formgroup" id="email">
                    <div>
                        <label data-testid="dynamic-input-controllabel">Email<i class="text-danger">*</i></label>
                    </div>
                    <input
                        name="email"
                        aria-label="email"
                        type="email"
                        class="form-control @error('email') is-invalid @enderror"
                        required
                    >
                </div>
            </div>

            <!-- Password -->
            <div data-testid="dynamic-input-wrapper" class="element-form">
                <div data-testid="dynamic-input-formgroup" id="password">
                    <div>
                        <label data-testid="dynamic-input-controllabel">Password<i class="text-danger">*</i></label>
                    </div>
                    <input
                        name="password"
                        aria-label="password"
                        type="password"
                        class="form-control @error('email') is-invalid @enderror"
                        required
                    >
                </div>
            </div>
            <br>


            <!-- Submit Button -->
            <div class="div-btn">
                <button type="submit" class="cta-button">Login</button>
            </div>

            <div>
                @error('email')
                <label><i class="text-danger">*</i><i>: {{ $errors->first() }}</i></label>
                @enderror
            </div>
        </form>

    </div>
</section>




<!-- footer -->
@include('partials.footer')
<!-- end of footer-->

<script src="{{ asset('js/script.js') }}"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/js/bootstrap.min.js" integrity="sha512-ykZ1QQr0Jy/4ZkvKuqWn4iF3lqPZyij9iRv6sGqLRdTPkY69YX6+7wvVGmsdBbiIfN/8OdsI7HABjvEok6ZopQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

</body>
</html>
