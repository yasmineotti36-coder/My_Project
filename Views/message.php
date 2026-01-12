<?php
// Views/message.php
/** @var \Helpers\Message|null $message */
?>

<?php if (isset($message) && $message instanceof \Helpers\Message): ?>
    <div class="message message-<?= htmlspecialchars($message->getColor()) ?>">
        <strong><?= htmlspecialchars($message->getTitle()) ?>:</strong>
        <?= htmlspecialchars($message->getMessage()) ?>
    </div>
<?php endif; ?>