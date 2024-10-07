<?php
session_start();
// Check if the language is set in the session or cookie
if (isset($_GET['lang'])) {  // Check for ?lang= in the URL
    $language = $_GET['lang'];
    $_SESSION['lang'] = $language;  // Update session
    setcookie('lang', $language, time() + (86400 * 30), "/");  // Update cookie
} elseif (isset($_SESSION['lang'])) {
    $language = $_SESSION['lang'];
} elseif (isset($_COOKIE['lang'])) {
    $language = $_COOKIE['lang'];
} else {
    $language = 'fr';  // Default language
}

// Include language files based on the selected language
if ($language == 'en') {
    include '../lang/en.php';
} else {
    include '../lang/fr.php';
}
include '../partials/header.php';
?>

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
        <script src="../js/script.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/js/bootstrap.min.js" integrity="sha512-ykZ1QQr0Jy/4ZkvKuqWn4iF3lqPZyij9iRv6sGqLRdTPkY69YX6+7wvVGmsdBbiIfN/8OdsI7HABjvEok6ZopQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
        <link rel="stylesheet" href="../css/accueil.css">
    </head>
<body>
   

    <!-- Video Background with Hero Content -->
    <div class="video-background">
        <!-- Video -->
        <video id="myVideo" width="100%" autoplay loop muted>
            <source src="../videos/SeaIA2.mp4" type="video/mp4" />
        </video>

        <!-- Hero Content -->
        <div class="hero-overlay"></div>
        <div class="hero-content">
            <h1><?php echo $lang['title']; ?></h1>
            <p><?php echo $lang['description']; ?></p>
            <button class="learn-more-btn" onclick="location.href='aPropos.php'"><?php echo $lang['learn_more']; ?></button>
        </div>
    </div>

    <!-- Statistics Section -->
    <section class="statistics">
        <div class="stat">
            <span>400+</span>
            <?php echo $lang['experts']; ?>
        </div>
        <div class="stat">
            <span>20+</span>
            <?php echo $lang['sessions']; ?>
        </div>
        <div class="stat">
            <span>100+</span>
            <?php echo $lang['speakers']; ?>
        </div>
    </section>

    <!-- AI World Section -->
    <section class="ai-world-section">
        <div class="left-content">
            <img src="../assets/bckgrd.jpg" alt="AI World Event">
        </div>
        <div class="right-content">
            <h2><?php echo $lang['ai_without_borders']; ?></h2>
            <p><?php echo $lang['ai_intro']; ?></p>
            <p><?php echo $lang['ai_ethics']; ?></p>
            <p><?php echo $lang['ai_future']; ?></p>
            <a href="aPropos.php"><button class="cta-button"><?php echo $lang['learn_more']; ?></button></a>
        </div>
    </section>

    <div class="line-separator"></div>

    <!-- Why Oriental Section -->
    <section class="ai-world-section">
        <div class="left-content">
            <h2><?php echo $lang['why_oriental']; ?></h2>
            <p><?php echo $lang['strategic_position']; ?></p>
            <p><?php echo $lang['cultural_richness']; ?></p>
            <p><?php echo $lang['human_potential']; ?></p>
        </div>
        <div class="right-content">
            <img src="../assets/oriental.jpg" alt="l'Oriental Marocain">
        </div>
    </section>

    <!-- Organizers Section -->
    <section class="ai-world-section">
        <div>
            <h2 style="text-align: center;"><?php echo $lang['organizers']; ?></h2>
            <div class="row">
                <div class="column">
                    <a href="https://www.ump.ma/" style="margin: 20px;">
                        <img src="../assets/umpLogo.png" alt="UMP" style="width: 120px;" />
                    </a>
                </div>
                <div class="column">
                    <a href="https://conseilregionoriental.ma/" style="margin: 20px;">
                        <img src="../assets/oriental1.png" alt="Région de l'oriental" style="width: 150px;" />
                    </a>
                </div>
                <div class="column">
                    <a href="https://www.annalindhfoundation.org/fr" style="margin: 20px;">
                        <img src="../assets/Anna-Lindh-Foundation1.png" alt="Anna Lindh Foundation" style="width: 180px;" />
                    </a>
                </div>
                <div class="column">
                    <a href="https://mia.ump.ma/" style="margin: 20px;">
                        <img src="../assets/miaLogo.png" alt="Mia" style="width: 110px;" />
                    </a>
                </div>
                <div class="column">
                    <a href="https://institut-europia.eu/" style="margin: 20px;">
                        <img src="../assets/europIA1.png" alt="EuropIA" style="width: 170px;" />
                    </a>
                </div>
            </div>
        </div>
    </section>
    <div class="line-separator"></div>
    <section class="ai-world-section">
    <div class="left-content">
        <h2><?php echo $lang['ai_world_section_title']; ?></h2>
        <p><?php echo $lang['ai_world_section_p1']; ?></p>
        <p><?php echo $lang['ai_world_section_p2']; ?></p>
    </div>
    <div class="right-content">
        <img src="<?php echo $lang['sara_img']; ?>" alt="Sara">
    </div>
</section>
    <!-- Footer -->
    <?php include "../partials/footer.php"; ?>
    
</body>
</html>
