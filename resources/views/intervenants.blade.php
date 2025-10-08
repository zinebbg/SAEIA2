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
            <h1>{{ __('messages.speakers_head') }}</h1>
        </div>
    </div>

    <section class="intervenants-section">
        <div class="container">
            <div class="row">

                <div class="column card">
                    <img src="{{ asset('assets/zarhloule.png')}}" alt="{{ __('messages.zarhloule') }}">
                    <p>{{ __('messages.zarhloule') }}</p>
                    <p>{{ __('messages.zarhloule_title') }}</p>
                    <p>{{ __('messages.zarhloule_country') }}</p>
                </div>
                <div class="column card">
                    <img src="{{ asset('assets/bouarourou.png')}}" alt="{{ __('messages.bouarourou') }}">
                    <p>{{ __('messages.bouarourou') }}</p>
                    <p>{{ __('messages.bouarourou_title') }}</p>
                    <p>{{ __('messages.bouarourou_country') }}</p>
                </div>
                <div class="column card">
                    <img src="{{ asset('assets/josep_ferre.png')}}" alt="{{ __('messages.ferre') }}">
                    <p>{{ __('messages.ferre') }}</p>
                    <p>{{ __('messages.ferre_title') }}</p>
                    <p>{{ __('messages.ferre_region') }}</p>
                </div>
               <!-- <div class="column card">
                    <img src="{{ asset('assets/Mihalis.png')}}" alt="{{ __('messages.kritikos') }}">
                    <p>{{ __('messages.kritikos') }}</p>
                    <p style="font-size: 15px;">{{ __('messages.kritikos_title_1') }}</p>
                    <p style="font-size: 15px;">{{ __('messages.kritikos_title_2') }}</p>
                </div>-->
           
                <div class="column card">
                    <img src="{{ asset('assets/marco.png')}}" alt="Marco Landi">
                    <p>{{ __('messages.marco_name') }}</p>
                    <p style="font-size: 15px;">{{ __('messages.marco_title') }}</p>
                    <p>{{ __('messages.marco_country') }}</p>
                </div>
                <div class="column card">
                    <img src="{{ asset('assets/Karatzas.png')}}" alt="{{ __('messages.karatzas_name') }}">
                    <p>{{ __('messages.karatzas_name') }}</p>
                    <p style="font-size: 15px;">{{ __('messages.karatzas_title') }}</p>
                    <p style="font-size: 15px;">{{ __('messages.karatzas_country') }}</p>
                </div>
                <div class="column card">
                    <img src="{{ asset('assets/yahya_el_mir.png')}}" alt="Yahya El Mir">
                    <p>{{ __('messages.yahya_name') }}</p>
                    <p style="font-size: 15px;">{{ __('messages.yahya_title') }}</p>
                    <p>{{ __('messages.yahya_country') }}</p>
                </div>
                <div class="column card">
                    <img src="{{ asset('assets/belouali.png')}}" alt="{{ __('messages.belouali_name') }}">
                    <p>{{ __('messages.belouali_name') }}</p>
                    <p style="font-size: 15px;">{{ __('messages.belouali_title') }}</p>
                    <p style="font-size: 15px;">{{ __('messages.belouali_country') }}</p>
                </div>
                <div class="column card">
                    <img src="{{ asset('assets/claude.png')}}" alt="{{ __('messages.claude_name') }}">
                    <p>{{ __('messages.claude_name') }}</p>
                    <p>{{ __('messages.claude_title') }}</p>
                    <p>{{ __('messages.claude_country') }}</p>
                </div>
                <!--<div class="column card">
                    <img src="{{ asset('assets/caroli.png')}}" alt="{{ __('messages.caroli_name') }}">
                    <p>{{ __('messages.caroli_name') }}</p>
                    <p style="font-size: 15px;">{{ __('messages.caroli_title') }}</p>
                    <p style="font-size: 15px;">{{ __('messages.caroli_country') }}</p>
                </div>
                <div class="column card">
                    <img src="{{ asset('assets/adams.png')}}" alt="{{ __('messages.adams_name') }}">
                    <p>{{ __('messages.adams_name') }}</p>
                    <p style="font-size: 15px;">{{ __('messages.adams_title') }}</p>
                    <p style="font-size: 15px;">{{ __('messages.adams_country') }}</p>
                </div>
                <div class="column card">
                    <img src="{{ asset('assets/grossman.png')}}" alt="{{ __('messages.grossman_name') }}">
                    <p>{{ __('messages.grossman_name') }}</p>
                    <p style="font-size: 15px;">{{ __('messages.grossman_title') }}</p>
                    <p style="font-size: 15px;">{{ __('messages.grossman_country') }}</p>
                </div>
                -->
                <div class="column card">
                    <img src="{{ asset('assets/jaafar.png')}}" alt="{{ __('messages.jaafar_name') }}">
                    <p>{{ __('messages.jaafar_name') }}</p>
                    <p style="font-size: 15px;">{{ __('messages.jaafar_title') }}</p>
                    <p style="font-size: 15px;">{{ __('messages.jaafar_country') }}</p>
                </div>
                <div class="column card">
                    <img src="{{ asset('assets/barkaoui.png')}}" alt="{{ __('messages.barkaoui_name') }}">
                    <p>{{ __('messages.barkaoui_name') }}</p>
                    <p style="font-size: 15px;">{{ __('messages.barkaoui_title') }}</p>
                    <p style="font-size: 15px;">{{ __('messages.barkaoui_country') }}</p>
                </div>
                <div class="column card">
                    <img src="{{ asset('assets/cintia.png')}}" alt="{{ __('messages.cintia_name') }}">
                    <p>{{ __('messages.cintia_name') }}</p>
                    <p style="font-size: 15px;">{{ __('messages.cintia_title') }}</p>
                    <p style="font-size: 15px;">{{ __('messages.cintia_country') }}</p>
                </div>
                <div class="column card">
                    <img src="{{ asset('assets/alessandro.png')}}" alt="Alessandro Lamonica">
                    <p>{{ __('messages.Alessandro_name') }}</p>
                    <p>{{ __('messages.Alessandro_title') }}</p>
                    <p>{{ __('messages.Alessandro_country') }}</p>
                </div>
                <div class="column card">
                    <img src="{{ asset('assets/armin.png')}}" alt="{{ __('messages.armin_name') }}">
                    <p>{{ __('messages.armin_name') }}</p>
                    <p style="font-size: 15px;">{{ __('messages.armin_title') }}</p>
                    <p style="font-size: 15px;">{{ __('messages.armin_country') }}</p>
                </div>
                <div class="column card">
                    <img src="{{ asset('assets/elie.png')}}" alt="Elie Metri">
                    <p>{{ __('messages.elie_name') }}</p>
                    <p style="font-size: 14px;">{{ __('messages.elie_title') }}</p>
                    <p>{{ __('messages.elie_country') }}</p>
                </div>
                <div class="column card">
                    <img src="{{ asset('assets/tiamiyou.png')}}" alt="{{ __('messages.tiamiyou_name') }}">
                    <p>{{ __('messages.tiamiyou_name') }}</p>
                    <p style="font-size: 15px;">{{ __('messages.tiamiyou_title') }}</p>
                    <p style="font-size: 15px;">{{ __('messages.tiamiyou_country') }}</p>
                </div>
                <div class="column card">
                    <img src="{{ asset('assets/caroline.png')}}" alt="Caroline Sofie Axelsson">
                    <p>{{ __('messages.caroline_name') }}</p>
                    <p>{{ __('messages.caroline_title') }}</p>
                    <p>{{ __('messages.caroline_country') }}</p>
                </div>
                <!--
                <div class="column card">
                    <img src="{{ asset('assets/aissatou.png')}}" alt="{{ __('messages.aissatou_name') }}">
                    <p>{{ __('messages.aissatou_name') }}</p>
                    <p style="font-size: 15px;">{{ __('messages.aissatou_title') }}</p>
                    <p style="font-size: 15px;">{{ __('messages.aissatou_country') }}</p>
                </div>-->
                <div class="column card">
                    <img src="{{ asset('assets/semplici.png')}}" alt="{{ __('messages.semplici_name') }}">
                    <p>{{ __('messages.semplici_name') }}</p>
                    <p>{{ __('messages.semplici_title') }}</p>
                    <p>{{ __('messages.semplici_country') }}</p>
                </div>
                <div class="column card">
                    <img src="{{ asset('assets/nagla-rizk.jpg')}}" alt="Nagla Rizk">
                    <p>{{ __('messages.nagla_name') }}</p>
                    <p style="font-size: 14px;">{{ __('messages.nagla_title') }}</p>
                    <p>{{ __('messages.nagla_country') }}</p>
                </div>    
                <div class="column card">
                    <img src="{{ asset('assets/annemette.jpg')}}" alt="Annemette Broch">
                    <p>{{ __('messages.annemette_name') }}</p>
                    <p>{{ __('messages.annemette_title') }}</p>
                    <p>{{ __('messages.annemette_country') }}</p>
                </div>
                <div class="column card">
                    <img src="{{ asset('assets/toumi.png')}}" alt="{{ __('messages.toumi_name') }}">
                    <p>{{ __('messages.toumi_name') }}</p>
                    <p style="font-size: 15px;">{{ __('messages.toumi_title') }}</p>
                    <p style="font-size: 15px;">{{ __('messages.toumi_country') }}</p>
                </div>
                <div class="column card">
                    <img src="{{ asset('assets/amrani.png')}}" alt="{{ __('messages.amrani_name') }}">
                    <p>{{ __('messages.amrani_name') }}</p>
                    <p style="font-size: 15px;">{{ __('messages.amrani_title') }}</p>
                    <p style="font-size: 15px;">{{ __('messages.amrani_country') }}</p>
                </div>
                <div class="column card">
                    <img src="{{ asset('assets/diana_landi.png')}}" alt="Diana Landi">
                    <p>{{ __('messages.diana_name') }}</p>
                    <p>{{ __('messages.diana_title') }}</p>
                    <p>{{ __('messages.diana_country') }}</p>
                </div>              
                <div class="column card">
                    <img src="{{ asset('assets/ana_prica.png')}}" alt="Ana Prica">
                    <p>{{ __('messages.ana_name') }}</p>
                    <p>{{ __('messages.ana_title') }}</p>
                    <p>{{ __('messages.ana_country') }}</p>
                </div>
                <div class="column card">
                    <img src="{{ asset('assets/vino.png')}}" alt="Vino Pillay">
                    <p>{{ __('messages.vino_name') }}</p>
                    <p>{{ __('messages.vino_title') }}</p>
                    <p>{{ __('messages.vino_country') }}</p>
                </div>
                <div class="column card">
                    <img src="{{ asset('assets/cleopa.png')}}" alt="{{ __('messages.cleopa_name') }}">
                    <p>{{ __('messages.cleopa_name') }}</p>
                    <p style="font-size: 15px;">{{ __('messages.cleopa_title') }}</p>
                    <p style="font-size: 15px;">{{ __('messages.cleopa_country') }}</p>
                </div>
                <!--<div class="column card">
                    <img src="{{ asset('assets/abdi.png')}}" alt="{{ __('messages.abdi_name') }}">
                    <p>{{ __('messages.abdi_name') }}</p>
                    <p style="font-size: 15px;">{{ __('messages.abdi_title') }}</p>
                    <p style="font-size: 15px;">{{ __('messages.abdi_country') }}</p>
                </div>-->

                <div class="column card">
                    <img src="{{ asset('assets/sbaa.png')}}" alt="{{ __('messages.sbaa_name') }}">
                    <p>{{ __('messages.sbaa_name') }}</p>
                    <p style="font-size: 15px;">{{ __('messages.sbaa_title') }}</p>
                    <p style="font-size: 15px;">{{ __('messages.sbaa_country') }}</p>
                </div>
                <div class="column card">
                    <img src="{{ asset('assets/hakkou.png')}}" alt="{{ __('messages.hakkou_name') }}">
                    <p>{{ __('messages.hakkou_name') }}</p>
                    <p style="font-size: 15px;">{{ __('messages.hakkou_title') }}</p>
                    <p style="font-size: 15px;">{{ __('messages.hakkou_country') }}</p>
                </div>
                <!--
                <div class="column card">
                    <img src="{{ asset('assets/ktiouet.png')}}" alt="{{ __('messages.ktiouet_name') }}<">
                    <p>{{ __('messages.ktiouet_name') }}</p>
                    <p>{{ __('messages.ktiouet_title') }}</p>
                    <p>{{ __('messages.ktiouet_country') }}</p>
                </div> -->
                <div class="column card">
                    <img src="{{ asset('assets/kadmiri.png')}}" alt="{{ __('messages.kadmiri_name') }}">
                    <p>{{ __('messages.kadmiri_name') }}</p>
                    <p>{{ __('messages.kadmiri_title') }}</p>
                    <p>{{ __('messages.kadmiri_country') }}</p>
                </div>
                <div class="column card">
                    <img src="{{ asset('assets/abda.png')}}" alt="{{ __('messages.abda_name') }}">
                    <p>{{ __('messages.abda_name') }}</p>
                    <p style="font-size: 15px;">{{ __('messages.abda_title') }}</p>
                    <p style="font-size: 15px;">{{ __('messages.abda_country') }}</p>
                </div>
                <div class="column card">
                    <img src="{{ asset('assets/guessous.png')}}" alt="{{ __('messages.guessous_name') }}">
                    <p>{{ __('messages.guessous_name') }}</p>
                    <p>{{ __('messages.guessous_title') }}</p>
                    <p>{{ __('messages.guessous_country') }}</p>
                </div>


                <div class="column card">
                    <img src="{{ asset('assets/mezeklieva.png')}}" alt="{{ __('messages.mezeklieva_name') }}">
                    <p>{{ __('messages.mezeklieva_name') }}</p>
                    <p style="font-size: 15px;">{{ __('messages.mezeklieva_title') }}</p>
                    <p style="font-size: 15px;">{{ __('messages.mezeklieva_country') }}</p>
                </div>
                <div class="column card">
                    <img src="{{ asset('assets/jroundi.png')}}" alt="{{ __('messages.jroundi_name') }}">
                    <p>{{ __('messages.jroundi_name') }}</p>
                    <p style="font-size: 15px;">{{ __('messages.jroundi_title') }}</p>
                    <p style="font-size: 15px;">{{ __('messages.jroundi_country') }}</p>
                </div>
                <div class="column card">
                    <img src="{{ asset('assets/chavanne.png')}}" alt="{{ __('messages.chavanne_name') }}<">
                    <p>{{ __('messages.chavanne_name') }}</p>
                    <p>{{ __('messages.chavanne_title') }}</p>
                    <p>{{ __('messages.chavanne_country') }}</p>
                </div>
                
                <div class="column card">
                    <img src="{{ asset('assets/seydina.png')}}" alt="{{ __('messages.seydina_name') }}">
                    <p>{{ __('messages.seydina_name') }}</p>
                    <p style="font-size: 15px;">{{ __('messages.seydina_title') }}</p>
                    <p style="font-size: 15px;">{{ __('messages.seydina_country') }}</p>
                </div>
                <div class="column card">
                    <img src="{{ asset('assets/ghanimi.png')}}" alt="{{ __('messages.ghanimi_name') }}">
                    <p>{{ __('messages.ghanimi_name') }}</p>
                    <p style="font-size: 15px;">{{ __('messages.ghanimi_title') }}</p>
                    <p style="font-size: 15px;">{{ __('messages.ghanimi_country') }}</p>
                </div>
              

                <!--<div class="column card">
                    <img src="{{ asset('assets/jaldi.png')}}" alt="{{ __('messages.jaldi_name') }}">
                    <p>{{ __('messages.jaldi_name') }}</p>
                    <p style="font-size: 15px;">{{ __('messages.jaldi_title') }}</p>fba
                    <p style="font-size: 15px;">{{ __('messages.jaldi_country') }}</p>
                </div>-->

                <div class="column card">
                    <img src="{{ asset('assets/hajar.png')}}" alt="{{ __('messages.hajar_name') }}">
                    <p>{{ __('messages.hajar_name') }}</p>
                    <p style="font-size: 15px;">{{ __('messages.hajar_title') }}</p>
                    <p style="font-size: 15px;">{{ __('messages.hajar_country') }}</p>
                </div>
                <div class="column card">
                    <img src="{{ asset('assets/laayouni.png')}}" alt="{{ __('messages.laayouni_name') }}">
                    <p>{{ __('messages.laayouni_name') }}</p>
                    <p style="font-size: 15px;">{{ __('messages.laayouni_title') }}</p>
                    <p style="font-size: 15px;">{{ __('messages.laayouni_country') }}</p>
                </div>
                <div class="column card">
                    <img src="{{ asset('assets/idrissi.png')}}" alt="{{ __('messages.idrissi_name') }}">
                    <p>{{ __('messages.idrissi_name') }}</p>
                    <p style="font-size: 15px;">{{ __('messages.idrissi_title') }}</p>
                    <p style="font-size: 15px;">{{ __('messages.idrissi_country') }}</p>
                </div>
                <div class="column card">
                    <img src="{{ asset('assets/aalya.png')}}" alt="{{ __('messages.aalya_name') }}">
                    <p>{{ __('messages.aalya_name') }}</p>
                    <p style="font-size: 15px;">{{ __('messages.aalya_title') }}</p>
                    <p style="font-size: 15px;">{{ __('messages.aalya_country') }}</p>
                </div>
                <div class="column card">
                    <img src="{{ asset('assets/alaoui.png')}}" alt="{{ __('messages.alaoui_name') }}">
                    <p>{{ __('messages.alaoui_name') }}</p>
                    <p style="font-size: 15px;">{{ __('messages.alaoui_title') }}</p>
                    <p style="font-size: 15px;">{{ __('messages.alaoui_country') }}</p>
                </div>
                <div class="column card">
                    <img src="{{ asset('assets/lakhdissi.png')}}" alt="{{ __('messages.lakhdissi_name') }}">
                    <p>{{ __('messages.lakhdissi_name') }}</p>
                    <p style="font-size: 15px;">{{ __('messages.lakhdissi_title') }}</p>
                    <p style="font-size: 15px;">{{ __('messages.lakhdissi_country') }}</p>
                </div>
                <div class="column card">
                    <img src="{{ asset('assets/hummel.png')}}" alt="{{ __('messages.humel_name') }}">
                    <p>{{ __('messages.humel_name') }}</p>
                    <p style="font-size: 15px;">{{ __('messages.humel_title') }}</p>
                    <p style="font-size: 15px;">{{ __('messages.humel_country') }}</p>
                </div>
                <div class="column card">
                    <img src="{{ asset('assets/rhonda.png')}}" alt="Rhonda L. Bowen">
                    <p>{{ __('messages.rhonda_name') }}</p>
                    <p>{{ __('messages.rhonda_title') }}</p>
                    <p>{{ __('messages.rhonda_country') }}</p>
                </div>
                <div class="column card">
                    <img src="{{ asset('assets/berjamy.png')}}" alt="{{ __('messages.berjamy_name') }}">
                    <p>{{ __('messages.berjamy_name') }}</p>
                    <p style="font-size: 15px;">{{ __('messages.berjamy_title') }}</p>
                    <p style="font-size: 15px;">{{ __('messages.berjamy_country') }}</p>
                </div>
                <div class="column card">
                    <img src="{{ asset('assets/mrabet.png')}}" alt="{{ __('messages.mrabet_name') }}">
                    <p>{{ __('messages.mrabet_name') }}</p>
                    <p style="font-size: 15px;">{{ __('messages.mrabet_title') }}</p>
                    <p style="font-size: 15px;">{{ __('messages.mrabet_country') }}</p>
                </div>
                <div class="column card">
                    <img src="{{ asset('assets/mehdi.png')}}" alt="{{ __('messages.mehdi_name') }}<">
                    <p>{{ __('messages.mehdi_name') }}</p>
                    <p>{{ __('messages.mehdi_title') }}</p>
                    <p>{{ __('messages.mehdi_country') }}</p>
                </div>
                <div class="column card">
                    <img src="{{ asset('assets/zouhir.png')}}" alt="{{ __('messages.zouhir_name') }}<">
                    <p>{{ __('messages.zouhir_name') }}</p>
                    <p>{{ __('messages.zouhir_title') }}</p>
                    <p>{{ __('messages.zouhir_country') }}</p>
                </div>
                <div class="column card">
                    <img src="{{ asset('assets/iffach.png')}}" alt="{{ __('messages.iffach_name') }}">
                    <p>{{ __('messages.iffach_name') }}</p>
                    <p style="font-size: 15px;">{{ __('messages.iffach_title') }}</p>
                    <p style="font-size: 15px;">{{ __('messages.iffach_country') }}</p>
                </div>
                <div class="column card">
                    <img src="{{ asset('assets/benabdellah.png')}}" alt="{{ __('messages.benabdellah_name') }}">
                    <p>{{ __('messages.benabdellah_name') }}</p>
                    <p style="font-size: 15px;">{{ __('messages.benabdellah_title') }}</p>
                    <p style="font-size: 15px;">{{ __('messages.benabdellah_country') }}</p>
                </div>
                <div class="column card">
                    <img src="{{ asset('assets/chihi.png')}}" alt="{{ __('messages.chihi_name') }}">
                    <p>{{ __('messages.chihi_name') }}</p>
                    <p style="font-size: 15px;">{{ __('messages.chihi_title') }}</p>
                    <p style="font-size: 15px;">{{ __('messages.chihi_country') }}</p>
                </div>
                <div class="column card">
                    <img src="{{ asset('assets/vasiliki.png')}}" alt="{{ __('messages.vasiliki_name') }}">
                    <p>{{ __('messages.vasiliki_name') }}</p>
                    <p style="font-size: 15px;">{{ __('messages.vasiliki_title') }}</p>
                    <p style="font-size: 15px;">{{ __('messages.vasiliki_country') }}</p>
                </div>
                <div class="column card">
                    <img src="{{ asset('assets/meftah.png')}}" alt="{{ __('messages.meftah_name') }}">
                    <p>{{ __('messages.meftah_name') }}</p>
                    <p style="font-size: 15px;">{{ __('messages.meftah_title') }}</p>
                    <p style="font-size: 15px;">{{ __('messages.meftah_country') }}</p>
                </div>
                <div class="column card">
                    <img src="{{ asset('assets/bensaoud.png')}}" alt="{{ __('messages.bensaoud_name') }}">
                    <p>{{ __('messages.bensaoud_name') }}</p>
                    <p style="font-size: 15px;">{{ __('messages.bensaoud_title') }}</p>
                    <p style="font-size: 15px;">{{ __('messages.bensaoud_country') }}</p>
                </div>
                <div class="column card">
                    <img src="{{ asset('assets/emran.png')}}" alt="{{ __('messages.emran_name') }}">
                    <p>{{ __('messages.emran_name') }}</p>
                    <p style="font-size: 15px;">{{ __('messages.emran_title') }}</p>
                    <p style="font-size: 15px;">{{ __('messages.emran_country') }}</p>
                </div>
                <div class="column card">
                    <img src="{{ asset('assets/hmiddou.png')}}" alt="{{ __('messages.hmiddou_name') }}">
                    <p>{{ __('messages.hmiddou_name') }}</p>
                    <p>{{ __('messages.hmiddou_title') }}</p>
                    <p>{{ __('messages.hmiddou_country') }}</p>
                </div>



                <!--<div class="column card">
                    <img src="{{ asset('assets/haddiya.png')}}" alt="{{ __('messages.haddiya_name') }}">
                    <p>{{ __('messages.haddiya_name') }}</p>
                    <p style="font-size: 15px;">{{ __('messages.haddiya_title') }}</p>
                    <p style="font-size: 15px;">{{ __('messages.haddiya_country') }}</p>
                </div>-->
                <!--<div class="column card">
                    <img src="{{ asset('assets/gmira.png')}}" alt="{{ __('messages.gmira_name') }}">
                    <p>{{ __('messages.gmira_name') }}</p>
                    <p style="font-size: 15px;">{{ __('messages.gmira_title') }}</p>
                    <p style="font-size: 15px;">{{ __('messages.gmira_country') }}</p>
                </div>-->

                <div class="column card">
                    <img src="{{ asset('assets/tizaoui.png')}}" alt="{{ __('messages.tizaoui_name') }}<">
                    <p>{{ __('messages.tizaoui_name') }}</p>
                    <p>{{ __('messages.tizaoui_title') }}</p>
                    <p>{{ __('messages.tizaoui_country') }}</p>
                </div>
                <div class="column card">
                    <img src="{{ asset('assets/bougroun.png')}}" alt="{{ __('messages.bougroun_name') }}">
                    <p>{{ __('messages.bougroun_name') }}</p>
                    <p style="font-size: 15px;">{{ __('messages.bougroun_title') }}</p>
                    <p style="font-size: 15px;">{{ __('messages.bougroun_country') }}</p>
                </div>
                <div class="column card">
                    <img src="{{ asset('assets/elfarissi.png')}}" alt="{{ __('messages.elfarissi_name') }}">
                    <p>{{ __('messages.elfarissi_name') }}</p>
                    <p style="font-size: 15px;">{{ __('messages.elfarissi_title') }}</p>
                    <p style="font-size: 15px;">{{ __('messages.elfarissi_country') }}</p>
                </div>
                <div class="column card">
                    <img src="{{ asset('assets/berrich.png')}}" alt="{{ __('messages.berrich_name') }}">
                    <p>{{ __('messages.berrich_name') }}</p>
                    <p style="font-size: 15px;">{{ __('messages.berrich_title') }}</p>
                    <p style="font-size: 15px;">{{ __('messages.berrich_country') }}</p>
                </div>

                <div class="column card">
                    <img src="{{ asset('assets/laurent.png')}}" alt="{{ __('messages.laurent_name') }}">
                    <p>{{ __('messages.laurent_name') }}</p>
                    <p style="font-size: 15px;">{{ __('messages.laurent_title') }}</p>
                    <p style="font-size: 15px;">{{ __('messages.laurent_country') }}</p>
                </div>
                <div class="column card">
                    <img src="{{ asset('assets/wissal.png')}}" alt="{{ __('messages.wissal_name') }}">
                    <p>{{ __('messages.wissal_name') }}</p>
                    <p style="font-size: 15px;">{{ __('messages.wissal_title') }}</p>
                    <p style="font-size: 15px;">{{ __('messages.wissal_country') }}</p>
                </div>
                <div class="column card">
                    <img src="{{ asset('assets/thouraya.png')}}" alt="{{ __('messages.thouraya_name') }}">
                    <p>{{ __('messages.thouraya_name') }}</p>
                    <p style="font-size: 15px;">{{ __('messages.thouraya_title') }}</p>
                    <p style="font-size: 15px;">{{ __('messages.thouraya_country') }}</p>
                </div>
                <div class="column card">
                    <img src="{{ asset('assets/safae.png')}}" alt="{{ __('messages.safae_name') }}">
                    <p>{{ __('messages.safae_name') }}</p>
                    <p style="font-size: 15px;">{{ __('messages.safae_title') }}</p>
                    <p style="font-size: 15px;">{{ __('messages.safae_country') }}</p>
                </div>
                <div class="column card">
                    <img src="{{ asset('assets/benrbia.png')}}" alt="{{ __('messages.benrbia_name') }}">
                    <p>{{ __('messages.benrbia_name') }}</p>
                    <p style="font-size: 15px;">{{ __('messages.benrbia_title') }}</p>
                    <p style="font-size: 15px;">{{ __('messages.benrbia_country') }}</p>
                </div>
                <div class="column card">
                    <img src="{{ asset('assets/rahmoune.png')}}" alt="{{ __('messages.rahmoune_name') }}">
                    <p>{{ __('messages.rahmoune_name') }}</p>
                    <p style="font-size: 15px;">{{ __('messages.rahmoune_title') }}</p>
                    <p style="font-size: 15px;">{{ __('messages.rahmoune_country') }}</p>
                </div>
                <!--
                <div class="column card">
                    <img src="{{ asset('assets/elmahi.png')}}" alt="{{ __('messages.elmahi_name') }}">
                    <p>{{ __('messages.elmahi_name') }}</p>
                    <p style="font-size: 15px;">{{ __('messages.elmahi_title') }}</p>
                    <p style="font-size: 15px;">{{ __('messages.elmahi_country') }}</p>
                </div>-->
                <div class="column card">
                    <img src="{{ asset('assets/amensou.png')}}" alt="{{ __('messages.amensou_name') }}">
                    <p>{{ __('messages.amensou_name') }}</p>
                    <p style="font-size: 15px;">{{ __('messages.amensou_title') }}</p>
                    <p style="font-size: 15px;">{{ __('messages.amensou_country') }}</p>
                </div>
                <div class="column card">
                    <img src="{{ asset('assets/picture.png')}}" alt="{{ __('messages.bensghir_name') }}">
                    <p>{{ __('messages.bensghir_name') }}</p>
                    <p style="font-size: 15px;">{{ __('messages.bensghir_title') }}</p>
                    <p style="font-size: 15px;">{{ __('messages.bensghir_country') }}</p>
                </div>
                <!--
                <div class="column card">
                    <img src="{{ asset('assets/picture.png')}}" alt="{{ __('messages.daoudi_name') }}">
                    <p>{{ __('messages.daoudi_name') }}</p>
                    <p style="font-size: 15px;">{{ __('messages.daoudi_title') }}</p>
                    <p style="font-size: 15px;">{{ __('messages.daoudi_country') }}</p>
                </div>
