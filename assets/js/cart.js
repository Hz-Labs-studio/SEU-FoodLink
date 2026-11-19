/**
 * SEU FoodLink - Shopping Cart Interactions
 * Handles Add to Cart, One-Hotel-Per-Order modal, and Quantity updates
 */

document.addEventListener('DOMContentLoaded', function() {
    // Intercept Add to Cart forms/buttons
    document.addEventListener('click', function(e) {
        const addBtn = e.target.closest('.btn-add-to-cart');
        if (!addBtn) return;

        e.preventDefault();
        const itemId = addBtn.getAttribute('data-item-id');
        const qty = addBtn.getAttribute('data-qty') || 1;

        addToCart(itemId, qty, false, addBtn);
    });

    // In-cart quantity adjusters
    const cartTable = document.querySelector('.cart-table-wrapper');
    if (cartTable) {
        cartTable.addEventListener('click', function(e) {
            const btn = e.target.closest('.btn-qty-adj');
            if (!btn) return;

            const itemId = btn.getAttribute('data-item-id');
            const delta  = parseInt(btn.getAttribute('data-delta'), 10);
            const input  = document.getElementById('qty-' + itemId);
            if (!input) return;

            let newQty = parseInt(input.value, 10) + delta;
            if (newQty < 1) {
                if (confirm('Remove this item from your cart?')) {
                    updateCartQty(itemId, 0);
                }
            } else {
                input.value = newQty;
                updateCartQty(itemId, newQty);
            }
        });
    }
});

/**
 * Add item to cart via AJAX
 */
function addToCart(itemId, quantity, forceNew = false, triggerBtn = null) {
    if (triggerBtn) {
        triggerBtn.disabled = true;
        triggerBtn.innerHTML = 'Adding...';
    }

    const formData = new FormData();
    formData.append('action', 'add');
    formData.append('item_id', itemId);
    formData.append('quantity', quantity);
    formData.append('ajax', '1');
    if (forceNew) {
        formData.append('force_new', '1');
    }

    // Determine correct cart-action.php URL based on current base path
    const cartUrl = window.SEU_CART_URL || 'cart-action.php';

    fetch(cartUrl, {
        method: 'POST',
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        if (triggerBtn) {
            triggerBtn.disabled = false;
            triggerBtn.innerHTML = '+ Add';
        }

        if (data.conflict) {
            // One hotel per order conflict! Show friendly modal
            showHotelConflictModal(data, itemId, quantity);
            return;
        }

        if (data.success) {
            showToast(data.message || 'Added to cart!', 'success');
            updateCartPill(data.cart_count);
        } else {
            showToast(data.message || 'Could not add to cart.', 'error');
        }
    })
    .catch(err => {
        if (triggerBtn) {
            triggerBtn.disabled = false;
            triggerBtn.innerHTML = '+ Add';
        }
        showToast('An error occurred. Please try again.', 'error');
    });
}

/**
 * Update quantity in cart
 */
function updateCartQty(itemId, quantity) {
    const formData = new FormData();
    formData.append('action', 'update');
    formData.append('item_id', itemId);
    formData.append('quantity', quantity);

    const cartUrl = window.SEU_CART_URL || 'cart-action.php';

    fetch(cartUrl, {
        method: 'POST',
        body: formData
    }).then(() => {
        window.location.reload();
    });
}

/**
 * Update cart count pill in desktop and mobile nav
 */
function updateCartPill(count) {
    const pills = document.querySelectorAll('.cart-pill-count, .bottom-nav-badge');
    pills.forEach(pill => {
        pill.textContent = count;
        pill.style.display = count > 0 ? 'inline-flex' : 'none';
    });
}

/**
 * Show One-Hotel-Per-Order Conflict Modal
 */
function showHotelConflictModal(data, itemId, quantity) {
    let modal = document.getElementById('hotel-conflict-modal');
    if (!modal) {
        modal = document.createElement('div');
        modal.id = 'hotel-conflict-modal';
        modal.className = 'modal-overlay';
        modal.innerHTML = `
            <div class="modal-content">
                <h3 style="margin-bottom: 12px; color: var(--color-primary);">Change Hotel Order?</h3>
                <p id="conflict-modal-desc" style="margin-bottom: 20px; font-size: 14px; color: var(--color-text-secondary);"></p>
                <div style="display: flex; justify-content: flex-end; gap: 10px;">
                    <button class="btn btn-outline" id="btn-cancel-conflict">Keep Previous Cart</button>
                    <button class="btn btn-primary" id="btn-confirm-conflict">Clear & Add New Food</button>
                </div>
            </div>
        `;
        document.body.appendChild(modal);

        modal.querySelector('#btn-cancel-conflict').addEventListener('click', function() {
            modal.classList.remove('active');
        });
    }

    const desc = modal.querySelector('#conflict-modal-desc');
    desc.textContent = `Your cart already contains food from ${data.existing_hotel_name}. An order can only contain items from one hotel. Would you like to clear your previous cart and start a new order with ${data.new_hotel_name}?`;

    const confirmBtn = modal.querySelector('#btn-confirm-conflict');
    // Clone button to strip old event listeners
    const newConfirmBtn = confirmBtn.cloneNode(true);
    confirmBtn.parentNode.replaceChild(newConfirmBtn, confirmBtn);

    newConfirmBtn.addEventListener('click', function() {
        modal.classList.remove('active');
        addToCart(itemId, quantity, true);
    });

    modal.classList.add('active');
}
