<?php
// Ensure this script only runs when the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit'])) {
    
    // Include the secure database connection
    require_once 'config.php';

    // --- 1. Sanitize and Validate Input ---
    // Ensure all required fields are present
    if (empty($_POST['name']) || empty($_POST['cuisine']) || empty($_POST['prep_time']) || empty($_POST['ingredients'])) {
        die("Error: All fields are required.");
    }

    // Clean data and store in variables
    $name = htmlspecialchars(trim($_POST['name']));
    // $cuisine = htmlspecialchars(trim($_POST['cuisine']));
    $cuisine = strtolower(htmlspecialchars(trim($_POST['cuisine'])));
    $prep_time = filter_var($_POST['prep_time'], FILTER_VALIDATE_INT);
    $ingredients = htmlspecialchars(trim($_POST['ingredients'])); 
    
    // Check if prep_time is a valid integer
    if ($prep_time === false || $prep_time <= 0) {
        die("Error: Preparation time must be a positive number.");
    }

    // --- 2. Prepare SQL INSERT Query ---
    // Use prepared statements (?) for security against SQL injection
    $sql = "INSERT INTO recipes (name, cuisine, prep_time, ingredients) VALUES (?, ?, ?, ?)";
    
    try {
        $stmt = $pdo->prepare($sql);
        
        // Execute the statement, binding the variables to the placeholders
        $stmt->execute([$name, $cuisine, $prep_time, $ingredients]);
        
        // --- 3. Redirect on Success ---
        // Redirect back to the main recipe list after successful insertion
        header("Location: index.html?status=success");
        exit();
        
    } catch (PDOException $e) {
        // Handle database errors
        die("ERROR: Could not execute query: " . $e->getMessage());
    }

} else {
    // If the user tries to access this page directly, redirect them to the add form
    header("Location: add_recipe.html");
    exit();
}
?>