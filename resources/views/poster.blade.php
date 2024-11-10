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
            <h1>{{ __('messages.title_poster_session') }}</h1>
        </div>
    </div>

    <section>
        <div class="ai-world-section">
            <div class="left-content">
                <p>{{ __('messages.poster_session') }}</p>
                <p>{{ __('messages.posters_may_show') }}</p>
                <ul>
                    <li>{!! __('messages.machine_learning') !!}</li>
                    <li>{!! __('messages.nlp') !!}</li>
                    <li>{!! __('messages.computer_vision') !!}</li>
                    <li>{!! __('messages.intelligent_robots') !!}</li>
                    <li>{!! __('messages.multi_agent_systems') !!}</li>
                    <li>{!! __('messages.ethics_of_ai') !!}</li>
                    <li>{!! __('messages.governance_of_ai') !!}</li>
                </ul>
                <p>{{ __('messages.encouraged_case_studies') }}</p>
                <p>{!! __('messages.submit_poster') !!}</p>
                <p>{{ __('messages.all_proposals_reviewed') }}</p>
            </div>
            <div class="right-content">
                <h3>{{ __('messages.schedule_heading') }}</h3>
                <table class="table table-hover" style="text-align: left;">
                    <tbody>
                    <tr>
                        <td>{!! __('messages.call_launch') !!}</td>
                        <td>{!! __('messages.call_launch_date') !!}</td>
                    </tr>
                    <tr>
                        <td>{!! __('messages.submission_deadline') !!}</td>
                        <td><strike>{!! __('messages.submission_deadline_date') !!}</strike> <br/> {!! __('messages.submission_new_deadline_date') !!}</td>
                    </tr>
                    <tr>
                        <td>{!! __('messages.response_authors') !!}</td>
                        <td>{!! __('messages.response_authors_date') !!}</td>
                    </tr>
                    <tr>
                        <td>{!! __('messages.sae_ia') !!}</td>
                        <td>{!! __('messages.sae_ia_date') !!}</td>
                    </tr>
                    </tbody>
                </table>
                <h3>{{ __('messages.fees_heading') }}</h3>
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
                    <!--
                    <tr>
                        <td><span style="color: #0b5394;">{{ __('messages.pass_vip') }}</span></td>
                        <td><span style="color: #0b5394;">{{ __('messages.pass_vip_price') }}</span></td>
                    </tr>
-->
                    </tbody>
                </table>
                <a href="/inscription" style="color: #4a7ba8;">{{ __('messages.learn_more2') }}</a>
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

