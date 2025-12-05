<?php
session_start();
require_once __DIR__ . '/App/Data/BestellingPlaatsenDAO.php';

// ==== Fake sessiondata voor test ====

$_SESSION['klantId'] = 1;
$_SESSION['betaalwijzeId'] = 2;     // 2 = meteen betaald
$_SESSION['actieCodeGebruikt'] = 'TEST123';
$_SESSION['bedrijfsnaam'] = 'Testbedrijf BV';
$_SESSION['btwNummer'] = 'BE0123456789';
$_SESSION['voornaam'] = 'Piet';
$_SESSION['familienaam'] = 'Peeters';
$_SESSION['facturatieAdresId'] = 5;
$_SESSION['leveringsAdresId'] = 7;

// ==== Database connectie ====
try {
    $pdo = new PDO(
        'mysql:host=localhost;dbname=prulariacom;charset=utf8mb4',
        'root',         // <-- pas dit aan
        '',             // <-- pas dit aan
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );
} catch (PDOException $e) {
    die("<h2>❌ Database fout</h2>" . $e->getMessage());
}


// ==== DAO laden ====
$dao = new BestellingPlaatsenDAO($pdo);


// ==== Bestelling plaatsen ====
try {
    // de DAO insert de bestelling
    $dao->plaatsBestelling($_SESSION);

    // haal laatste inserted id
    $lastId = $pdo->lastInsertId();

    echo "<h2>✔️ Test geslaagd!</h2>";
    echo "<strong>Nieuwe bestelling ID:</strong> $lastId <br><br>";

    echo "<h3>Sessiongegevens die gebruikt werden:</h3>";
    echo "<pre>" . print_r($_SESSION, true) . "</pre>";

    echo "<h3>Query succesvol uitgevoerd.</h3>";

} catch (Exception $e) {
    echo "<h2>❌ Er ging iets fout</h2>";
    echo "<pre>" . $e->getMessage() . "</pre>";
}
