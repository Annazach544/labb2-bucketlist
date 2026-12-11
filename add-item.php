<?php

require __DIR__ . '/BucketListClass.php';

$name = '';
$description = '';
$priority = '';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim(filter_input(INPUT_POST, 'name') ?? '');
    $description = trim(filter_input(INPUT_POST, 'description') ?? '');
    $priority = filter_input(INPUT_POST, 'priority') ?? '';

    if ($name === '') {
        $errors[] = 'Skriv ett namn på målet.';
    } elseif (preg_match('/\A.{0,100}\z/us', $name) !== 1) {
        $errors[] = 'Namnet får innehålla högst 100 tecken.';
    }

    if ($description === '') {
        $errors[] = 'Skriv en beskrivning av målet.';
    }

    if (!in_array($priority, ['1', '2', '3'], true)) {
        $errors[] = 'Välj en prioritet.';
    }

    if ($errors === []) {
        require __DIR__ . '/config.local.php';
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

        try {
            $db = new mysqli($host, $username, $password, $database);
            $db->set_charset('utf8mb4');

            $bucketList = new BucketList($db);
            $bucketList->addItem($name, $description, (int) $priority);

            header('Location: bucketlist.php', true, 303);
            exit;
        } catch (mysqli_sql_exception $error) {
            http_response_code(500);
            $errors[] = 'Det gick inte att spara målet. Försök igen.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="sv">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Lägg till mål</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php require __DIR__ . '/menu.php'; ?>
    <main>
        <h1>Lägg till mål</h1>

        <?php if ($errors !== []): ?>
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?= htmlspecialchars($error) ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>

        <form method="post" class="goal-form">
            <p>
                <label for="name">Namn på målet</label><br>
                <input type="text" id="name" name="name" maxlength="100"
                       value="<?= htmlspecialchars($name) ?>">
            </p>
            <p>
                <label for="description">Beskrivning</label><br>
                <textarea id="description" name="description"
                          rows="4"><?= htmlspecialchars($description) ?></textarea>
            </p>
            <p>
                <label for="priority">Prioritet</label><br>
                <select id="priority" name="priority">
                    <option value="">Välj prioritet</option>
                    <option value="1" <?= $priority === '1' ? 'selected' : '' ?>>Hög</option>
                    <option value="2" <?= $priority === '2' ? 'selected' : '' ?>>Normal</option>
                    <option value="3" <?= $priority === '3' ? 'selected' : '' ?>>Låg</option>
                </select>
            </p>
            <button type="submit">Spara mål</button>
        </form>
    </main>
</body>
</html>