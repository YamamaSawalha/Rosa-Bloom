// flowers.js

document.addEventListener('DOMContentLoaded', function () {
  // Debug: Confirm script is loaded
  console.log('flowers.js loaded');

  // Check SweetAlert2 is available
  if (typeof Swal === 'undefined') {
    console.error('SweetAlert2 (Swal) is not loaded!');
    return;
  }

  // Toast notifications
  const Toast = Swal.mixin({
    toast: true,
    position: 'top-end',
    showConfirmButton: false,
    timer: 3000,
    timerProgressBar: true,
    didOpen: (toast) => {
      toast.addEventListener('mouseenter', Swal.stopTimer);
      toast.addEventListener('mouseleave', Swal.resumeTimer);
    }
  });

  // Filter functionality
  const typeFilter = document.getElementById('typeFilter');
  const colorFilter = document.getElementById('colorFilter');

  function filterCards() {
    const selectedType = typeFilter ? typeFilter.value.toLowerCase() : 'all';
    const selectedColor = colorFilter ? colorFilter.value.toLowerCase() : 'all';
    const cards = document.querySelectorAll('.option-card-wrapper');

    cards.forEach(card => {
      const cardType = card.getAttribute('data-type').toLowerCase();
      const cardColor = card.getAttribute('data-color').toLowerCase();

      const matchesType = selectedType === 'all' || selectedType === cardType;
      const matchesColor = selectedColor === 'all' || selectedColor === cardColor;

      card.style.display = (matchesType && matchesColor) ? 'block' : 'none';
    });
  }

  if (typeFilter) typeFilter.addEventListener('change', filterCards);
  if (colorFilter) colorFilter.addEventListener('change', filterCards);

  filterCards();

  // Helper: check login status (set PHP to render this class if logged in)
  function isLoggedIn() {
    return document.body.classList.contains('logged-in');
  }

  // Unified click handler for both favorites and add-to-cart
  document.addEventListener('click', function (e) {
    // --- Handle Add to Cart ---
    const cartBtn = e.target.closest('.add-to-cart-btn');
    if (cartBtn) {
      e.preventDefault();
      console.log('Add to Cart CLICKED!', cartBtn);

      if (!isLoggedIn()) {
        Swal.fire({
          title: 'Sign In Required',
          html: 'Please <a href="sign.php" class="text-pink">sign in</a> to add items to your cart',
          icon: 'info',
          showCancelButton: true,
          confirmButtonText: 'Sign In',
          cancelButtonText: 'Continue Browsing'
        }).then((result) => {
          if (result.isConfirmed) {
            window.location.href = 'sign.php?redirect=' + encodeURIComponent(window.location.pathname);
          }
        });
        return;
      }

      const productId = cartBtn.dataset.productId;
      const quantity = 1; // Or get from input if you have one

      fetch('add_to_cart.php', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'product_id=' + encodeURIComponent(productId) + '&quantity=' + encodeURIComponent(quantity)
      })
          .then(response => response.json())
          .then(data => {
            if (data.status === 'success') {
              Toast.fire({
                icon: 'success',
                title: data.message || 'Added to cart!'
              });
            } else {
              Toast.fire({
                icon: 'error',
                title: data.message || 'An error occurred'
              });
            }
          })
          .catch(error => {
            Toast.fire({
              icon: 'error',
              title: 'An error occurred'
            });
          });

      return; // Prevents further handling
    }

    // --- Handle Heart/Favorite ---
    const heartBtn = e.target.closest('.heart-btn');
    if (heartBtn) {
      e.preventDefault();
      const productId = heartBtn.dataset.productId;
      const icon = heartBtn.querySelector('i');

      if (!isLoggedIn()) {
        Swal.fire({
          title: 'Sign In Required',
          html: 'Please <a href="sign.php" class="text-pink fw-bold" style="text-decoration:underline;">sign in</a> to add to your bag',
          icon: 'info',
          showCancelButton: true,
          confirmButtonText: 'Sign In',
          cancelButtonText: 'Continue Browsing',
          customClass: {
            popup: 'rosa-bloom-theme',
            confirmButton: 'btn-pink',     // <-- THIS IS THE KEY LINE
            cancelButton: 'swal2-cancel'
          }
        });

        return;
      }

      // Determine if currently favorited
      const isFavorited = icon.classList.contains('fas');

      if (!isFavorited) {
        // Add to favorites
        fetch('add_favorite.php', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
          },
          body: `product_id=${encodeURIComponent(productId)}`
        })
            .then(response => response.json())
            .then(data => {
              if (data.status === 'success' || data.status === 'exists') {
                icon.classList.remove('far');
                icon.classList.add('fas', 'text-danger');
                Toast.fire({
                  icon: data.status === 'success' ? 'success' : 'info',
                  title: data.status === 'success' ? 'Added to favorites!' : 'Already in your favorites'
                });
              } else {
                throw new Error(data.message || 'Failed to add favorite');
              }
            })
            .catch(error => {
              Toast.fire({
                icon: 'error',
                title: error.message || 'An error occurred'
              });
            });
      } else {
        // Remove from favorites
        fetch('remove_favorite.php', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
          },
          body: `product_id=${encodeURIComponent(productId)}`
        })
            .then(response => response.json())
            .then(data => {
              if (data.status === 'success') {
                icon.classList.remove('fas', 'text-danger');
                icon.classList.add('far');
                Toast.fire({
                  icon: 'success',
                  title: 'Removed from favorites!'
                });
              } else {
                throw new Error(data.message || 'Failed to remove favorite');
              }
            })
            .catch(error => {
              Toast.fire({
                icon: 'error',
                title: error.message || 'An error occurred'
              });
            });
      }
      return; // Prevents further handling
    }

    // Add more handlers here if needed
  });
});
// Filter functionality for type and color
document.getElementById('typeFilter').addEventListener('change', filterCards);
document.getElementById('colorFilter').addEventListener('change', filterCards);

function filterCards() {
  const typeFilter = document.getElementById('typeFilter').value;
  const colorFilter = document.getElementById('colorFilter').value;
  const cards = document.querySelectorAll('.option-card-wrapper');

  cards.forEach(card => {
    const cardType = card.getAttribute('data-type');
    const cardColor = card.getAttribute('data-color');

    // Check if card matches type filter (or all)
    const matchesType = (typeFilter === 'all' || cardType === typeFilter);
    // Check if card matches color filter (or all)
    const matchesColor = (colorFilter === 'all' || cardColor === colorFilter);

    // Show card only if it matches both filters
    if (matchesType && matchesColor) {
      card.style.display = 'block';
    } else {
      card.style.display = 'none';
    }
  });
}
