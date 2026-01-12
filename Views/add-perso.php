<?php $this->layout('template', ['title' => isset($isEdit) && $isEdit ? 'Modifier un Personnage' : 'Ajouter un Personnage']) ?>

<?php if (isset($message) && $message instanceof \Helpers\Message): ?>
    <div class="message message-<?= htmlspecialchars($message->getColor()) ?>">
        <strong><?= htmlspecialchars($message->getTitle()) ?>:</strong>
        <?= htmlspecialchars($message->getMessage()) ?>
    </div>
<?php endif; ?>

<h1><?= isset($isEdit) && $isEdit ? 'Modifier' : 'Ajouter' ?> un Personnage</h1>

<form method="POST" action="index.php?action=<?= isset($isEdit) && $isEdit ? 'edit-perso' : 'add-perso' ?>" enctype="multipart/form-data">
    
    <?php if (isset($isEdit) && $isEdit): ?>
        <input type="hidden" name="id" value="<?= htmlspecialchars($personnage->getId()) ?>">
    <?php endif; ?>
    
    <div>
        <label for="name">Nom du personnage :</label>
        <input type="text" id="name" name="name" required 
               value="<?= isset($personnage) ? htmlspecialchars($personnage->getName()) : '' ?>">
    </div>
    
    <div>
        <label for="element_id">Élément :</label>
        <select id="element_id" name="element_id" required>
            <option value="">-- Choisir un élément --</option>
            <?php foreach ($elements as $element): ?>
                <option value="<?= $element['id'] ?>" 
                        <?= (isset($personnage) && $personnage->getElement() && $personnage->getElement()->getId() == $element['id']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($element['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    
    <div>
        <label for="origin_id">Origine :</label>
        <select id="origin_id" name="origin_id" required>
            <option value="">-- Choisir une origine --</option>
            <?php foreach ($origins as $origin): ?>
                <option value="<?= $origin['id'] ?>"
                        <?= (isset($personnage) && $personnage->getOrigin() && $personnage->getOrigin()->getId() == $origin['id']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($origin['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    
    <div>
        <label for="unitclass_id">Classe :</label>
        <select id="unitclass_id" name="unitclass_id" required>
            <option value="">-- Choisir une classe --</option>
            <?php foreach ($unitclasses as $unitclass): ?>
                <option value="<?= $unitclass['id'] ?>"
                        <?= (isset($personnage) && $personnage->getUnitclass() && $personnage->getUnitclass()->getId() == $unitclass['id']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($unitclass['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    
    <div>
        <label for="image">Image du personnage :</label>
        <input type="file" id="image" name="image" accept="image/*">
        <?php if (isset($personnage) && !empty($personnage->getUrlImg())): ?>
            <p style="font-size: 0.9rem; color: #666;">Image actuelle : <?= basename($personnage->getUrlImg()) ?></p>
        <?php endif; ?>
    </div>
    
    <button type="submit"><?= isset($isEdit) && $isEdit ? 'Modifier' : 'Ajouter' ?></button>
    <a href="index.php" class="btn-secondary">Annuler</a>
</form>