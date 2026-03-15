<?php
require_once('../../config/config.php');

if (isset($_GET['category_id']) && is_numeric($_GET['category_id'])) {
    $categoryId = intval($_GET['category_id']);
    $pdo = config::getConnexion();

    try {
        $query = "SELECT * FROM courselist WHERE category_id = :category_id ORDER BY createdon DESC";
        $stmt = $pdo->prepare($query);
        $stmt->bindParam(':category_id', $categoryId, PDO::PARAM_INT);
        $stmt->execute();

        $courses = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if (!empty($courses)) {
            echo json_encode($courses); // Return courses as JSON
        } else {
            echo json_encode([]); // No courses available
        }
    } catch (PDOException $e) {
        error_log("Error fetching courses: " . $e->getMessage());
        echo json_encode(['error' => 'Error retrieving courses. Please try again later.']);
    }
} else {
    // Missing or invalid category_id
    echo json_encode(['error' => 'Invalid category ID.']);
}
?>
