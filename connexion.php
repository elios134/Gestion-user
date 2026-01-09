<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class=login-page>
    <div class="container">
        <h2>Connexion</h2>

        <?php if(isset($_GET['error'])): ?>
            <p style="color:var(--danger); text-align:center;">Email ou mot de passe incorrect.</p>
        <?php endif; ?>

        <?php if(isset($_GET['msg'])): ?>
            <p style="color:var(--success); text-align:center;"><?= htmlspecialchars($_GET['msg']) ?></p>
        <?php endif; ?>

        <form action="actions.php" method="post">
            <input type="email" name="login_mail" placeholder="Email" required>
            <input type="password" name="login_pass" placeholder="Mot de passe" required>
            <button type="submit" name="connexion" class="btn btn-edit">Se connecter</button>
        </form>
        
        <div class="footer-links">
            Nouveau ici ? <a href="inscription.php">Créer un compte</a>
        </div>
    </div>
</body>
</html>