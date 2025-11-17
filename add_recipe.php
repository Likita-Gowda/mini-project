<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add New Recipe</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* Basic styling for the form page */
        .form-container {
            max-width: 600px;
            margin: 50px auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        input[type="text"], input[type="number"], textarea, select {
            width: 100%;
            padding: 10px;
            margin-bottom: 20px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box; /* Ensures padding doesn't affect total width */
        }
        button {
            background-color: #28a745;
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
        }
        button:hover {
            background-color: #218838;
        }
    </style>
</head>
<body>
    <header>
        <h1>🍽️ Add a New Recipe</h1>
    </header>

    <div class="form-container">
        <form action="create_recipe.php" method="POST">
            
            <label for="name">Recipe Name:</label>
            <input type="text" id="name" name="name" required>

            <label for="cuisine">Cuisine:</label>
            <select id="cuisine" name="cuisine" required>
                <option value="">-- Select Cuisine --</option>
                <option value="Italian">Italian</option>
                <option value="Asian">Asian</option>
                <option value="Mexican">Mexican</option>
                <option value="Mediterranean">Mediterranean</option>
                <option value="Other">Other</option>
            </select>

            <label for="prep_time">Preparation Time (minutes):</label>
            <input type="number" id="prep_time" name="prep_time" required min="1">

            <label for="ingredients">Ingredients (Comma-separated, e.g., pasta, tomatoes, garlic):</label>
            <textarea id="ingredients" name="ingredients" rows="4" required></textarea>

            <button type="submit" name="submit">Save Recipe</button>
            <a href="index.html" style="margin-left: 15px;">Back to Recipes</a>
        </form>
    </div>
</body>
</html>