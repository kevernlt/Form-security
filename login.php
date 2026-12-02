<?php
session_start();
$message = "";
$requeteAffichee = "";
$succes = false;

if (isset($_POST['username']) && isset($_POST['password'])) {
    try {
        $pdo = new PDO('mysql:host=mysql-etu.unicaen.fr;dbname=ernault251_0;charset=utf8', 'ernault251', 'Gee3ee2eefoo8ifo');
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    } catch (Exception $e) {
        die('Erreur de connexion : ' . $e->getMessage());
    }

    $user = $_POST['username'];
    $pass = $_POST['password'];

    // VULNERABILITÉ : Concaténation dans le contrôle d'accès
    $requeteAffichee = "SELECT * FROM utilisateurs WHERE username = '" . $user . "'";

    try {
        $resultat = $pdo->prepare('SELECT * from utilisateurs where username = ?');
        $resultat->execute([$user]);
        $utilisateur = $resultat->fetch(PDO::FETCH_ASSOC);

        if ($utilisateur && password_verify($pass,$utilisateur['password'])) {
            $_SESSION['user'] = $utilisateur['username'];
            $_SESSION['role'] = $utilisateur['role'];
            $message = "Connexion réussie ! Bienvenue " . htmlspecialchars($utilisateur['username']) . " (Rôle : " . htmlspecialchars($utilisateur['role']) . ")";
            $succes = true;
        } else {
            $message = "Identifiants incorrects.";
            $succes = false;
        }
    } catch (PDOException $e) {
        $message = "Erreur SQL : " . $e->getMessage();
        $succes = false;
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Exercice pratique sur le contournement d'authentification (bypass login) via injection SQL (Module R3.01).">
    <title>Exercice 2 - Espace Connexion</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Exercice 2 : Espace Connexion (Vulnérable)</h1>
        
        <form action="login.php" method="POST">
            <label for="username">Nom d'utilisateur :</label>
            <input type="text" id="username" name="username" required>

            <label for="password">Mot de passe :</label>
            <input type="password" id="password" name="password" required>

            <button type="submit" style="background: #e74c3c;">Se connecter</button>
        </form>

        <?php if (!empty($requeteAffichee)): ?>
            <p style="margin-top: 20px;"><strong>Requête SQL exécutée :</strong></p>
            <div class="code"><?= htmlspecialchars($requeteAffichee) ?></div>
        <?php endif; ?>

        <?php if (!empty($message)): ?>
            <div class="alert <?= $succes ? 'success' : 'danger' ?>">
                <?= $message ?>
            </div>
        <?php endif; ?>

        <br>
        <a href="index.php">← Retour à l'accueil</a>
    </div>
</body>
</html>