<footer>
    <div class="footer-container">
        <div class="footer-top">
            <div class="footer-top-left">
                <img src="{{ asset('assets/seaia.png') }}" alt="SAE'IA Logo" class="footer-logo">
                <p class="footer-subtitle">{{ __('messages.footer_title') }}</p>
            </div>
            <div class="footer-top-right">
                <p class="footer-paragraph">{{ __('messages.footer_paragraph') }}</p>
            </div>
        </div>

        <div class="footer-section">
            <h5>{{ __('messages.footer_events_title') }}</h5>
            <ul>
                <li><a href="https://www.worldaicannes.com/">{{ __('messages.ai_event_business') }}</a></li>
                <li><a href="https://aiforgood.itu.int/">{{ __('messages.ai_for_good') }}</a></li>
                <li><a href="https://mia.ump.ma/miathon02/">{{ __('messages.miathon') }}</a></li>
            </ul>
        </div>

        <div class="footer-section">
            <h5>{{ __('messages.footer_organizers_title') }}</h5>
            <ul>
                <li><a href="https://www.ump.ma/">{{ __('messages.ump') }}</a></li>
                <li><a href="https://conseilregionoriental.ma/">{{ __('messages.oriental_region') }}</a></li>
                <li><a href="https://www.annalindhfoundation.org/fr">{{ __('messages.anna_lindh_foundation') }}</a></li>
                <li><a href="#!">{{ __('messages.afriqai') }}</a></li>
                <li><a href="https://institut-europia.eu/">{{ __('messages.europia') }}</a></li>
                <li><a href="https://mia.ump.ma/">{{ __('messages.mia') }}</a></li>
            </ul>
        </div>

        <div class="footer-section">
            <h5>{{ __('messages.footer_downloads_title') }}</h5>
            <ul>
                <li><a href="{{ asset('assets/programme.pdf')}}">{{ __('messages.program') }}</a></li>
                <li><a href="#">{{ __('messages.brochure') }}</a></li>
                <li><a href="#">{{ __('messages.participants_guide') }}</a></li>
            </ul>
        </div>

        <div class="footer-section">
            <h5>{{ __('messages.footer_documents_title') }}</h5>
            <ul>
                <li><a href="https://unesdoc.unesco.org/ark:/48223/pf0000381137_fre">{{ __('messages.ai_ethics_recommendation') }}</a></li>
                <li><a href="https://www.un.org/sites/un2.un.org/files/governing_ai_for_humanity_final_report_en.pdf">{{ __('messages.governing_ai') }}</a></li>
                <li><a href="https://unesdoc.unesco.org/ark:/48223/pf0000389728?posInSet=2&queryId=af8adc5d-c1f9-48e5-8f67-b10451df2dc6">{{ __('messages.morocco_ai_report') }}</a></li>
            </ul>
        </div>
    </div>

    <div class="social-container">
        <div class="social-icons">
            <a href="https://www.facebook.com/people/Symposium-Africo-Europ%C3%A9en-de-la-gouvernance-responsable-de-lIA/61568239290814/" target="_blank" aria-label="Facebook">
                <img src="{{ asset('assets/facebook.png') }}" alt="Facebook">
            </a>
            <a href="https://www.youtube.com/@miaumpo" target="_blank" aria-label="YouTube">
                <img src="{{ asset('assets/youtube.png') }}" alt="YouTube">
            </a>
            <a href="https://www.linkedin.com/in/mia-ump-maroc/" target="_blank" aria-label="LinkedIn">
                <img src="{{ asset('assets/linkedin.png') }}" alt="LinkedIn">
            </a>
            <a href="mailto:saeintelligenceartificielle@gmail.com">
                <img style="width: 25px; height: 25px;" src="{{ asset('assets/gmail.png') }}" alt="saeintelligenceartificielle@gmail.com">
            </a>
        </div>
    </div>
</footer>
