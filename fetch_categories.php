<?php
require_once('../../config/config.php');

$pdo = config::getConnexion();

try {
    $query = "SELECT * FROM categories ORDER BY name ASC";
    $stmt = $pdo->query($query);

    $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (!empty($categories)) {
        echo json_encode($categories); // Return categories as JSON
    } else {
        echo json_encode([]); // No categories available
    }
} catch (PDOException $e) {
    error_log("Error fetching categories: " . $e->getMessage());
    echo json_encode(['error' => 'Error retrieving categories. Please try again later.']);
}
?>
