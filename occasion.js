// occasion.js

// SweetAlert2 Toast
const Toast = Swal.mixin({
  toast: true,
  position: 'top-end',
  showConfirmButton: false,
  timer: 2000,
  timerProgressBar: true,
  didOpen: (toast) => {
    toast.addEventListener('mouseenter', Swal.stopTimer);
    toast.addEventListener('mouseleave', Swal.resumeTimer);
  }
});

// Helper: check login status
function isLoggedIn() {
  return document.body.classList.contains('logged-in');
}

// Pagination function
function paginateCards(containerId, paginationId, cardsPerPage = 3) {
  const container = document.getElementById(containerId);
  if (!container) return;
  const cards = container.querySelectorAll('.card-item');
  const pagination = document.getElementById(paginationId);
  const totalPages = Math.ceil(cards.length / cardsPerPage);

  function showPage(page) {
    const start = (page - 1) * cardsPerPage;
    const end = start + cardsPerPage;

    cards.forEach((card, index) => {
      card.style.display = (index >= start && index < end) ? '' : 'none';
    });

    if (pagination) {
      pagination.innerHTML = '';
      for (let i = 1; i <= totalPages; i++) {
        const li = document.createElement('li');
        li.className = `page-item ${i === page ? 'active' : ''}`;
        li.innerHTML = `<a class="page-link" href="#">${i}</a>`;
        li.addEventListener('click', (e) => {
          e.preventDefault();
          showPage(i);
        });
        pagination.appendChild(li);
      }
    }
  }

  if (cards.length > 0) showPage(1);
}

document.addEventListener('DOMContentLoaded', () => {
  // Find all containers with id starting with 'cards-'
  const containers = document.querySelectorAll('[id^="cards-"]');
  containers.forEach(container => {
    const containerId = container.id;
    const paginationId = 'pagination-' + containerId.slice(6); // replace 'cards-' with 'pagination-'
    paginateCards(containerId, paginationId, 3); // 3 cards per page
  });
});

// Add to Bag & Favorite logic (AJAX)
document.addEventListener('click', function (e) {
  // --- Handle Add to Bag ---
  const cartBtn = e.target.closest('.add-to-cart-btn');
  if (cartBtn) {
    e.preventDefault();

    if (!isLoggedIn()) {
      Swal.fire({
        title: 'Sign In Required',
        html: 'Please <a href="sign.php" class="text-pink fw-bold" style="text-decoration:underline;">sign in</a> to add to your bag',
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
    fetch('add_to_cart.php', {
      method: 'POST',
      headers: {'Content-Type': 'application/x-www-form-urlencoded'},
      body: 'product_id=' + encodeURIComponent(productId)
    })
        .then(response => response.json())
        .then(data => {
          if (data.status === 'success') {
            Toast.fire({
              icon: 'success',
              title: 'Added to bag!'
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

    return;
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
        html: 'Please <a href="sign.php" class="text-pink fw-bold" style="text-decoration:underline;">sign in</a> to save favorites',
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
    return;
  }
});
