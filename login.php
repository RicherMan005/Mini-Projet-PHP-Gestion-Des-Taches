<?php
session_start();
include 'db.php';

if (isset($_POST['connexion'])) {
    $login = $_POST['login'];
    $password = sha1($_POST['password']); // Hachage sha1() 

    $stmt = $pdo->prepare("SELECT * FROM utilisateurs WHERE login = ? AND password = ?");
    $stmt->execute([$login, $password]);
    $user = $stmt->fetch();

    if ($user) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['login'] = $user['login'];
        header("Location: index.php");
        exit;
    } else {
        $erreur = "Identifiants invalides.";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8"><title>Connexion</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center" style="height: 100vh;">
    <div class="container"><div class="row justify-content-center"><div class="col-md-4">
        <div class="card shadow"><div class="card-body">
            <h3 class="text-center mb-4">Connexion</h3>
            <?php if(isset($erreur)) echo "<div class='alert alert-danger'>$erreur</div>"; ?>
            <form method="POST">
                <div class="mb-3"><label>Login</label><input type="text" name="login" class="form-control" required></div>
                <div class="mb-3"><label>Mot de passe</label><input type="password" name="password" class="form-control" required></div>
                <button type="submit" name="connexion" class="btn btn-primary w-100">Se connecter</button>
            </form>
        </div></div>
    </div></div></div>
</body>
</html>