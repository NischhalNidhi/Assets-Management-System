// Search Page Logic
document.addEventListener('DOMContentLoaded', () => {

    // Toggle Advanced Filters
    const toggleBtn = document.getElementById('toggleAdv');
    const advFilters = document.getElementById('advancedFilters');

    if (toggleBtn && advFilters) {
        toggleBtn.addEventListener('click', () => {
            if (advFilters.style.display === 'none') {
                advFilters.style.display = 'block';
            } else {
                advFilters.style.display = 'none';
            }
        });
    }

    // Autocomplete Logic
    const searchInput = document.getElementById('searchInput');
    const resultsContainer = document.getElementById('autocomplete-results');
    let debounceTimer;

    if (searchInput && resultsContainer) {
        searchInput.addEventListener('input', (e) => {
            const term = e.target.value.trim();

            clearTimeout(debounceTimer);

            if (term.length < 2) {
                resultsContainer.style.display = 'none';
                return;
            }

            debounceTimer = setTimeout(() => {
                fetch(`autocomplete.php?term=${encodeURIComponent(term)}`)
                    .then(response => response.json())
                    .then(data => {
                        resultsContainer.innerHTML = '';

                        if (data.length > 0) {
                            data.forEach(item => {
                                const div = document.createElement('div');
                                div.textContent = item;
                                div.style.padding = '10px';
                                div.style.cursor = 'pointer';
                                div.style.borderBottom = '1px solid var(--border-color)';
                                div.title = "Click to fill";

                                div.addEventListener('mouseover', () => {
                                    div.style.backgroundColor = 'var(--bg-color)';
                                });
                                div.addEventListener('mouseout', () => {
                                    div.style.backgroundColor = 'transparent';
                                });

                                div.addEventListener('click', () => {
                                    searchInput.value = item;
                                    resultsContainer.style.display = 'none';
                                    // Optional: Automatically submit form
                                    // document.getElementById('searchForm').submit();
                                });

                                resultsContainer.appendChild(div);
                            });
                            resultsContainer.style.display = 'block';
                        } else {
                            resultsContainer.style.display = 'none';
                        }
                    })
                    .catch(err => console.error('Autocomplete Error:', err));
            }, 300); // 300ms debounce
        });

        // Close autocomplete when clicking outside
        document.addEventListener('click', (e) => {
            if (e.target !== searchInput && e.target !== resultsContainer) {
                resultsContainer.style.display = 'none';
            }
        });
    }
});
