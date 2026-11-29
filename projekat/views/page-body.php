<messages>
    <?php foreach ($_output['messages'] as $message): ?>
        <message>
            <?= htmlspecialchars($message) ?>
        </message>
    <?php endforeach; ?>

    <?php foreach ($_output['errors'] as $error): ?>
        <error>
            <?= htmlspecialchars($error) ?>
        </error>
    <?php endforeach; ?>
</messages>