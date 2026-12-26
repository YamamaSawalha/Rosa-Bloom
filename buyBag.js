document.addEventListener('DOMContentLoaded', () => {
  const totalQty = document.getElementById('total-qty');
  const totalPrice = document.getElementById('total-price');
  const popup = document.getElementById('image-popup');
  const popupImg = document.getElementById('popup-img');
  const closePopup = document.querySelector('.close-popup');

  function recalculateTotals() {
    let qtySum = 0;
    let priceSum = 0;
    document.querySelectorAll('.cart-item').forEach(item => {
      const qty = parseInt(item.querySelector('.qty').textContent);
      const price = parseFloat(item.getAttribute('data-price'));
      qtySum += qty;
      priceSum += qty * price;
    });
    totalQty.textContent = qtySum;
    totalPrice.textContent = priceSum.toFixed(2);
  }

  document.querySelectorAll('.cart-item').forEach(cartItem => {
    const qtySpan = cartItem.querySelector('.qty');
    const plusBtn = cartItem.querySelector('.plus-btn');
    const minusBtn = cartItem.querySelector('.minus-btn');
    const deleteBtn = cartItem.querySelector('.delete-btn');
    const eyeBtn = cartItem.querySelector('.eye-btn');
    const cartId = cartItem.getAttribute('data-cart-id');

    plusBtn.addEventListener('click', () => {
      let qty = parseInt(qtySpan.textContent);
      qty++;
      qtySpan.textContent = qty;
      recalculateTotals();
      // AJAX call to update quantity in DB
      fetch('update_cart.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: `cart_id=${cartId}&quantity=${qty}`
      });
    });

    minusBtn.addEventListener('click', () => {
      let qty = parseInt(qtySpan.textContent);
      if (qty > 1) {
        qty--;
        qtySpan.textContent = qty;
        recalculateTotals();
        // AJAX call to update quantity in DB
        fetch('update_cart.php', {
          method: 'POST',
          headers: {'Content-Type': 'application/x-www-form-urlencoded'},
          body: `cart_id=${cartId}&quantity=${qty}`
        });
      }
    });

    deleteBtn.addEventListener('click', () => {
      cartItem.remove();
      recalculateTotals();
      // AJAX call to remove item from DB
      fetch('delete_cart_item.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: `cart_id=${cartId}`
      });
    });

    eyeBtn.addEventListener('click', () => {
      popupImg.src = cartItem.querySelector('img').src;
      popup.style.display = 'flex';
    });
  });

  closePopup.addEventListener('click', () => {
    popup.style.display = 'none';
  });

  popup.addEventListener('click', e => {
    if (e.target === popup) {
      popup.style.display = 'none';
    }
  });

  // BUY button logic
  const checkoutForm = document.getElementById('checkout-form');
  if (checkoutForm) {
    checkoutForm.addEventListener('submit', function(e) {
      e.preventDefault();

      const city = document.getElementById('city').value.trim();
      const street = document.getElementById('street').value.trim();
      const delivery_date = document.getElementById('delivery-date').value;
      const notes = document.getElementById('notes').value.trim();

      if (!city || !street || !delivery_date) {
        Swal.fire('Error', 'Please fill in all delivery information.', 'error');
        return;
      }

      // Gather cart items from DOM (in case user changed quantities)
      let items = [];
      document.querySelectorAll('.cart-item').forEach(item => {
        items.push({
          product_id: item.getAttribute('data-product-id'),
          quantity: parseInt(item.querySelector('.qty').textContent),
          price: parseFloat(item.getAttribute('data-price'))
        });
      });
      if (items.length === 0) {
        Swal.fire('Cart Empty', 'Your cart is empty.', 'info');
        return;
      }

      const data = {
        city,
        street,
        delivery_date,
        notes,
        items
      };

      fetch('place_order.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify(data)
      })
          .then(res => res.json())
          .then(resp => {
            if (resp.success) {
              Swal.fire('Order Placed!', 'Your order has been placed successfully!', 'success')
                  .then(() => window.location.reload());
            } else {
              Swal.fire('Error', resp.message || 'Failed to place order.', 'error');
            }
          });
    });
  }
});
