// decoration.js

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
