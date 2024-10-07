<?php
// Check if the language is set in the URL, session, or cookie
if (isset($_GET['lang'])) {
    $language = $_GET['lang'];
    $_SESSION['lang'] = $language;  // Update session
    setcookie('lang', $language, time() + (86400 * 30), "/");  // Update cookie (30 days)
} elseif (isset($_SESSION['lang'])) {
    $language = $_SESSION['lang'];
} elseif (isset($_COOKIE['lang'])) {
    $language = $_COOKIE['lang'];
} else {
    $language = 'fr';  // Default language is French
}

// Include language files based on the selected language
if ($language == 'en') {
    include '../lang/en.php';
} else {
    include '../lang/fr.php';
}
?>
<header id="header_one">
  <nav class="navbar navbar-expand-lg milk_bg_lux bg-text-white">
    <div class="container">
      <a class="navbar-brand" href="accueil.php"><img style="margin-bottom: 25px" src="../assets/seaia.png" alt="logo AI"></a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavDropdown" aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="navbar header_head">
        <div class="festival_infos">
          <p>
            <span><i style="color: #137dc7;" class="fa-solid fa-calendar-days"></i> <span class="text-white i_place_time"><?php echo $lang['november_dates']; ?></span></span><br>
            <span><i style="color: #137dc7;" class="fa-solid fa-location-dot"></i> <span class="text-white i_place_time"><?php echo $lang['location']; ?></span></span>
          </p>
        </div>
        <div class="header_btn"><a class="btn btn-danger btn-override" href="sponsor.php"><?php echo $lang['become_exhibitor']; ?></a></div>

        <div class="collapse navbar-collapse" style="justify-content: center;" id="navbarNavDropdown">
          <ul class="navbar-nav">
            <li class="nav-item dropdown">
              <a class="nav-link" href="accueil.php"><?php echo $lang['home']; ?></a>
            </li>
            <li class="nav-item dropdown">
              <a class="nav-link" href="inscription.php"><?php echo $lang['register']; ?></a>
            </li>
            <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                <?php echo $lang['program']; ?>
              </a>
              <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="sessions.php"><?php echo $lang['sessions_head']; ?></a></li>
                <li><a class="dropdown-item" href="intervenants.php"><?php echo $lang['speakers_head']; ?></a></li>
              </ul>
            </li>
            <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                <?php echo $lang['saeia']; ?>
              </a>
              <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="organisateurs.php"><?php echo $lang['organizers_head']; ?></a></li>
                <li><a class="dropdown-item" href="partenaires.php"><?php echo $lang['partners']; ?></a></li>
              </ul>
            </li>
            <li class="nav-item dropdown">
              <a class="nav-link" href="comites.php"><?php echo $lang['committees']; ?></a>
            </li>
            <li class="nav-item dropdown">
              <a class="nav-link" href="concours.php"><?php echo $lang['awards']; ?></a>
            </li>
            <li class="nav-item dropdown">
              <a class="nav-link" href="manifeste.php"><?php echo $lang['manifesto']; ?></a>
            </li>
          </ul>
          <!-- Language switcher -->
          <div class="language-switch ms-auto">
            <a href="?lang=<?php echo $language == 'fr' ? 'en' : 'fr'; ?>"
               style="background-color: #137dc7; border-radius: 15px; padding: 5px; color: white;">
                <?php echo $language == 'fr' ? 'En' : 'Fr'; ?>
            </a>
          </div>
        </div>
      </div>
    </div>
  </nav>
</header>
