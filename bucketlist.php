<?php

require __DIR__ . '/config.local.php';
require __DIR__ . '/BucketListClass.php';

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$items = [];
$errorMessage = '';

try {
    $db = new mysqli($host, $username, $password, $database);
    $db->set_charset('utf8mb4');

    $bucketList = new BucketList($db);
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT, [
            'options' => ['min_range' => 1],
        ]);

        if ($id === false || $id === null) {
            http_response_code(400);
            $errorMessage = 'Det gick inte att identifiera målet.';
        } else {
            $bucketList->deleteItem($id);
            header('Location: bucketlist.php', true, 303);
            exit;
        }
    }

    $items = $bucketList->getItems();
} catch (mysqli_sql_exception $error) {
    http_response_code(500);
    $errorMessage = 'Det gick inte att slutföra åtgärden.';
}
?>
<!DOCTYPE html>
<html lang="sv">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Min bucketlist</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php require __DIR__ . '/menu.php'; ?>
    <main class="goal-list">
        <h1>Min bucketlist</h1>

        <?php if ($errorMessage !== ''): ?>
            <p><?= htmlspecialchars($errorMessage) ?></p>
        <?php elseif ($items === []): ?>
            <p>Du har inga mål på listan ännu.</p>
        <?php else: ?>
            <?php foreach ($items as $item): ?>
                <article>
                    <h2><?= htmlspecialchars($item['name']) ?></h2>
                    <p><?= htmlspecialchars($item['description']) ?></p>
                    <p>Prioritet <?= (int) $item['priority'] ?></p>
                    <p>Tillagt <?= htmlspecialchars($item['created_at']) ?></p>
                    <form method="post">
                    <input type="hidden" name="id" value="<?= (int) $item['id'] ?>">
                    <button type="submit" class="delete-button">Ta bort</button>
                    </form>
                </article>
            <?php endforeach; ?>
        <?php endif; ?>
    </main>
</body>
</html>