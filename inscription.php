<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Inscription</title>
    <link rel="stylesheet" href="style.css">
</head>

<body class=signup-page>
    <div class="container">
        <h2>Créer un compte</h2>

        <form action="actions.php" method="post">
            <input type="text" name="nom" placeholder="Nom" required>
            <input type="text" name="prenom" placeholder="Prénom" required>
            <input type="email" name="mail" placeholder="Email" required>
            <input type="text" name="cp" placeholder="Code Postal" required>
            <input type="password" name="password" placeholder="Mot de passe" required>

            <button type="submit" name="sinscrire" class="btn btn-add">S'inscrire</button>
        </form>

        <div class="footer-links">
            Déjà inscrit ? <a href="connexion.php">Se connecter</a>
        </div>
    </div>
</body>

</html>