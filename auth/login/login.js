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

function showModal(type, title, message, callback) {
  const modal = document.getElementById('customModal');
  const modalIcon = document.getElementById('modalIcon');
  const modalTitle = document.getElementById('modalTitle');
  const modalMessage = document.getElementById('modalMessage');
  const modalBtn = document.getElementById('modalBtn');
  const modalContent = modal.querySelector('.modal-content');
  
  modalTitle.textContent = title;
  modalMessage.textContent = message;
  
  if (type === 'success') {
    modalIcon.textContent = '✓';
    modalContent.className = 'modal-content success';
  } else {
    modalIcon.textContent = '✕';
    modalContent.className = 'modal-content error';
  }
  
  modal.style.display = 'flex';
  setTimeout(() => modal.classList.add('show'), 10);
  
  modalBtn.onclick = () => {
    modal.classList.remove('show');
    setTimeout(() => modal.style.display = 'none', 300);
    if (callback) callback();
  };
}

function showModal(type, title, message, callback) {
  const modal = document.getElementById('customModal');
  const modalIcon = document.getElementById('modalIcon');
  const modalTitle = document.getElementById('modalTitle');
  const modalMessage = document.getElementById('modalMessage');
  const modalBtn = document.getElementById('modalBtn');
  const modalContent = modal.querySelector('.modal-content');
  
  modalTitle.textContent = title;
  modalMessage.textContent = message;
  
  if (type === 'success') {
    modalIcon.textContent = '✓';
    modalContent.className = 'modal-content success';
  } else {
    modalIcon.textContent = '✕';
    modalContent.className = 'modal-content error';
  }
  
  modal.style.display = 'flex';
  setTimeout(() => modal.classList.add('show'), 10);
  
  modalBtn.onclick = () => {
    modal.classList.remove('show');
    setTimeout(() => modal.style.display = 'none', 300);
    if (callback) callback();
  };
}