-->
                <div class="column card">
                    <img src="{{ asset('assets/hdadi.png')}}" alt="{{ __('messages.hdadi_name') }}">
                    <p>{{ __('messages.hdadi_name') }}</p>
                    <p style="font-size: 15px;">{{ __('messages.hdadi_title') }}</p>
                    <p style="font-size: 15px;">{{ __('messages.hdadi_country') }}</p>
                </div>
                <div class="column card">
                    <img src="{{ asset('assets/belkasmi.png')}}" alt="{{ __('messages.belkasmi_name') }}">
                    <p>{{ __('messages.belkasmi_name') }}</p>
                    <p style="font-size: 15px;">{{ __('messages.belkasmi_title') }}</p>
                    <p style="font-size: 15px;">{{ __('messages.belkasmi_country') }}</p>
                </div>
                <div class="column card">
                    <img src="{{ asset('assets/saber.png')}}" alt="{{ __('messages.saber_name') }}">
                    <p>{{ __('messages.saber_name') }}</p>
                    <p style="font-size: 15px;">{{ __('messages.saber_title') }}</p>
                    <p style="font-size: 15px;">{{ __('messages.saber_country') }}</p>
                </div>
                <div class="column card">
                    <img src="{{ asset('assets/ganbour.png')}}" alt="{{ __('messages.ganbour_name') }}">
                    <p>{{ __('messages.ganbour_name') }}</p>
                    <p style="font-size: 15px;">{{ __('messages.ganbour_title') }}</p>
                    <p style="font-size: 15px;">{{ __('messages.ganbour_country') }}</p>
                </div>
                <div class="column card">
                    <img src="{{ asset('assets/emharraf.png')}}" alt="{{ __('messages.emharraf_name') }}">
                    <p>{{ __('messages.emharraf_name') }}</p>
                    <p style="font-size: 15px;">{{ __('messages.emharraf_title') }}</p>
                    <p style="font-size: 15px;">{{ __('messages.emharraf_country') }}</p>
                </div>
                <div class="column card">
                    <img src="{{ asset('assets/badaoui.png')}}" alt="{{ __('messages.badaoui_name') }}">
                    <p>{{ __('messages.badaoui_name') }}</p>
                    <p style="font-size: 15px;">{{ __('messages.badaoui_title') }}</p>
                    <p style="font-size: 15px;">{{ __('messages.badaoui_country') }}</p>
                </div>
                <div class="column card">
                    <img src="{{ asset('assets/baddou.png')}}" alt="{{ __('messages.baddou_name') }}">
                    <p>{{ __('messages.baddou_name') }}</p>
                    <p style="font-size: 15px;">{{ __('messages.baddou_title') }}</p>
                    <p style="font-size: 15px;">{{ __('messages.baddou_country') }}</p>
                </div>
                <div class="column card">
                    <img src="{{ asset('assets/hanae.png')}}" alt="{{ __('messages.hanae_name') }}">
                    <p>{{ __('messages.hanae_name') }}</p>
                    <p style="font-size: 15px;">{{ __('messages.hanae_title') }}</p>
                    <p style="font-size: 15px;">{{ __('messages.hanae_country') }}</p>
                </div>
                <div class="column card">
                    <img src="{{ asset('assets/kaddari.png')}}" alt="{{ __('messages.kaddari_name') }}">
                    <p>{{ __('messages.kaddari_name') }}</p>
                    <p style="font-size: 15px;">{{ __('messages.kaddari_title') }}</p>
                    <p style="font-size: 15px;">{{ __('messages.kaddari_country') }}</p>
                </div>
                <div class="column card">
                    <img src="{{ asset('assets/melhaoui.png')}}" alt="{{ __('messages.melhaoui_name') }}">
                    <p>{{ __('messages.melhaoui_name') }}</p>
                    <p style="font-size: 15px;">{{ __('messages.melhaoui_title') }}</p>
                    <p style="font-size: 15px;">{{ __('messages.melhaoui_country') }}</p>
                </div>
                <div class="column card">
                    <img src="{{ asset('assets/aissaoui.png')}}" alt="{{ __('messages.aissaoui_name') }}">
                    <p>{{ __('messages.aissaoui_name') }}</p>
                    <p style="font-size: 15px;">{{ __('messages.aissaoui_title') }}</p>
                    <p style="font-size: 15px;">{{ __('messages.aissaoui_country') }}</p>
                </div>
                <div class="column card">
                    <img src="{{ asset('assets/mazouz.png')}}" alt="{{ __('messages.mazouz_name') }}">
                    <p>{{ __('messages.mazouz_name') }}</p>
                    <p style="font-size: 15px;">{{ __('messages.mazouz_title') }}</p>
                    <p style="font-size: 15px;">{{ __('messages.mazouz_country') }}</p>
                </div>
                <div class="column card">
                    <img src="{{ asset('assets/slimani.png')}}" alt="{{ __('messages.slimani_name') }}">
                    <p>{{ __('messages.slimani_name') }}</p>
                    <p style="font-size: 15px;">{{ __('messages.slimani_title') }}</p>
                    <p style="font-size: 15px;">{{ __('messages.slimani_country') }}</p>
                </div>
                <!--<div class="column card">
                    <img src="{{ asset('assets/kasmi.png')}}" alt="{{ __('messages.kasmi_name') }}">
                    <p>{{ __('messages.kasmi_name') }}</p>
                    <p style="font-size: 15px;">{{ __('messages.kasmi_title') }}</p>
                    <p style="font-size: 15px;">{{ __('messages.kasmi_country') }}</p>
                </div>-->

                <!--<div class="column card">
                    <img src="{{ asset('assets/jamoula.png')}}" alt="{{ __('messages.jamoula_name') }}">
                    <p>{{ __('messages.jamoula_name') }}</p>
                    <p style="font-size: 15px;">{{ __('messages.jamoula_title') }}</p>
                    <p style="font-size: 15px;">{{ __('messages.jamoula_country') }}</p>
                </div>-->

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

