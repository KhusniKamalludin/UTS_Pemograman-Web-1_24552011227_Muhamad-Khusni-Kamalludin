
<?php
header("Content-Type: application/json");
require_once __DIR__ . '/config.php';

$method = $_SERVER["REQUEST_METHOD"];

try {
    if ($method == "GET") {
        $stmt = $pdo->query("SELECT * FROM perusahaan");
        echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
    } else {
        echo json_encode([
            "pesan" => "Request diterima"
        ]);
    }
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        "status" => "error",
        "pesan" => "Terjadi kesalahan database"
    ]);
}
?>
