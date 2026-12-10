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
    $items = $bucketList->getItems();
} catch (mysqli_sql_exception $error) {
    http_response_code(500);
    $errorMessage = 'Det gick inte att läsa målen från databasen.';
}
?>
<!DOCTYPE html>
<html lang="sv">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Min bucketlist</title>
</head>
<body>
    <main>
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
                </article>
            <?php endforeach; ?>
        <?php endif; ?>
    </main>
</body>
</html>