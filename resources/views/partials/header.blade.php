
<header id="header_one">
  <nav class="navbar navbar-expand-lg milk_bg_lux bg-text-white">
    <div class="container">
      <a class="navbar-brand" href="/"><img src="{{ asset('assets/seaia.png') }}" alt="logo AI"></a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavDropdown" aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="navbar header_head">
        <div class="festival_infos">
          <p>
            <span><i style="color: #137dc7;" class="fa-solid fa-calendar-days"></i> <span class="text-white i_place_time">{{ __('messages.november_dates') }}</span></span><br>
            <span class="place-text-mobile">
        <i style="color: #137dc7;" class="fa-solid fa-location-dot"></i> <span class="text-white i_place_time">{!! __('messages.mobile_location') !!}</span>
    </span>
    
    <!-- Desktop version of the location text -->
    <span class="place-text-desktop">
        <i style="color: #137dc7;" class="fa-solid fa-location-dot"></i> <span class="text-white i_place_time">{!! __('messages.desktop_location') !!}</span>
    </span>          </p>
        </div>
        <div class="header_btn"><a class="btn btn-danger btn-override" href="/sponsor">{{ __('messages.become_exhibitor') }}</a></div>

        <div class="collapse navbar-collapse" style="justify-content: center;" id="navbarNavDropdown">
          <ul class="navbar-nav">
            <li class="nav-item dropdown">
              <a class="nav-link" href="/">{{ __('messages.home') }}</a>
            </li>
            <li class="navbar-nav">
              <!--<a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                  {{ __('messages.register') }}
              </a>
              <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="/inscription">{{ __('messages.participant_head') }}</a></li>
                <li><a class="dropdown-item" href="/conferencier">{{ __('messages.speaker_head') }}</a></li>
              </ul>-->
              <a class="nav-link" href="/inscription"> {{ __('messages.register') }}</a>
            </li>
            <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                  {{ __('messages.program') }}
              </a>
              <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="/sessions">{{ __('messages.sessions_head') }}</a></li>
                <li><a class="dropdown-item" href="/intervenants">{{ __('messages.speakers_head') }}</a></li>
                <li><a class="dropdown-item" href="{{ asset('assets/programme.pdf')}}">{{ __('messages.programPDF') }}</a></li>
             
              </ul>
            </li>
            <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                  {{ __('messages.saeia') }}
              </a>
              <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="/organisateurs">{{ __('messages.organizers_head') }}</a></li>
                <li><a class="dropdown-item" href="/partenaires">{{ __('messages.partners') }}</a></li>
              </ul>
            </li>
            <li class="nav-item dropdown">
              <a class="nav-link" href="/comites">{{ __('messages.committees') }}</a>
            </li>
            <li class="nav-item dropdown">
              <a class="nav-link" href="/concours">{{ __('messages.awards') }}</a>
            </li>
            <li class="nav-item dropdown">
              <a class="nav-link" href="/manifeste">{{ __('messages.manifesto') }}</a>
            </li>
          </ul>
          <!-- Language switcher -->
            <div class="language-switch ms-auto">
                <a href="#" id="lang-switch" style="background-color: #137dc7; border-radius: 15px; padding: 5px; color: white;">
                    {{ app()->getLocale() == 'fr' ? 'En' : 'Fr' }}
                </a>
            </div>

            <script>
                document.getElementById('lang-switch').addEventListener('click', function(event) {
                    event.preventDefault(); // Prevent the default link behavior

                    // Get current language and determine new language
                    const currentLang = '{{ app()->getLocale() }}';
                    const newLang = currentLang === 'fr' ? 'en' : 'fr';

                    // Set the cookie
                    document.cookie = `lang=${newLang}; path=/; max-age=31536000`; // Expires in 1 year

                    // Optionally, reload the page or redirect to apply the change
                    location.reload(); // Reloads the page to apply the new language
                });
            </script>
        </div>
      </div>
    </div>
  </nav>
</header>
