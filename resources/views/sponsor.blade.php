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
        <h1>{{ __('messages.hero_title2') }}</h1>
    </div>
</div>
<section class="ai-world-section">
    <div class="left-content" style="margin-right: 25px;">
        <table class="table" style="font-size: 11px;">
            <thead>
            <tr>
                <th scope="col" style="background: transparent; width: 40%;"></th>
                <th scope="col" style="width: 20%; background-color: rgb(73, 5, 112); color: aliceblue;">{{ __('messages.gold') }}</th>
                <th scope="col" style="width: 20%; background-color: rgb(213, 192, 228);">{{ __('messages.silver') }}</th>
                <th scope="col" style="width: 20%;">{{ __('messages.business') }}</th>
            </tr>
            </thead>
            <tbody>
                <tr>
                    <th scope="row" style="text-align: left;">{{ __('messages.price_ht') }}</th>
                    <td style="font-weight: bold;">60 000 DH</td>
                    <td style="font-weight: bold;">40 000 DH</td>
                    <td style="font-weight: bold;">20 000 DH</td>
                </tr>
                <tr>
                    <th scope="row" style="text-align: left;">{{ __('messages.stand') }}</th>
                    <td>12 m²</td>
                    <td>12 m²</td>
                    <td>9 m²</td>
                </tr>
                <tr>
                    <th scope="row" style="text-align: left;">{{ __('messages.opening_speech') }}</th>
                    <td><img src="{{ asset('assets/check.png') }}" alt="check" style="width: 18px;"></td>
                    <td>--</td>
                    <td>--</td>
                </tr>
                <tr>
                    <th scope="row" style="text-align: left;">{{ __('messages.priority_slot') }}</th>
                    <td><img src="{{ asset('assets/check.png') }}" alt="check" style="width: 18px;"></td>
                    <td>--</td>
                    <td>--</td>
                </tr>
                <tr>
                    <th scope="row" style="text-align: left;">{{ __('messages.digital_presence') }}</th>
                    <td>{{ __('messages.digital_presencetxt') }}</td>
                    <td>{{ __('messages.digital_presencetxt') }}</td>
                    <td>{{ __('messages.digital_presencetxt') }}</td>
                </tr>
                <tr>
                    <th scope="row" style="text-align: left;">{{ __('messages.sponsorship') }}</th>
                    <td>Sponsor</td>
                    <td>Sponsor</td>
                    <td>{{ __('messages.jurymember') }}</td>
                </tr>
                <tr>
                    <th scope="row" style="text-align: left;">{{ __('messages.vip_access') }}</th>
                    <td>{{ __('messages.guests_gold') }}</td>
                    <td>{{ __('messages.guests_silver') }}</td>
                    <td>{{ __('messages.guests_business') }}</td>
                </tr>
            </tbody>
        </table>
    </div>
    <div class="right-content">
        <h2>{{ __('messages.join_us') }}</h2>
        <p>{{ __('messages.support_event') }}</p>
        <p>{{ __('messages.unique_event') }}</p>
    </div>
</section>

<section class="ai-world ai-world-section" style="padding-top: 0px; padding-bottom:0px;" >
<div class="left-content" style="text-align: justify; margin-right:25px;">
    <h2>{{ __('messages.proc_sponsoring') }}</h2>
    <div>{!! __('messages.sponsor_info') !!} </div>
        <ol>
            <li>{!! __('messages.virement') !!} 
                <ul>
                @foreach (__('messages.compte') as $paragraph)
                    <li>{!! $paragraph !!}</li>
                @endforeach
                </ul>
                {!! __('messages.vir_instruction') !!}
            </li>
            <li>{!! __('messages.form_instruction') !!} </li>
            <li>        {!! __('messages.verif_sponsoring') !!}</li>
        </ol>

</div>
<div class="right-content">
        <img src="{{ asset('assets/sponsor.jpg') }}" alt="SAE">
    </div>
</section>

