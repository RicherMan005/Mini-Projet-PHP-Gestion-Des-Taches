<?php
include 'actions.php';

// Récupération selon rôle 
if ($_SESSION['role'] === 'admin') {
    $taches = $pdo->query("SELECT t.*, u.login FROM taches t JOIN utilisateurs u ON t.user_id = u.id ORDER BY date_creation DESC")->fetchAll();
} else {
    $stmt = $pdo->prepare("SELECT * FROM taches WHERE user_id = ? ORDER BY date_creation DESC");
    $stmt->execute([$_SESSION['user_id']]);
    $taches = $stmt->fetchAll();
}

$tache_mod = null;
if (isset($_GET['modifier_tache'])) {
    $stmt = $pdo->prepare("SELECT * FROM taches WHERE id = ?");
    $stmt->execute([$_GET['modifier_tache']]);
    $tache_mod = $stmt->fetch();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8"><title>Mes Tâches</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-dark mb-4"><div class="container">
        <span class="navbar-brand">Gestion Tâches (<?= $_SESSION['login'] ?>)</span>
        <div>
            <?php if($_SESSION['role'] == 'admin'): ?><a href="utilisateurs.php" class="btn btn-outline-light btn-sm">Gérer Utilisateurs</a><?php endif; ?>
            <a href="logout.php" class="btn btn-danger btn-sm">Déconnexion</a>
        </div>
    </div></nav>

    <div class="container">
        <div class="card mb-4"><div class="card-body">
            <h5><?= $tache_mod ? 'Modifier' : 'Ajouter' ?> une tâche</h5>
            <form action="actions.php" method="POST">
                <input type="hidden" name="action_tache" value="<?= $tache_mod ? 'modifier' : 'ajouter' ?>">
                <?php if($tache_mod): ?><input type="hidden" name="id" value="<?= $tache_mod['id'] ?>"><?php endif; ?>
                <div class="mb-2"><label>Titre</label><input type="text" name="titre" class="form-control" value="<?= $tache_mod['titre'] ?? '' ?>" required></div>
                <div class="mb-2"><label>Description</label><textarea name="description" class="form-control" required><?= $tache_mod['description'] ?? '' ?></textarea></div>
                <div class="mb-2"><label>Statut</label>
                    <select name="statut" class="form-select">
                        <option value="En cours" <?= ($tache_mod['statut']??'')=='En cours'?'selected':'' ?>>En cours</option>
                        <option value="Terminée" <?= ($tache_mod['statut']??'')=='Terminée'?'selected':'' ?>>Terminée</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-success mt-2"><?= $tache_mod ? 'Mettre à jour' : 'Ajouter' ?></button>
                <?php if($tache_mod): ?><a href="index.php" class="btn btn-link">Annuler</a><?php endif; ?>
            </form>
        </div></div>

        <h3>Liste des tâches</h3>
        <div class="row">
            <?php foreach($taches as $t): ?>
                <div class="col-md-4 mb-3"><div class="card shadow-sm"><div class="card-body">
                    <h6><?= htmlspecialchars($t['titre']) ?></h6>
                    <p class="small text-muted"><?= htmlspecialchars($t['description']) ?></p>
                    <span class="badge <?= $t['statut']=='Terminée'?'bg-success':'bg-warning' ?>"><?= $t['statut'] ?></span>
                    <?php if($_SESSION['role']=='admin'): ?><br><small>Par: <?= $t['login'] ?></small><?php endif; ?>
                    <hr>
                    <a href="index.php?modifier_tache=<?= $t['id'] ?>" class="btn btn-sm btn-primary">Modifier</a>
                    <a href="actions.php?supprimer_tache=<?= $t['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Supprimer ?')">Supprimer</a>
                </div></div></div>
            <?php endforeach; ?>
        </div>
    </div>
</body>
</html>