<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id'])) { header("Location: connexion.php"); exit; }

$user_id = $_SESSION['user_id'];
$message = "";

// Action : Modifier le profil
if (isset($_POST['update'])) {
    $new_pseudo = trim($_POST['pseudo']);
    $new_password = $_POST['password'];

    if (!empty($new_pseudo)) {
        $stmt = $pdo->prepare("UPDATE utilisateur SET pseudo = ? WHERE id = ?");
        $stmt->execute([$new_pseudo, $user_id]);
        $_SESSION['pseudo'] = $new_pseudo;
        $message = "Pseudo mis à jour !";
    }

    if (!empty($new_password)) {
        $hashed = password_hash($new_password, PASSWORD_BCRYPT);
        $stmt = $pdo->prepare("UPDATE utilisateur SET mot_de_passe = ? WHERE id = ?");
        $stmt->execute([$hashed, $user_id]);
        $message = "Mot de passe mis à jour !";
    }
}

// Action : Supprimer le compte
if (isset($_POST['delete_account'])) {
    $stmt = $pdo->prepare("DELETE FROM utilisateur WHERE id = ?");
    $stmt->execute([$user_id]);
    session_destroy();
    header("Location: inscription.php?deleted=1");
    exit;
}
?>
<?php

if (!isset($_SESSION['user_id'])) { header("Location: connexion.php"); exit; }
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mon Profil - CineCards</title>
    <style>
        body { background: #0b0b0b; color: white; font-family: Arial; padding: 50px; text-align: center; }
        .profile-container { max-width: 400px; margin: auto; background: #1a1a1a; padding: 30px; border-radius: 15px; }
        input { width: 100%; padding: 10px; margin: 10px 0; background: #222; border: 1px solid #444; color: white; }
        .btn-save { background: #e50914; color: white; border: none; padding: 10px 20px; cursor: pointer; width: 100%; }
        .btn-delete { background: none; color: #666; border: 1px solid #666; margin-top: 30px; cursor: pointer; font-size: 0.8em; }
        .btn-delete:hover { color: #e50914; border-color: #e50914; }
    </style>
</head>
<body>
    <div class="profile-container">
        <h1>Bienvenue, <?php echo htmlspecialchars($_SESSION['pseudo']); ?> !</h1>
        <h1>Mon Profil</h1>
        <p>Email : <?php echo $_SESSION['email']; ?></p>
        
        <form method="POST">
            <label>Nouveau Pseudo :</label>
            <input type="text" name="pseudo" value="<?php echo $_SESSION['pseudo']; ?>">
            
            <label>Nouveau Mot de passe :</label>
            <input type="password" name="password" placeholder="Laisser vide si inchangé">
            
            <button type="submit" name="update" class="btn-save">Enregistrer les modifications</button>
        </form>
        <a href="logout.php">Se déconnecter</a>
        <form method="POST" onsubmit="return confirm('Es-tu sûr de vouloir supprimer ton compte ?');">
            <button type="submit" name="delete_account" class="btn-delete">Supprimer mon compte définitivement</button>
        </form>
        
        <br><a href="index.php" style="color:white;">Retour à l'accueil</a>
    </div>
</body>
</html>