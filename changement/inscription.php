<?php 
require 'db.php'; 

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $pseudo = trim($_POST['pseudo']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (!empty($pseudo) && !empty($email) && !empty($password)) {
        $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
        try {
            $stmt = $pdo->prepare("INSERT INTO utilisateur (pseudo, email, mot_de_passe) VALUES (?, ?, ?)");
            $stmt->execute([$pseudo, $email, $hashedPassword]);
            header("Location: connexion.php?success=1");
            exit;
        } catch (Exception $e) {
            $message = "Erreur réelle : " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>CineCards - Inscription</title>
    <link rel="stylesheet" href="style.css"> <style>
        body { background: #0b0b0b; color: white; font-family: Arial; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .auth-card { background: #1a1a1a; padding: 40px; border-radius: 15px; border: 1px solid #e50914; width: 350px; box-shadow: 0 0 20px rgba(229, 9, 20, 0.2); }
        h1 { color: #e50914; text-align: center; margin-bottom: 30px; }
        input { width: 100%; padding: 12px; margin: 10px 0; background: #222; border: 1px solid #444; color: white; border-radius: 5px; box-sizing: border-box; }
        button { width: 100%; padding: 12px; background: #e50914; border: none; color: white; font-weight: bold; border-radius: 5px; cursor: pointer; margin-top: 10px; }
        a { color: #888; text-decoration: none; font-size: 0.9em; display: block; text-align: center; margin-top: 15px; }
    </style>
</head>
<body>
    <div class="auth-card">
        <h1>Cine<span>Cards</span></h1>
        <?php if(isset($message)) echo "<p style='color:red'>$message</p>"; ?>
        <form method="POST">
            <input type="text" name="pseudo" placeholder="Ton Pseudo" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Mot de passe" required>
            <button type="submit">Créer mon compte</button>
        </form>
        <a href="connexion.php">Déjà membre ? Se connecter</a>
    </div>
</body>
</html>