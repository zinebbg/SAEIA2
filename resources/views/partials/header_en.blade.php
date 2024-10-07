<header id="header_one">
    <nav class="navbar navbar-expand-lg milk_bg_lux bg-text-white">
        <div class="container">
            <a class="navbar-brand" href="accueil_en.php"><img src="../../assets/seaia.png" alt="AI logo"></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavDropdown" aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="navbar header_head">
                <div class="festival_infos">
                    <div>
                        <p>
                            <span><i style="color: #137dc7;" class="fa-solid fa-calendar-days"></i> <span class="text-white i_place_time">November 28-29, 2024</span></span><br>
                            <span><i style="color: #137dc7;" class="fa-solid fa-location-dot"></i> <span class="text-white i_place_time">MIA, Oujda</span></span>
                        </p>
                    </div>
                    <div class="header_btn"><a class="btn btn-danger btn-override" href="sponsor_en.php">Become an exhibitor</a></div>
                </div>
                
                <div class="collapse navbar-collapse" style="justify-content: center;" id="navbarNavDropdown">
                    <ul class="navbar-nav">
                        <li class="nav-item dropdown">
                            <a class="nav-link" href="accueil_en.php" role="button">
                                Home
                            </a>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link" href="inscription_en.php" role="button">
                                Register
                            </a>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                Program
                            </a>
                            <ul class="dropdown-menu" id="menu_2">
                                <li><a class="dropdown-item" href="sessions_en.php">Sessions</a></li>
                                <li><a class="dropdown-item" href="intervenants_en.php">Speakers</a></li>
                            </ul>
                        </li>
                        
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                SAE'IA
                            </a>
                            <ul class="dropdown-menu" id="menu_2">
                                <li><a class="dropdown-item" href="organisateurs_en.php">Organizers</a></li>
                                <li><a class="dropdown-item" href="partenaires_en.php">Partners</a></li>
                            </ul>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link" href="comites_en.php" role="button">
                                Committees
                            </a>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link" href="concours_en.php" role="button">
                                YS Awards
                            </a>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link" href="manifeste_en.php" role="button">
                                Manifesto
                            </a>
                        </li>
                        <div class="language-switch ms-auto">
                        <button id="langSwitch" style="background-color: #137dc7; border-radius: 15px; padding: 5px; color: white;" onclick="switchLanguage('en')">
                            <span id="switchLabel">Francais</span>
                        </button>
                    </div>
                        <li class="nav-item mobile_nav">
                            <a class="btn btn-danger btn-override" href="#">Become an exhibitor</a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>
</header>
<script>
function switchLanguage(current) {
    var label = document.getElementById('switchLabel');

    if (current === 'fr') {
        label.textContent = 'English';
        // Logique pour passer à la langue anglaise (redirection ou mise à jour de la page)
        window.location.href = "../en/accueil_en.php";
    } else {
        label.textContent = 'Français';
        // Logique pour passer à la langue française
        window.location.href = "../fr/accueil.php";
    }
}
</script>