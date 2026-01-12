<?php $this->layout('template', ['title' => 'Journal des Logs', 'message' => $message ?? null]) ?>

<h1>Journal des Logs</h1>

<style>
    .logs-container {
        max-width: 1200px;
        margin: 2rem auto;
    }
    
    .log-select-container {
        margin-bottom: 2rem;
    }
    
    .log-select-container label {
        font-weight: bold;
        font-size: 1.1rem;
        margin-right: 1rem;
    }
    
    .log-select-container select {
        padding: 0.75rem;
        font-size: 1rem;
        border: 2px solid #667eea;
        border-radius: 8px;
        min-width: 250px;
        cursor: pointer;
    }
    
    .log-content-box {
        background: #f8f9fa;
        padding: 2rem;
        border-radius: 12px;
        border: 2px solid #dee2e6;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }
    
    .log-content-box h2 {
        margin-bottom: 1.5rem;
        color: #667eea;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    
    .log-content {
        background: #fff;
        padding: 1.5rem;
        border-radius: 8px;
        border: 1px solid #e0e0e0;
        max-height: 600px;
        overflow-y: auto;
    }
    
    .log-content pre {
        white-space: pre-wrap;
        font-family: 'Courier New', monospace;
        font-size: 0.95rem;
        line-height: 1.6;
        margin: 0;
        color: #333;
    }
    
    .no-logs {
        text-align: center;
        padding: 3rem;
        background: #f0f0f0;
        border-radius: 8px;
        margin-top: 2rem;
    }
    
    .no-logs h2 {
        color: #666;
        margin-bottom: 1rem;
    }
    
    .no-logs p {
        color: #999;
        font-size: 1.1rem;
    }
</style>

<div class="logs-container">
    <?php if (empty($logFiles)): ?>
        <div class="no-logs">
            <h2>Aucun fichier de log disponible</h2>
            <p>Les logs seront créés automatiquement lors des actions sur les personnages.</p>
        </div>
    <?php else: ?>
        
        <div class="log-select-container">
            <label for="logSelect">Sélectionner un mois :</label>
            <select id="logSelect" onchange="window.location.href='index.php?action=logs&file=' + this.value">
                <option value="">-- Choisir un fichier --</option>
                <?php foreach ($logFiles as $file): ?>
                    <option value="<?= htmlspecialchars($file) ?>" <?= ($file === $selectedFile) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($file) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        
        <?php if ($selectedFile && $logContent): ?>
            <div class="log-content-box">
                <h2>Contenu de <?= htmlspecialchars($selectedFile) ?></h2>
                <div class="log-content">
                    <pre><?= htmlspecialchars($logContent) ?></pre>
                </div>
            </div>
        <?php elseif ($selectedFile): ?>
            <div class="no-logs">
                <p>Le fichier sélectionné est vide ou introuvable.</p>
            </div>
        <?php else: ?>
            <div class="no-logs">
                <p>Sélectionnez un fichier de log ci-dessus pour voir son contenu</p>
            </div>
        <?php endif; ?>
        
    <?php endif; ?>
</div>