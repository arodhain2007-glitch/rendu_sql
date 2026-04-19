<?php
session_start();
if (!isset($_SESSION['user_id'])) { header("Location: connexion.php"); exit; }
?>
<h1>Bienvenue, <?php echo htmlspecialchars($_SESSION['email']); ?> !</h1>
<p>Ceci est ton espace sécurisé.</p>
<a href="logout.php">Se déconnecter</a>
