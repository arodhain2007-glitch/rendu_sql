<?php
session_start();
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // On cherche l'utilisateur par son email uniquement
    $stmt = $pdo->prepare("SELECT * FROM utilisateur WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

   
    if ($user && password_verify($password, $user['mot_de_passe'])) {
        
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['pseudo'] = $user['pseudo'];
        
       
        header("Location: index.php"); 
        exit;
    } else {
        
        $erreur = "Identifiants incorrects.";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>CineCards - Connexion</title>
    <style>
       
        body {
            background-color: #0b0b0b; 
            color: white;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            overflow: hidden;
        }

        .login-card {
            background: #141414; 
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.5), 0 0 10px rgba(229, 9, 20, 0.2);
            border: 1px solid #333;
            width: 100%;
            max-width: 380px;
            text-align: center;
        }

        .login-card h1 {
            color: #e50914; 
            font-size: 2rem;
            margin-bottom: 30px;
            text-transform: uppercase;
            letter-spacing: 2px;
        }

        .login-card h1 span { color: white; }

        input {
            width: 100%;
            padding: 12px 15px;
            margin: 10px 0;
            background: #333;
            border: none;
            border-radius: 4px;
            color: white;
            font-size: 1rem;
            box-sizing: border-box;
            transition: 0.3s;
        }

        input:focus {
            background: #444;
            outline: 2px solid #e50914;
        }

        button {
            width: 100%;
            padding: 14px;
            background: #e50914;
            color: white;
            border: none;
            border-radius: 4px;
            font-weight: bold;
            font-size: 1rem;
            cursor: pointer;
            margin-top: 20px;
            transition: 0.3s;
        }

        button:hover {
            background: #f40612;
            transform: translateY(-2px);
        }

        .error-msg {
            color: #e50914;
            background: rgba(229, 9, 20, 0.1);
            padding: 10px;
            border-radius: 4px;
            margin-bottom: 15px;
            font-size: 0.9rem;
        }

        .links {
            margin-top: 25px;
            font-size: 0.9rem;
            color: #b3b3b3;
        }

        .links a {
            color: white;
            text-decoration: none;
            font-weight: bold;
        }

        .links a:hover { text-decoration: underline; }
    </style>
</head>
<body>

<div class="login-card">
    <h1>Cine<span>Cards</span></h1>
    
    <?php if(isset($erreur)): ?>
        <div class="error-msg"><?php echo $erreur; ?></div>
    <?php endif; ?>

    <form method="POST">
        <input type="text" name="pseudo" placeholder="Pseudo" required>
        <input type="email" name="email" placeholder="Adresse Email" required> 
        <input type="password" name="password" placeholder="Mot de passe" required>
        <button type="submit">SE CONNECTER</button>
    </form>

    <div class="links">
        Nouveau sur CineCards ? <a href="inscription.php">Inscris-toi ici</a>
    </div>
</div>

</body>
</html>