document.querySelectorAll('.heart-btn, .cart-btn').forEach(btn => {
  btn.addEventListener('click', async () => {
    const card = btn.closest('.product-card');
    const remove = btn.classList.contains('heart-btn');
    btn.disabled = true;
    try {
      const result = await fetch(remove ? 'remove_favorite.php' : 'add_to_cart.php', {
        method: 'POST', body: new URLSearchParams({product_id:card.dataset.id})
      });
      const data = await result.json();
      if (data.status !== 'success') throw new Error(data.message || 'Please try again.');
      if (remove) card.remove();
      else alert('Added to your cart.');
    } catch (error) { alert(error.message); }
    finally { btn.disabled = false; }
  });
});
// Eye (view image popup) button
document.querySelectorAll('.eye-btn').forEach(btn => {
  btn.addEventListener('click', function(event) {
    event.preventDefault();
    const card = this.closest('.product-card');
    const imgSrc = card.querySelector('img').src;
    document.getElementById('popup-img').src = imgSrc;
    document.getElementById('image-popup').style.display = 'flex';
  });
});

// Close popup logic
document.querySelector('.close-popup').addEventListener('click', function(event) {
  event.preventDefault();
  document.getElementById('image-popup').style.display = 'none';
});

// Close popup by clicking outside content
document.getElementById('image-popup').addEventListener('click', function(e) {
  if (e.target === this) {
    this.style.display = 'none';
  }
});
