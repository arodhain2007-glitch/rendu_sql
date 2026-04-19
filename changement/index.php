<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>site de dingue</title>
    <link rel="stylesheet" href="style.css">
    <?php session_start(); ?>
</head>
<body>
    <header>
        <div class="logo">Cine<span>Cards</span></div>
        <nav class="main-nav">
            <a href="collection.html">Ma Collection</a>
            <a href="boosters.html">Boosters</a>
            <a href="top-films.html">Meilleurs Films</a>
        </nav>
        <div class="header-right">
            <button id="menu-btn" class="menu-trigger">☰ Menu</button>
            
            <?php 
                // On vérifie si l'utilisateur est connecté
                if (isset($_SESSION['user_id'])) { 
                // S'il est connecté, on affiche son Pseudo qui mène à son Profil
                echo '<a href="profil.php" style="color: #e50914;">👤 ' . htmlspecialchars($_SESSION['pseudo']) . '</a>';
            } else {
                // S'il n'est pas connecté, on laisse le bouton Connexion classique
                echo '<a href="connexion.php" class="btn-login">Connexion</a>';
            }
            ?>
        </div>
    </header>

    <aside id="side-menu" class="side-menu">
        <button id="close-menu" class="close-btn">&times;</button>
        <div class="menu-content">
            <h2 style="color: var(--primary); margin-bottom: 20px;">Navigation</h2>
            <a href="index.html"> Accueil</a>
            <a href="collection.html"> Ma Collection</a>
            <a href="boosters.html"> Boosters</a>
            <a href="top-films.html"> Meilleurs Films</a>
            <hr style="border: 1px solid #333; margin: 20px 0;">
            <button id="theme-toggle" class="btn-secondary" style="width: 100%;">Mode Confort</button>
        </div>
    </aside>

    <main>
        <section class="hero-banner">
            <div class="hero-content">
                <h1>COLLECTIONNE LES LÉGENDES</h1>
                <p>Débloque des cartes exclusives de tes films et séries préférés.</p>
                <div class="hero-btns">
                    <a href="boosters.html" class="btn-main">Ouvrir un Booster</a>
                    <a href="collection.html" class="btn-secondary">Voir ma collection</a>
                </div>
            </div>
        </section>
    </main>
    <script src="script.js"></script>
</body>
</html>