function togglePassword(inputId) {
  const input = document.getElementById(inputId);
  const button = input.parentElement.querySelector('.toggle-password');
  
  if (input.type === 'password') {
    input.type = 'text';
    button.textContent = '🙈';
  } else {
    input.type = 'password';
    button.textContent = '👁️';
  }
}

const passwordInput = document.getElementById('password');
if (passwordInput) {
  passwordInput.addEventListener('input', function() {
    const password = this.value;
    const strengthFill = document.getElementById('strengthFill');
    const strengthText = document.getElementById('strengthText');
    
    let strength = 0;
    
    if (password.length >= 8) strength += 25;
    if (password.length >= 12) strength += 15;
    if (/[a-z]/.test(password)) strength += 15;
    if (/[A-Z]/.test(password)) strength += 15;
    if (/[0-9]/.test(password)) strength += 15;
    if (/[^a-zA-Z0-9]/.test(password)) strength += 15;
    
    strengthFill.style.width = strength + '%';
    
    if (strength < 40) {
      strengthText.textContent = 'Lemah';
      strengthText.style.color = '#f44336';
    } else if (strength < 70) {
      strengthText.textContent = 'Sedang';
      strengthText.style.color = '#ff9800';
    } else {
      strengthText.textContent = 'Kuat';
      strengthText.style.color = '#4caf50';
    }
  });
}

const registerForm = document.getElementById('registerForm');
if (registerForm) {
  registerForm.addEventListener('submit', function(e) {
    e.preventDefault();
    
    const fullname = document.getElementById('fullname').value;
    const email = document.getElementById('email').value;
    const username = document.getElementById('username').value;
    const password = document.getElementById('password').value;
    const confirmPassword = document.getElementById('confirm-password').value;
    const terms = document.getElementById('terms').checked;
    
    if (password !== confirmPassword) {
      alert('Password dan konfirmasi password tidak cocok!');
      return;
    }
    
    if (!terms) {
      alert('Anda harus menyetujui syarat dan ketentuan!');
      return;
    }
    
    const submitBtn = this.querySelector('button[type="submit"]');
    submitBtn.innerHTML = '<span class="btn-icon">⏳</span><span class="btn-text">Mendaftar...</span>';
    submitBtn.disabled = true;
    
    setTimeout(() => {
      alert('Pendaftaran berhasil!\n\nNama: ' + fullname + '\nEmail: ' + email + '\nUsername: ' + username);
      window.location.href = 'login.html';
    }, 1500);
  });
}
