// DOM Elements
const signUpButton = document.getElementById('signUp');
const signInButton = document.getElementById('signIn');
const container1 = document.getElementById('container1');
const signupForm = document.getElementById('signupForm');
const signinForm = document.getElementById('signinForm');
const passwordResetLink = document.querySelector('#signinForm a[href="#"]');

// Panel Toggle Functionality
signUpButton.addEventListener('click', () => {
  container1.classList.add("right-panel-active");
});

signInButton.addEventListener('click', () => {
  container1.classList.remove("right-panel-active");
});

// Form Submission Handling
signupForm.addEventListener('submit', async (e) => {
  e.preventDefault();
  await handleFormSubmit(signupForm, 'signup');
});

signinForm.addEventListener('submit', async (e) => {
  e.preventDefault();
  await handleFormSubmit(signinForm, 'signin');
});

async function handleFormSubmit(form, action) {
  const submitButton = form.querySelector('button[type="submit"]');
  const originalText = submitButton.textContent;

  try {
    // Show loading state
    submitButton.disabled = true;
    submitButton.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Processing...';

    const formData = new FormData(form);
    formData.append(action, '1');

    const response = await fetch('sign.php', {
      method: 'POST',
      body: formData,
      headers: {
        'Accept': 'application/json'
      }
    });

    // First check if response is JSON
    const contentType = response.headers.get('content-type');
    if (!contentType || !contentType.includes('application/json')) {
      const text = await response.text();
      throw new Error(`Expected JSON but got: ${text.substring(0, 100)}...`);
    }

    const data = await response.json();

    // Handle admin AJAX login
    if (data.status === 'admin' && data.redirect) {
      window.location.href = data.redirect;
      return;
    }

    if (!response.ok) {
      throw new Error(data.message || 'Request failed');
    }

    if (data.status === 'success') {
      showAlert('success', data.message);

      if (action === 'signin') {
        localStorage.setItem('isLoggedIn', 'true');
        const username = form.querySelector('input[name="email"]')?.value.split('@')[0] || 'User';
        localStorage.setItem('username', username);

        setTimeout(() => window.location.href = 'index.php', 1500);
      } else {
        setTimeout(() => {
          container1.classList.remove("right-panel-active");
          form.reset();
        }, 1500);
      }
    } else {
      throw new Error(data.message || 'Operation failed');
    }
  } catch (error) {
    console.error('Error:', error);
    showAlert('error', error.message || 'An error occurred. Please try again.');
  } finally {
    submitButton.disabled = false;
    submitButton.textContent = originalText;
  }
}

// Password Reset Functionality
passwordResetLink.addEventListener('click', function(e) {
  e.preventDefault();
  const resetModal = new bootstrap.Modal(document.getElementById('passwordResetModal'));
  resetModal.show();
  resetModal._element.querySelector('#resetStep1').style.display = 'block';
  resetModal._element.querySelector('#resetStep2').style.display = 'none';
  resetModal._element.querySelector('#resetStep3').style.display = 'none';
  resetModal._element.querySelector('#resetNextBtn').textContent = 'Send Code';
  resetModal._element.querySelector('#resetEmail').value = '';
  resetModal._element.querySelector('#resetCode').value = '';
  resetModal._element.querySelector('#newPassword').value = '';
  resetModal._element.querySelector('#confirmPassword').value = '';
  resetModal._element.querySelector('#resetNextBtn').onclick = sendVerificationCode;
});

let resetEmail = '';

async function sendVerificationCode() {
  const emailInput = document.getElementById('resetEmail');
  const email = emailInput.value.trim();
  const btn = document.getElementById('resetNextBtn');
  const originalText = btn.textContent;

  if (!email || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
    showAlert('error', 'Please enter a valid email address');
    emailInput.focus();
    return;
  }

  try {
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Sending...';

    const response = await fetch('sign.php', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/x-www-form-urlencoded',
        'Accept': 'application/json'
      },
      body: `reset_request=1&email=${encodeURIComponent(email)}`
    });

    const data = await response.json();

    if (data.status === 'success') {
      resetEmail = email;
      document.getElementById('resetStep1').style.display = 'none';
      document.getElementById('resetStep2').style.display = 'block';
      document.getElementById('resetNextBtn').textContent = 'Verify Code';
      document.getElementById('resetNextBtn').onclick = verifyCode;
      document.getElementById('resetCode').focus();
    } else {
      throw new Error(data.message || 'Failed to send code');
    }
  } catch (error) {
    showAlert('error', error.message);
  } finally {
    btn.disabled = false;
    btn.textContent = originalText;
  }
}

