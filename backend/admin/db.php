<?php
function getDb(): PDO
{
    static $pdo = null;
    if ($pdo) {
        return $pdo;
    }

    $config = require __DIR__ . '/config.php';
    $dsn = $config['db']['dsn'];
    $user = $config['db']['user'];
    $password = $config['db']['password'];

    $pdo = new PDO($dsn, $user, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);

    return $pdo;
}

function fetchGames(PDO $pdo): array
{
    $stmt = $pdo->query('SELECT GameID, Title, BasePrice, Currency, CreatedAt FROM Games ORDER BY CreatedAt DESC');
    return $stmt->fetchAll();
}

function fetchCategories(PDO $pdo): array
{
    $stmt = $pdo->query('SELECT CategoryID, Name FROM Categories ORDER BY Name');
    return $stmt->fetchAll();
}

function fetchPendingReviews(PDO $pdo): array
{
    $sql = 'SELECT r.ReviewID, g.Title, u.DisplayName, r.Rating, r.Status, r.CreatedAt
            FROM Reviews r
            JOIN Games g ON g.GameID = r.GameID
            JOIN Users u ON u.UserID = r.UserID
            WHERE r.Status = :status
            ORDER BY r.CreatedAt DESC';
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['status' => 'offen']);
    return $stmt->fetchAll();
}

function createGame(PDO $pdo, array $data): void
{
    $sql = 'INSERT INTO Games (Title, Description, Developer, Publisher, ReleaseDate, AgeRating, Platforms, Languages, SystemRequirements, BasePrice, Currency)
            VALUES (:Title, :Description, :Developer, :Publisher, :ReleaseDate, :AgeRating, :Platforms, :Languages, :SystemRequirements, :BasePrice, :Currency)';
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        'Title' => $data['title'],
        'Description' => $data['description'],
        'Developer' => $data['developer'],
        'Publisher' => $data['publisher'],
        'ReleaseDate' => $data['release_date'] ?: null,
        'AgeRating' => $data['age_rating'],
        'Platforms' => $data['platforms'],
        'Languages' => 'Deutsch',
        'SystemRequirements' => $data['requirements'],
        'BasePrice' => $data['price'],
        'Currency' => 'EUR',
    ]);
}

function createCategory(PDO $pdo, string $name): void
{
    $stmt = $pdo->prepare('INSERT INTO Categories (Name) VALUES (:Name)');
    $stmt->execute(['Name' => $name]);
}

function moderateReview(PDO $pdo, int $reviewId, string $status): void
{
    $stmt = $pdo->prepare('UPDATE Reviews SET Status = :Status WHERE ReviewID = :ReviewID');
    $stmt->execute(['Status' => $status, 'ReviewID' => $reviewId]);
}
