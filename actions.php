<?php
include 'db.php';
session_start();

if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit; }

// --- GESTION DES TACHES --- 
if (isset($_POST['action_tache'])) {
    extract($_POST);
    if ($_POST['action_tache'] == 'ajouter') {
        $pdo->prepare("INSERT INTO taches (titre, description, statut, user_id) VALUES (?, ?, ?, ?)")
            ->execute([$titre, $description, $statut, $_SESSION['user_id']]);
    } elseif ($_POST['action_tache'] == 'modifier') {
        $pdo->prepare("UPDATE taches SET titre = ?, description = ?, statut = ? WHERE id = ?")
            ->execute([$titre, $description, $statut, $id]);
    }
    header("Location: index.php"); exit;
}

if (isset($_GET['supprimer_tache'])) {
    $pdo->prepare("DELETE FROM taches WHERE id = ?")->execute([$_GET['supprimer_tache']]);
    header("Location: index.php"); exit;
}

// --- GESTION UTILISATEURS (ADMIN UNIQUEMENT) --- 
if ($_SESSION['role'] === 'admin' && isset($_POST['action_user'])) {
    extract($_POST);
    if ($_POST['action_user'] == 'ajouter') {
        $pdo->prepare("INSERT INTO utilisateurs (login, password, role) VALUES (?, ?, ?)")
            ->execute([$login, sha1($password), $role]);
    }
    header("Location: utilisateurs.php"); exit;
}

if ($_SESSION['role'] === 'admin' && isset($_GET['supprimer_user'])) {
    $pdo->prepare("DELETE FROM utilisateurs WHERE id = ?")->execute([$_GET['supprimer_user']]);
    header("Location: utilisateurs.php"); exit;
}
?>