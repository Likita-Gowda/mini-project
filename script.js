document.addEventListener('DOMContentLoaded', () => {
    // Attach listeners to trigger the main search on change/input
    document.getElementById('search-input').addEventListener('input', updateRecipes);
    document.getElementById('cuisine-filter').addEventListener('change', updateRecipes);
    document.getElementById('time-filter').addEventListener('input', updateRecipes);
    
    // Attach listener for the unique feature (highlighting)
    document.getElementById('highlight-input').addEventListener('input', applyHighlight);

    // Initial call to load all recipes when the page loads
    updateRecipes(); 
});


/**
 * Gathers filter data, sends an AJAX request to search.php, and renders results.
 */
function updateRecipes() {
    const query = document.getElementById('search-input').value.trim();
    const cuisine = document.getElementById('cuisine-filter').value;
    const time = parseInt(document.getElementById('time-filter').value) || 0; 
    const resultsContainer = document.getElementById('recipe-results');
    
    // 1. Construct the URL for the PHP endpoint
    const apiUrl = `search.php?query=${encodeURIComponent(query)}&cuisine_filter=${cuisine}&time_max=${time}`;

    // 2. Fetch data (AJAX)
    fetch(apiUrl)
        .then(response => response.json())
        .then(data => {
            renderRecipes(data.recipes, resultsContainer);
            applyHighlight(); // Re-apply highlight after new recipes are rendered
        })
        .catch(error => {
            console.error('Error fetching data:', error);
            resultsContainer.innerHTML = '<p class="initial-message">An error occurred while fetching recipes.</p>';
        });
}

/**
 * Renders the recipe array into the HTML container.
 */
function renderRecipes(recipes, container) {
    container.innerHTML = ''; // Clear previous results

    if (recipes && recipes.length > 0) {
        recipes.forEach(recipe => {
            const card = document.createElement('div');
            card.classList.add('recipe-card');
            
            const ingredientsString = recipe.ingredients.join(', ');

            card.innerHTML = `
                <h3>${recipe.name}</h3>
                <p><strong>Cuisine:</strong> ${recipe.cuisine}</p>
                <p><strong>Prep Time:</strong> ${recipe.prep_time} min</p>
                <p><strong>Ingredients:</strong> <span class="ingredients-text">${ingredientsString}</span></p>
            `;
            container.appendChild(card);
        });
    } else {
        container.innerHTML = '<p class="initial-message">No recipes match your criteria. Try adjusting your search/filters!</p>';
    }
}


/**
 * Highlights a specific ingredient in the currently displayed recipes (frontend only).
 */
function applyHighlight() {
    const highlightTerm = document.getElementById('highlight-input').value.trim();
    const ingredientSpans = document.querySelectorAll('.ingredients-text');

    ingredientSpans.forEach(span => {
        // Store and reset to the clean, original text 
        let originalText = span.getAttribute('data-original-text') || span.innerHTML;
        span.setAttribute('data-original-text', originalText);
        
        span.innerHTML = originalText; 

        if (highlightTerm) {
            // Use a Regular Expression for case-insensitive global replacement
            const regex = new RegExp(`(${highlightTerm})`, 'gi');
            span.innerHTML = originalText.replace(regex, '<span class="highlight">$1</span>');
        }
    });
}