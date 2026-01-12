<?php
$this->layout('template', ['title' => 'TP Mihoyo', 'message' => $message ?? null]);
?>

<h1>Collection <?= $this->e($gameName) ?></h1>

<?php if (empty($listPersonnage)): ?>
    <p style="text-align: center; padding: 2rem; background: #f0f0f0; border-radius: 8px;">
        Aucun personnage en base de données. <a href="index.php?action=add-perso">Ajouter un personnage</a>
    </p>
<?php else: ?>
    <table>
        <thead>
            <tr>
                <th>Image</th>
                <th>Nom</th>
                <th>Élément</th>
                <th>Classe</th>
                <th>Origine</th>
                <th>Rareté</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($listPersonnage as $perso): ?>
                <tr>
                    <td>
                        <?php if (!empty($perso->getUrlImg())): ?>
                            <img src="<?= htmlspecialchars($perso->getUrlImg()) ?>" alt="<?= htmlspecialchars($perso->getName()) ?>">
                        <?php else: ?>
                            <span>Pas d'image</span>
                        <?php endif; ?>
                    </td>
                    <td><?= htmlspecialchars($perso->getName()) ?></td>
                    <td><?= $perso->getElement() ? htmlspecialchars($perso->getElement()->getName()) : 'N/A' ?></td>
                    <td><?= $perso->getUnitClass() ? htmlspecialchars($perso->getUnitClass()->getName()) : 'N/A' ?></td>
                    <td><?= $perso->getOrigin() ? htmlspecialchars($perso->getOrigin()->getName()) : 'N/A' ?></td>
                    <td><?= htmlspecialchars($perso->getRarity()) ?></td>
                    <td>
                        <a href="index.php?action=edit-perso&id=<?= htmlspecialchars($perso->getId()) ?>" class="btn-modifier">Modifier</a>
                        <a href="index.php?action=del-perso&idPerso=<?= htmlspecialchars($perso->getId()) ?>" class="btn-supprimer" onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce personnage ?')">Supprimer</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>