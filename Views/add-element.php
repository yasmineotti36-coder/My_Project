<?php
$this->layout('template', ['title' => 'Ajouter un Élément', 'message' => $message ?? null]);
?>

<h1>Ajouter un Élément</h1>

<style>
    .form-container {
        max-width: 600px;
        margin: 2rem auto;
        background: white;
        padding: 2rem;
        border-radius: 10px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }
    
    .form-group {
        margin-bottom: 1.5rem;
    }
    
    .form-group label {
        display: block;
        margin-bottom: 0.5rem;
        font-weight: 600;
        color: #333;
    }
    
    .form-group input,
    .form-group select {
        width: 100%;
        padding: 0.75rem;
        border: 2px solid #ddd;
        border-radius: 5px;
        font-size: 1rem;
        transition: border-color 0.3s;
    }
    
    .form-group input:focus,
    .form-group select:focus {
        outline: none;
        border-color: #667eea;
    }
    
    .btn-submit {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 1rem 2rem;
        border: none;
        border-radius: 5px;
        font-size: 1rem;
        font-weight: 600;
        cursor: pointer;
        width: 100%;
        transition: transform 0.2s;
    }
    
    .btn-submit:hover {
        transform: translateY(-2px);
    }
    
    .required {
        color: red;
    }
</style>

<div class="form-container">
    <form method="POST" action="index.php?action=add-perso-element">
        
        <div class="form-group">
            <label for="type">Type d'élément <span class="required">*</span></label>
            <select id="type" name="type" required>
                <option value="">-- Choisir un type --</option>
                <option value="element">Élément (Pyro, Hydro, etc.)</option>
                <option value="origin">Origine (Mondstadt, Liyue, etc.)</option>
                <option value="unitclass">Classe (Sword, Claymore, etc.)</option>
            </select>
        </div>
        
        <div class="form-group">
            <label for="name">Nom <span class="required">*</span></label>
            <input type="text" id="name" name="name" required placeholder="Ex: Pyro">
        </div>
        
        <div class="form-group">
            <label for="url_img">URL de l'image</label>
            <input type="text" id="url_img" name="url_img" placeholder="https://example.com/image.png">
        </div>
        
        <button type="submit" class="btn-submit">➕ Ajouter l'élément</button>
    </form>
</div>