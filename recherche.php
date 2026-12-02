<?php
$utilisateurs = [];
$requeteAffichee = "";
$erreurSQL = "";

if (isset($_POST['nom'])) {
    try {
        $pdo = new PDO('mysql:host=mysql-etu.unicaen.fr;dbname=ernault251_0;charset=utf8', 'ernault251', 'Gee3ee2eefoo8ifo');
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    } catch (Exception $e) {
        die('Erreur de connexion : ' . $e->getMessage());
    }

    $nomRecherche = $_POST['nom'];

    // VULNERABILITÉ : Concaténation directe
    //$requeteAffichee = "SELECT id, username, email, role FROM utilisateurs WHERE username = '" . $nomRecherche . "'";
    
    try {
        $requete = $pdo->prepare('SELECT id, username,email,role from utilisateurs where username = :username');
        $requete->execute(['username' => $nomRecherche]);
        $requeteAffichee = "SELECT id, username,email,role from utilisateurs where username = '". $nomRecherche . "'";
        $utilisateurs = $requete->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        $erreurSQL = $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Exercice pratique sur les failles d'injection SQL dans un formulaire de recherche d'utilisateurs (Module R3.01).">
    <title>Exercice 1 - Recherche d'utilisateurs</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Exercice 1 : Recherche d'utilisateurs (Vulnérable)</h1>
        
        <form action="recherche.php" method="POST">
            <label for="nom">Nom d'utilisateur à rechercher :</label>
            <input type="text" id="nom" name="nom" required placeholder="Ex: admin">
            <button type="submit">Rechercher</button>
        </form>

        <?php if (!empty($requeteAffichee)): ?>
            <p style="margin-top: 20px;"><strong>Requête SQL exécutée :</strong></p>
            <div class="code"><?= htmlspecialchars($requeteAffichee) ?></div>
        <?php endif; ?>

        <?php if (!empty($erreurSQL)): ?>
            <p style="color: red; margin-top: 15px;"><strong>Erreur SQL :</strong> <?= htmlspecialchars($erreurSQL) ?></p>
        <?php elseif (!empty($utilisateurs)): ?>
            <table>
                <tr>
                    <th>ID</th>
                    <th>Nom d'utilisateur</th>
                    <th>Email</th>
                    <th>Rôle</th>
                </tr>
                <?php foreach ($utilisateurs as $user): ?>
                <tr>
                    <td><?= htmlspecialchars($user['id']) ?></td>
                    <td><?= htmlspecialchars($user['username']) ?></td>
                    <td><?= htmlspecialchars($user['email']) ?></td>
                    <td><?= htmlspecialchars($user['role']) ?></td>
                </tr>
                <?php endforeach; ?>
            </table>
        <?php elseif (isset($_POST['nom'])): ?>
            <p style="margin-top: 20px;">Aucun utilisateur trouvé.</p>
        <?php endif; ?>

        <br>
        <a href="index.php">← Retour à l'accueil</a>
    </div>
</body>
</html>