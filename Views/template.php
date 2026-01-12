<!doctype html>
<html lang="fr">
<head>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $this->e($title) ?></title>
    <link rel="stylesheet" href="public/css/main.css"/>
</head>
<body>
<header>
    <nav>
        <a href="index.php">Accueil</a>
        <a href="index.php?action=add-perso">Ajouter Personnage</a>
        <a href="index.php?action=add-perso-element">Ajouter Élément</a>
        <a href="index.php?action=logs">Logs</a>
        
        <?php
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        if (isset($_SESSION['userUID']) && isset($_SESSION['timeout']) && time() <= $_SESSION['timeout']):
        ?>
            <a href="index.php?action=logout" style="background: #ef4444; color: white;">
                Déconnexion (<?= htmlspecialchars($_SESSION['username'] ?? 'User') ?>)
            </a>
        <?php else: ?>
            <a href="index.php?action=login">Connexion</a>
        <?php endif; ?>
    </nav>
</header>

<main id="contenu">
    <?php 
    if (isset($message) && $message instanceof \Helpers\Message): 
    ?>
        <div class="message message-<?= htmlspecialchars($message->getColor()) ?>">
            <strong><?= htmlspecialchars($message->getTitle()) ?>:</strong>
            <?= htmlspecialchars($message->getMessage()) ?>
        </div>
    <?php endif; ?>

    <?= $this->section('content') ?>
</main>

<footer>
    <p>&copy; 2026 Genshin Impact Database</p>
</footer>
</body>
</html>