<section class="formulaire-section" id="formulaire">
    <div class="container">
    <form data-testid="renderer-form" action="{{ route('form.sponsor.submit') }}" method="POST" enctype="multipart/form-data">
    @csrf <!-- CSRF Protection -->
    <h2 class="text-center">{{ __('messages.form_title') }}</h2>
    
    @php
        // Fields configuration
        $fields = [
            'Nom' => __('messages.name'),
            'Prenom' => __('messages.first_name'),
            'Entreprise' => __('messages.organization'),
            'TitreEmploi' => __('messages.job_title'),
            'Email' => __('messages.email'),
        ];
    @endphp

    <!-- Dynamic Fields Generation -->
    @foreach ($fields as $name => $label)
        <div data-testid="dynamic-input-wrapper" class="element-form">
            <div data-testid="dynamic-input-formgroup" id="{{ $name }}">
                <div>
                    <label data-testid="dynamic-input-controllabel">{{ $label }}<i class="text-danger">*</i></label>
                </div>
                <input 
                    data-testid="Text-Input" 
                    name="{{ $name }}" 
                    aria-label="{{ $name }}" 
                    type="text" 
                    class="form-control @error($name) is-invalid @enderror" 
                    value="{{ old($name, session('SPONSOR_DATA.' . strtolower($name), '')) }}" 
                    
                >
                @error($name)
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>
        </div>
    @endforeach

    <!-- Phone Number with Country Code -->
    <div data-testid="dynamic-input-wrapper" class="element-form">
        <div data-testid="dynamic-input-formgroup" id="Phone">
            <div>
                <label data-testid="dynamic-input-controllabel">{{ __('messages.phone') }}<i class="text-danger">*</i></label>
            </div>
            <div class="telephone-input-container">
                <div class="input-group mb-3">
                    <select name="country_code" class="input-group-text" style="width:41%;">
                        <option selected>{{ old('country_code', session('SPONSOR_DATA.countryCode', 'Morocco (+212)')) }}</option>
                        @foreach (config('countryCodes') as $key => $value)
                            <option value="{{ $key }}">{{ $value }}</option>
                        @endforeach
                    </select>
                    <input name="Phone" maxlength="9" type="text" class="form-control @error('Phone') is-invalid @enderror" value="{{ old('Phone', session('SPONSOR_DATA.phone', '')) }}">
                </div>
                @error('Phone')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>
        </div>
    </div>

    <!-- Sponsor Type -->
    <div data-testid="dynamic-input-wrapper" class="element-form">
        <div data-testid="dynamic-input-formgroup" id="sponsor">
            <div>
                <label data-testid="dynamic-input-controllabel">{{ __('messages.sponsor_type') }}<i class="text-danger">*</i></label>
            </div>
            <select class="form-control @error('sponsoring_type') is-invalid @enderror" name="sponsoring_type" >
                <option value="Business" selected>Business</option>
                <option value="Silver">Silver</option>
                <option value="Gold">Gold</option>
            </select>
            @error('sponsoring_type')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <!-- Transfer Photo -->
    <div data-testid="dynamic-input-wrapper" class="element-form">
        <div data-testid="dynamic-input-formgroup" id="virement">
            <div>
                <label data-testid="dynamic-input-controllabel">{{ __('messages.transfer_photo') }}<i class="text-danger">*</i></label>
            </div>
            <input name="virement_sponsor" type="file" class="form-control @error('virement_sponsor') is-invalid @enderror">
            @error('virement_sponsor')
                <div class="text-danger">{{ $message }}</div>
            @enderror
            <div>
                <label><i class="text-primary">**{{ __('messages.upload_receipt') }}</i></label>
            </div>
        </div>
    </div>

    <!-- Submit Button -->
    <div class="div-btn">
    <div type="submit" class="btn cta-button grise">{{ __('messages.submit') }}</div>
  
       <!-- <button type="submit" class="cta-button">{{ __('messages.submit') }}</button>-->
    </div>

    <div>
        <label><i class="text-danger">*</i><i>: {{ __('messages.required_fields') }}</i></label>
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