async function verifyCode() {
  const codeInput = document.getElementById('resetCode');
  const code = codeInput.value.trim();
  const btn = document.getElementById('resetNextBtn');
  const originalText = btn.textContent;

  if (!code || code.length !== 6 || !/^\d+$/.test(code)) {
    showAlert('error', 'Please enter a valid 6-digit code');
    codeInput.focus();
    return;
  }

  try {
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Verifying...';

    const response = await fetch('sign.php', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/x-www-form-urlencoded',
        'Accept': 'application/json'
      },
      body: `verify_code=1&email=${encodeURIComponent(resetEmail)}&code=${code}`
    });

    const data = await response.json();

    if (data.status === 'success') {
      document.getElementById('resetStep2').style.display = 'none';
      document.getElementById('resetStep3').style.display = 'block';
      document.getElementById('resetNextBtn').textContent = 'Reset Password';
      document.getElementById('resetNextBtn').onclick = resetPassword;
      document.getElementById('newPassword').focus();
    } else {
      throw new Error(data.message || 'Invalid verification code');
    }
  } catch (error) {
    showAlert('error', error.message);
  } finally {
    btn.disabled = false;
    btn.textContent = originalText;
  }
}

async function resetPassword() {
  const newPasswordInput = document.getElementById('newPassword');
  const confirmPasswordInput = document.getElementById('confirmPassword');
  const newPassword = newPasswordInput.value;
  const confirmPassword = confirmPasswordInput.value;
  const code = document.getElementById('resetCode').value.trim();
  const btn = document.getElementById('resetNextBtn');
  const originalText = btn.textContent;

  if (newPassword.length < 8) {
    showAlert('error', 'Password must be at least 8 characters long');
    newPasswordInput.focus();
    return;
  }

  if (newPassword !== confirmPassword) {
    showAlert('error', 'Passwords do not match');
    confirmPasswordInput.focus();
    return;
  }

  try {
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Resetting...';

    const response = await fetch('sign.php', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/x-www-form-urlencoded',
        'Accept': 'application/json'
      },
      body: `reset_password=1&email=${encodeURIComponent(resetEmail)}&code=${code}&new_password=${encodeURIComponent(newPassword)}`
    });

    const data = await response.json();

    if (data.status === 'success') {
      bootstrap.Modal.getInstance(document.getElementById('passwordResetModal')).hide();
      showAlert('success', data.message);
      // Reset form
      document.getElementById('resetEmail').value = '';
      document.getElementById('resetCode').value = '';
      document.getElementById('newPassword').value = '';
      document.getElementById('confirmPassword').value = '';
    } else {
      throw new Error(data.message || 'Password reset failed');
    }
  } catch (error) {
    showAlert('error', error.message);
  } finally {
    btn.disabled = false;
    btn.textContent = originalText;
  }
}

// Alert Notification System
function showAlert(type, message) {
  const existingAlert = document.querySelector('.custom-alert');
  if (existingAlert) existingAlert.remove();

  const alert = document.createElement('div');
  alert.className = `custom-alert alert alert-${type === 'success' ? 'success' : 'danger'}`;
  alert.textContent = message;

  Object.assign(alert.style, {
    position: 'fixed',
    top: '20px',
    right: '20px',
    zIndex: '9999',
    minWidth: '300px',
    padding: '15px',
    borderRadius: '5px',
    boxShadow: '0 4px 8px rgba(0,0,0,0.1)',
    opacity: '0',
    transition: 'opacity 0.3s, transform 0.3s',
    transform: 'translateY(-20px)'
  });

  document.body.appendChild(alert);

  setTimeout(() => {
    alert.style.opacity = '1';
    alert.style.transform = 'translateY(0)';
  }, 10);

  setTimeout(() => {
    alert.style.opacity = '0';
    setTimeout(() => alert.remove(), 300);
  }, 5000);
}

// Initialize when DOM is loaded
document.addEventListener('DOMContentLoaded', () => {
  const urlParams = new URLSearchParams(window.location.search);
  if (urlParams.has('signup') && urlParams.get('signup') === 'success') {
    showAlert('success', 'Registration successful! Please sign in.');
    container1.classList.remove("right-panel-active");
  }
});
