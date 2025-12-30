<?php
include 'actions.php';
if ($_SESSION['role'] !== 'admin') { header("Location: index.php"); exit; }
$users = $pdo->query("SELECT * FROM utilisateurs")->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8"><title>Admin - Utilisateurs</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1>Gestion des Utilisateurs</h1>
            <a href="index.php" class="btn btn-secondary">Retour aux tâches</a>
        </div>

        <div class="card mb-4"><div class="card-body">
            <h5>Ajouter un utilisateur</h5>
            <form action="actions.php" method="POST" class="row g-2">
                <input type="hidden" name="action_user" value="ajouter">
                <div class="col-md-3"><input type="text" name="login" placeholder="Login" class="form-control" required></div>
                <div class="col-md-3"><input type="password" name="password" placeholder="Mot de passe" class="form-control" required></div>
                <div class="col-md-3">
                    <select name="role" class="form-select">
                        <option value="utilisateur">Utilisateur Simple</option>
                        <option value="admin">Administrateur</option>
                    </select>
                </div>
                <div class="col-md-3"><button type="submit" class="btn btn-primary w-100">Créer</button></div>
            </form>
        </div></div>

        <table class="table table-white table-striped shadow-sm">
            <thead><tr><th>Login</th><th>Rôle</th><th>Actions</th></tr></thead>
            <tbody>
                <?php foreach($users as $u): ?>
                <tr>
                    <td><?= htmlspecialchars($u['login']) ?></td>
                    <td><span class="badge <?= $u['role']=='admin'?'bg-danger':'bg-primary' ?>"><?= $u['role'] ?></span></td>
                    <td><a href="actions.php?supprimer_user=<?= $u['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Supprimer cet utilisateur ?')">Supprimer</a></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>