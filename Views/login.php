<?php
$this->layout('template', ['title' => 'Connexion']);
?>

<div class="login-container">
    <h1 class="login-title">Connexion</h1>
    
    <form method="POST" action="index.php?action=login">
        <div class="form-group">
            <label for="username">Nom d'utilisateur</label>
            <input type="text" id="username" name="username" required placeholder="Entrez votre nom d'utilisateur">
        </div>
        
        <div class="form-group">
            <label for="password">Mot de passe</label>
            <input type="password" id="password" name="password" required placeholder="Entrez votre mot de passe">
        </div>
        
        <button type="submit" class="btn-login">Se connecter</button>
    </form>
</div>