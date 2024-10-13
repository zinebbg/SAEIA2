<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SAE'IA 2024</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/css/bootstrap.min.css"
          integrity="sha512-jnSuA4Ss2PkkikSOLtYs8BlYIeeIK1h99ty4YfvRPAlzr377vr3CXDb7sb7eEEBYjDtcYj+AjBH3FLv5uSJuXg=="
          crossorigin="anonymous" referrerpolicy="no-referrer"/>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"
            integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g=="
            crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/2.11.8/umd/popper.min.js"
            integrity="sha512-TPh2Oxlg1zp+kz3nFA0C5vVC6leG/6mm1z9+mA81MI5eaUVqasPLO8Cuk4gMF4gUfP5etR73rgU/8PNMsSesoQ=="
            crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css"
          integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg=="
          crossorigin="anonymous" referrerpolicy="no-referrer"/>

    <link rel="stylesheet" href="{{ asset('css/accueil.css') }}">
</head>
<body>
<!-- Header -->
@include('partials.header')


<div class="img-background">
    <!-- Hero Content -->
    <div class="hero-content">
        <h1>Mise à Jour des Informations du Participant</h1>
    </div>
</div>
<div class="container mt-5">
    <div class="d-flex justify-content-between">
        <h1>

        </h1>
        <a href="{{ route('logout') }}" class="btn btn-danger align-self-center"><i class="fas fa-sign-out-alt"></i>
            Logout</a>
    </div>

    <section class="formulaire-section" id="formulaire">
        <div class="container">
            <form data-testid="renderer-form" action="{{ route('participants.update', $participant->id) }}"
                  method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT') <!-- Use PUT for updates -->
                <h2 class="text-center">Mise à Jour des Informations du Participant</h2>

                <!-- Nom -->
                <div data-testid="dynamic-input-wrapper" class="element-form">
                    <div data-testid="dynamic-input-formgroup" id="Nom">
                        <div>
                            <label data-testid="dynamic-input-controllabel">{{ __('messages.name') }}<i
                                    class="text-danger">*</i></label>
                        </div>
                        <input
                            data-testid="Text-Input"
                            name="nom"
                            aria-label="nom"
                            type="text"
                            class="form-control @error('nom') is-invalid @enderror"
                            value="{{ old('nom', $participant->nom) }}"
                        >
                        @error('nom')
                        <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Prenom -->
                <div data-testid="dynamic-input-wrapper" class="element-form">
                    <div data-testid="dynamic-input-formgroup" id="Prenom">
                        <div>
                            <label data-testid="dynamic-input-controllabel">{{ __('messages.first_name') }}<i
                                    class="text-danger">*</i></label>
                        </div>
                        <input
                            data-testid="Text-Input"
                            name="prenom"
                            aria-label="prenom"
                            type="text"
                            class="form-control @error('prenom') is-invalid @enderror"
                            value="{{ old('prenom', $participant->prenom) }}"
                        >
                        @error('prenom')
                        <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Entreprise -->
                <div data-testid="dynamic-input-wrapper" class="element-form">
                    <div data-testid="dynamic-input-formgroup" id="Entreprise">
                        <div>
                            <label data-testid="dynamic-input-controllabel">{{ __('messages.organization') }}<i
                                    class="text-danger">*</i></label>
                        </div>
                        <input
                            data-testid="Text-Input"
                            name="organisation"
                            aria-label="organisation"
                            type="text"
                            class="form-control @error('organisation') is-invalid @enderror"
                            value="{{ old('organisation', $participant->organisation) }}"
                        >
                        @error('organisation')
                        <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Titre Emploi -->
                <div data-testid="dynamic-input-wrapper" class="element-form">
                    <div data-testid="dynamic-input-formgroup" id="TitreEmploi">
                        <div>
                            <label data-testid="dynamic-input-controllabel">{{ __('messages.job_title') }}<i
                                    class="text-danger">*</i></label>
                        </div>
                        <input
                            data-testid="Text-Input"
                            name="titre_emploi"
                            aria-label="titre_emploi"
                            type="text"
                            class="form-control @error('titre_emploi') is-invalid @enderror"
                            value="{{ old('titre_emploi', $participant->titre_emploi) }}"
                        >
                        @error('titre_emploi')
                        <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Email -->
                <div data-testid="dynamic-input-wrapper" class="element-form">
                    <div data-testid="dynamic-input-formgroup" id="Email">
                        <div>
                            <label data-testid="dynamic-input-controllabel">{{ __('messages.email') }}<i
                                    class="text-danger">*</i></label>
                        </div>
                        <input
                            data-testid="Text-Input"
                            name="email"
                            aria-label="email"
                            type="email"
                            class="form-control @error('email') is-invalid @enderror"
                            value="{{ old('email', $participant->email) }}"
                        >
                        @error('email')
                        <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Phone Number with Country Code -->
                <div data-testid="dynamic-input-wrapper" class="element-form">
                    <div data-testid="dynamic-input-formgroup" id="Phone">
                        <div>
                            <label data-testid="dynamic-input-controllabel">{{ __('messages.phone') }}</label>
                        </div>
                        <div class="telephone-input-container">
                            <div class="input-group mb-3">
                                <select name="country_code" class="input-group-text" style="width:41%;">
                                    <option selected>{{ old('country_code', 'Morocco (+212)') }}</option>
                                    @foreach (config('countryCodes') as $key => $value)
                                        <option value="{{ $key }}">{{ $value }}</option>
                                    @endforeach
                                </select>
                                <input name="numero_tel" maxlength="9" type="text"
                                       class="form-control @error('Phone') is-invalid @enderror"
                                       value="{{ old('Phone', $participant->numero_tel) }}">
                            </div>
                            @error('Phone')
                            <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Pass Type -->
                <div data-testid="dynamic-input-wrapper" class="element-form">
                    <div data-testid="dynamic-input-formgroup" id="Pass">
                        <div>
                            <label data-testid="dynamic-input-controllabel">{{ __('messages.pass_type') }}<i
                                    class="text-danger">*</i></label>
                        </div>
                        <select class="form-control @error('pass_type') is-invalid @enderror" name="type_pass">
                            <option value="Pass Guest" {{ $participant->type_pass == "Pass Guest" ? 'selected' : '' }}>Pass Guest
                            </option>
                            <option value="Pass Attendee" {{ $participant->type_pass == "Pass Attendee" ? 'selected' : '' }}>Pass
                                Attendee
                            </option>
                            <option value="Pass Premium" {{ $participant->type_pass == "Pass Premium" ? 'selected' : '' }}>Pass
                                Premium
                            </option>
                            <option value="Pass VIP" {{ $participant->type_pass == "Pass VIP" ? 'selected' : '' }}>Pass VIP
                            </option>
                        </select>
                        @error('pass_type')
                        <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </div>


                <!-- Submit Button -->
                <div class="div-btn">
                    <button type="submit" class="cta-button">Modifier</button>
                </div>

                <div>
                    <label><i class="text-danger">*</i><i>: {{ __('messages.required_fields') }}</i></label>
                </div>
            </form>

        </div>
    </section>
</div>


<!-- footer -->
@include('partials.footer')
<!-- end of footer-->

<script src="{{ asset('js/script.js') }}"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/js/bootstrap.min.js"
        integrity="sha512-ykZ1QQr0Jy/4ZkvKuqWn4iF3lqPZyij9iRv6sGqLRdTPkY69YX6+7wvVGmsdBbiIfN/8OdsI7HABjvEok6ZopQ=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>

</body>
</html>

