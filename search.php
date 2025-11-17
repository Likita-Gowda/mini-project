<?php
header('Content-Type: application/json');
require_once 'config.php'; // Link to the database connection

// --- 1. Get Filter Values (from AJAX/URL) ---
$query = strtolower(trim($_GET['query'] ?? ''));
$cuisine_filter = trim($_GET['cuisine_filter'] ?? '');
$time_max = intval($_GET['time_max'] ?? 9999);

// --- 2. Build the Dynamic SQL Query ---
$sql = "SELECT * FROM recipes WHERE 1=1"; 
$params = []; // Array to hold values for prepared statement

// Filtering by Keyword (Name OR Ingredients)
if ($query !== '') {
    $sql .= " AND (name LIKE ? OR ingredients LIKE ?)";
    $params[] = '%' . $query . '%';
    $params[] = '%' . $query . '%';
}

// Filtering by Cuisine
// Filtering by Cuisine
if ($cuisine_filter !== '') {
    // 1. Convert the filter value to lowercase
    $cuisine_filter = strtolower($cuisine_filter); 
    
    // 2. The SQL query remains the same, comparing the lowercase filter to the lowercase column
    $sql .= " AND cuisine = ?";
    $params[] = $cuisine_filter;
}

// Filtering by Max Prep Time
if ($time_max > 0 && $time_max !== 9999) {
    $sql .= " AND prep_time <= ?";
    $params[] = $time_max;
}

try {
    // --- 3. Execute the Query ---
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params); // Execute with user-provided parameters
    $recipes = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // --- 4. Process Results for Frontend ---
    // Ingredients are stored as a string in MySQL; JS needs an array.
    foreach ($recipes as &$recipe) {
        $recipe['ingredients'] = explode(', ', $recipe['ingredients']);
    }

    // --- 5. Return JSON ---
    echo json_encode(['recipes' => $recipes]);
} catch (PDOException $e) {
    http_response_code(500); 
    echo json_encode(['error' => 'Database Query Error.']);
}
?>