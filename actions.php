<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require_once 'db.php';

// INSCRIPTION (Par défaut rôle 'user')
if (isset($_POST['sinscrire'])) {
    $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $sql = "INSERT INTO utilisateurs (nom, prenom, mail, code_postal, password, role) VALUES (?, ?, ?, ?, ?, 'user')";
    $db->prepare($sql)->execute([$_POST['nom'], $_POST['prenom'], $_POST['mail'], $_POST['cp'], $pass]);
    header('Location: connexion.php?msg=Compte créé');
    exit();
}

// CONNEXION
if (isset($_POST['connexion'])) {
    $stmt = $db->prepare("SELECT * FROM utilisateurs WHERE mail = ?");
    $stmt->execute([$_POST['login_mail']]);
    $user = $stmt->fetch();

    if ($user && password_verify($_POST['login_pass'], $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_prenom'] = $user['prenom'];
        $_SESSION['user_role'] = $user['role']; // On stocke le rôle en session
        header('Location: index.php');
        exit();
    }
    header('Location: connexion.php?error=1');
    exit();
}

// SUPPRIMER (Réservé aux Admins)
if (isset($_GET['delete'])) {
    if ($_SESSION['user_role'] === 'admin' && $_GET['delete'] != $_SESSION['user_id']) {
        $db->prepare("DELETE FROM utilisateurs WHERE id = ?")->execute([$_GET['delete']]);
        header('Location: index.php?msg=Supprimé');
    } else {
        header('Location: index.php?msg=Action interdite');
    }
    exit();
}

// AJOUTER / MODIFIER
if (isset($_POST['valider'])) {
    $role = $_POST['role'] ?? 'user';
    if (!empty($_POST['id'])) {
        // Update
        $sql = "UPDATE utilisateurs SET nom=?, prenom=?, mail=?, code_postal=?, role=? WHERE id=?";
        $db->prepare($sql)->execute([$_POST['nom'], $_POST['prenom'], $_POST['mail'], $_POST['cp'], $role, $_POST['id']]);
    } else {
        // Insert
        $sql = "INSERT INTO utilisateurs (nom, prenom, mail, code_postal, role) VALUES (?, ?, ?, ?, ?)";
        $db->prepare($sql)->execute([$_POST['nom'], $_POST['prenom'], $_POST['mail'], $_POST['cp'], $role]);
    }
    header('Location: index.php?msg=Opération réussie');
    exit();
}

// LOGOUT
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: connexion.php');
    exit();
}