<?php
require_once __DIR__ . '/db.php';

$config = require __DIR__ . '/config.php';
$pdo = getDb();
$flash = null;
$csrf = $config['security']['csrf_token'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if (!hash_equals(($_POST['csrf'] ?? ''), $csrf)) {
        $flash = 'Ungültiges CSRF-Token.';
    } else {
        if ($action === 'create_game') {
            createGame($pdo, [
                'title' => trim($_POST['title'] ?? ''),
                'description' => trim($_POST['description'] ?? ''),
                'developer' => trim($_POST['developer'] ?? ''),
                'publisher' => trim($_POST['publisher'] ?? ''),
                'release_date' => $_POST['release_date'] ?? null,
                'age_rating' => trim($_POST['age_rating'] ?? ''),
                'platforms' => trim($_POST['platforms'] ?? 'PC'),
                'requirements' => trim($_POST['requirements'] ?? ''),
                'price' => (float) ($_POST['price'] ?? 0),
            ]);
            $flash = 'Spiel gespeichert.';
        }
        if ($action === 'create_category') {
            createCategory($pdo, trim($_POST['category_name'] ?? ''));
            $flash = 'Kategorie gespeichert.';
        }
        if ($action === 'moderate_review') {
            moderateReview($pdo, (int) $_POST['review_id'], $_POST['status']);
            $flash = 'Review-Status aktualisiert.';
        }
    }
}

$games = fetchGames($pdo);
$categories = fetchCategories($pdo);
$pendingReviews = fetchPendingReviews($pdo);
?>
<!doctype html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PlayHub Admin</title>
    <style>
        body { font-family: 'Inter', 'Segoe UI', sans-serif; background: #0f0f0f; color: #f5f5f5; margin: 0; }
        .layout { max-width: 1200px; margin: 0 auto; padding: 24px; }
        .grid { display: grid; gap: 16px; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); }
        .card { background: #1a1a1a; border: 1px solid #2a2a2a; border-radius: 8px; padding: 16px; }
        h2 { margin: 0 0 12px; }
        label { display: block; margin: 8px 0 4px; color: #b3b3b3; }
        input, textarea, select { width: 100%; padding: 10px; border-radius: 6px; border: 1px solid #2a2a2a; background: #0f0f0f; color: #f5f5f5; }
        button { padding: 10px 14px; border-radius: 6px; border: 1px solid transparent; background: #ff9900; color: #000; font-weight: 700; cursor: pointer; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 8px; border-bottom: 1px solid #2a2a2a; text-align: left; }
        .badge { display: inline-block; padding: 4px 8px; border-radius: 6px; background: #2a2a2a; color: #ff9900; font-weight: 700; font-size: 12px; }
        .flash { margin-bottom: 12px; padding: 10px; background: #122; border: 1px solid #2a2a2a; color: #ff9900; border-radius: 6px; }
    </style>
</head>
<body>
<div class="layout">
    <h1>PlayHub Admin-Dashboard</h1>
    <?php if ($flash): ?>
        <div class="flash"><?php echo htmlspecialchars($flash); ?></div>
    <?php endif; ?>

    <div class="grid">
        <div class="card">
            <h2>Spiel anlegen</h2>
            <form method="post">
                <input type="hidden" name="action" value="create_game">
                <input type="hidden" name="csrf" value="<?php echo htmlspecialchars($csrf); ?>">
                <label>Titel</label>
                <input name="title" required>
                <label>Beschreibung</label>
                <textarea name="description" rows="3" required></textarea>
                <label>Developer</label>
                <input name="developer" required>
                <label>Publisher</label>
                <input name="publisher" required>
                <label>Release-Datum</label>
                <input type="date" name="release_date">
                <label>USK/PEGI</label>
                <input name="age_rating" placeholder="USK 12">
                <label>Plattformen</label>
                <input name="platforms" placeholder="Windows, Linux">
                <label>Systemanforderungen</label>
                <textarea name="requirements" rows="2"></textarea>
                <label>Preis (EUR)</label>
                <input type="number" name="price" min="0" step="0.01" required>
                <button type="submit">Speichern</button>
            </form>
        </div>

        <div class="card">
            <h2>Kategorie anlegen</h2>
            <form method="post">
                <input type="hidden" name="action" value="create_category">
                <input type="hidden" name="csrf" value="<?php echo htmlspecialchars($csrf); ?>">
                <label>Name</label>
                <input name="category_name" required>
                <button type="submit">Speichern</button>
            </form>

            <h3>Bestehende Kategorien</h3>
            <ul>
                <?php foreach ($categories as $cat): ?>
                    <li><?php echo htmlspecialchars($cat['Name']); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>

        <div class="card">
            <h2>Offene Reviews</h2>
            <table>
                <thead><tr><th>Spiel</th><th>User</th><th>Rating</th><th>Aktion</th></tr></thead>
                <tbody>
                <?php foreach ($pendingReviews as $r): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($r['Title']); ?></td>
                        <td><?php echo htmlspecialchars($r['DisplayName']); ?></td>
                        <td><?php echo (int)$r['Rating']; ?>★</td>
                        <td>
                            <form method="post" style="display:inline-block;">
                                <input type="hidden" name="action" value="moderate_review">
                                <input type="hidden" name="csrf" value="<?php echo htmlspecialchars($csrf); ?>">
                                <input type="hidden" name="review_id" value="<?php echo (int)$r['ReviewID']; ?>">
                                <select name="status">
                                    <option value="genehmigt">Genehmigen</option>
                                    <option value="abgelehnt">Ablehnen</option>
                                    <option value="gemeldet">Markieren</option>
                                </select>
                                <button type="submit">Speichern</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="card">
            <h2>Spiele (letzte Einträge)</h2>
            <table>
                <thead><tr><th>Titel</th><th>Preis</th><th>Erstellt</th></tr></thead>
                <tbody>
                <?php foreach ($games as $g): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($g['Title']); ?></td>
                        <td><?php echo number_format($g['BasePrice'], 2, ',', '.').' '.$g['Currency']; ?></td>
                        <td><?php echo htmlspecialchars($g['CreatedAt']); ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>
