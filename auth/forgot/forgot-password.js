const forgotPasswordForm = document.getElementById('forgotPasswordForm');
if (forgotPasswordForm) {
  forgotPasswordForm.addEventListener('submit', function(e) {
    e.preventDefault();
    
    const email = document.getElementById('email').value;
    
    const submitBtn = this.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;
    submitBtn.innerHTML = '<span class="btn-icon">⏳</span><span class="btn-text">Mengirim...</span>';
    submitBtn.disabled = true;
    
    setTimeout(() => {
      alert('Link reset password telah dikirim ke email:\n' + email + '\n\nSilakan cek inbox atau folder spam Anda.');
      submitBtn.innerHTML = originalText;
      submitBtn.disabled = false;
      this.reset();
    }, 1500);
  });
}
