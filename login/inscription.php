<?php 
require 'db.php'; 

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (!empty($email) && !empty($password)) {
        // Hachage sécurisé 
        $hashedPassword = password_hash($password, PASSWORD_BCRYPT);

        try {
            $stmt = $pdo->prepare("INSERT INTO utilisateur (email, mot_de_passe) VALUES (?, ?)");
            $stmt->execute([$email, $hashedPassword]);
            $message = "Compte créé avec succès ! <a href='connexion.php'>Connectez-vous ici</a>";
        } catch (Exception $e) {
            $message = "Erreur : Cet email est déjà utilisé.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Inscription</title>
</head>
<body>
    <h1>Créer un compte</h1>
    <?php if(isset($message)) echo "<p>$message</p>"; ?>
    <form method="POST" action="">
        <label>Email :</label>
        <input type="email" name="email" required><br>
        <label>Mot de passe :</label>
        <input type="password" name="password" required><br>
        <button type="submit">S'inscrire</button>
    </form>
    <p>Déjà membre ? <a href="connexion.php">Se connecter</a></p>
</body>
</html>