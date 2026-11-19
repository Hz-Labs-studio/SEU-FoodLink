/**
 * SEU FoodLink - Search & Filter Interactions
 */

document.addEventListener('DOMContentLoaded', function() {
    const liveSearchInput = document.getElementById('live-search-input');
    const foodCards = document.querySelectorAll('.food-grid .food-card');

    if (liveSearchInput && foodCards.length > 0) {
        liveSearchInput.addEventListener('input', function() {
            const query = this.value.toLowerCase().trim();

            foodCards.forEach(card => {
                const name = (card.getAttribute('data-name') || '').toLowerCase();
                const desc = (card.getAttribute('data-desc') || '').toLowerCase();
                const hotel = (card.getAttribute('data-hotel') || '').toLowerCase();

                if (name.includes(query) || desc.includes(query) || hotel.includes(query)) {
                    card.style.display = '';
                } else {
                    card.style.display = 'none';
                }
            });
        });
    }
});
