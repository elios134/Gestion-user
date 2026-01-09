<?php
session_start();
require_once 'db.php';

// Protection de la page : redirection si non connecté
if (!isset($_SESSION['user_id'])) { 
    header('Location: connexion.php'); 
    exit(); 
}

// Récupération de la liste complète des utilisateurs
$utilisateurs = $db->query("SELECT * FROM utilisateurs ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);

// Initialisation des données pour le formulaire (Ajout par défaut)
$edit_user = ['id'=>'','nom'=>'','prenom'=>'','mail'=>'','code_postal'=>'','role'=>'user'];

// Si on clique sur "Modifier", on récupère les infos de l'utilisateur concerné
if (isset($_GET['edit'])) {
    $st = $db->prepare("SELECT * FROM utilisateurs WHERE id = ?");
    $st->execute([$_GET['edit']]);
    $res = $st->fetch(PDO::FETCH_ASSOC);
    if ($res) {
        $edit_user = $res;
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Administration - Gestion des membres</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class=index-page>
<div class="container">
    <header class="main-header">
        <div class="user-info">
            <h3>Salut, <?= htmlspecialchars($_SESSION['user_prenom']) ?></h3>
            <span class="badge badge-role"><?= strtoupper($_SESSION['user_role']) ?></span>
        </div>
        <a href="actions.php?logout=1" class="btn btn-logout">Déconnexion</a>
    </header>

    <?php if (isset($_GET['msg'])): ?>
        <div class="alert-success">
            <?= htmlspecialchars($_GET['msg']) ?>
        </div>
    <?php endif; ?>

    <form action="actions.php" method="post" class="admin-form">
        <input type="hidden" name="id" value="<?= $edit_user['id'] ?>">
        
        <div class="form-group">
            <input type="text" name="nom" placeholder="Nom" value="<?= htmlspecialchars($edit_user['nom']) ?>" required>
            <input type="text" name="prenom" placeholder="Prénom" value="<?= htmlspecialchars($edit_user['prenom']) ?>" required>
        </div>

        <div class="form-group">
            <input type="email" name="mail" placeholder="Email" value="<?= htmlspecialchars($edit_user['mail']) ?>" required>
            <input type="text" name="cp" placeholder="Code Postal" value="<?= htmlspecialchars($edit_user['code_postal']) ?>" required>
        </div>
        
        <?php if ($_SESSION['user_role'] === 'admin'): ?>
            <select name="role" class="form-select">
                <option value="user" <?= $edit_user['role']=='user'?'selected':'' ?>>Utilisateur Standard</option>
                <option value="admin" <?= $edit_user['role']=='admin'?'selected':'' ?>>Administrateur</option>
            </select>
        <?php else: ?>
            <input type="hidden" name="role" value="<?= $edit_user['role'] ?>">
        <?php endif; ?>
        
        <button type="submit" name="valider" class="btn btn-add">
            <?= $edit_user['id'] ? 'Enregistrer les modifications' : 'Ajouter l\'utilisateur' ?>
        </button>
        
        <?php if ($edit_user['id']): ?>
            <a href="index.php" class="cancel-link">Annuler la modification</a>
        <?php endif; ?>
    </form>

    <div class="table-wrapper">
        <table class="user-table">
            <thead>
                <tr>
                    <th>Nom & Prénom</th>
                    <th>Email</th>
                    <th>Rôle</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($utilisateurs as $u): ?>
                <tr>
                    <td><strong><?= htmlspecialchars($u['nom']) ?></strong> <?= htmlspecialchars($u['prenom']) ?></td>
                    <td><?= htmlspecialchars($u['mail']) ?></td>
                    <td><span class="badge"><?= $u['role'] ?></span></td>
                    <td class="action-cells">
                        <a href="?edit=<?= $u['id'] ?>" class="btn-edit">Modifier</a>
                        
                        <?php if ($_SESSION['user_role'] === 'admin' && $u['id'] != $_SESSION['user_id']): ?>
                            <a href="actions.php?delete=<?= $u['id'] ?>" class="btn-del" onclick="return confirm('Supprimer définitivement cet utilisateur ?')">Supprimer</a>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>