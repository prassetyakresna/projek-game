const tabs = document.querySelectorAll('.nav-tab');
const sections = document.querySelectorAll('.kompetensi-section');
const prevBtn = document.querySelector('.prev-btn');
const nextBtn = document.querySelector('.next-btn');
let currentIndex = 0;

function showSection(index) {
  tabs.forEach(tab => tab.classList.remove('active'));
  sections.forEach(section => section.classList.remove('active'));

  tabs[index].classList.add('active');
  sections[index].classList.add('active');
  currentIndex = index;
  
  document.querySelector('.kompetensi-content').scrollTo({
    top: 0,
    behavior: 'smooth'
  });
}

tabs.forEach((tab, index) => {
  tab.addEventListener('click', () => {
    showSection(index);
  });
});

prevBtn.addEventListener('click', () => {
  currentIndex = (currentIndex - 1 + sections.length) % sections.length;
  showSection(currentIndex);
});

nextBtn.addEventListener('click', () => {
  currentIndex = (currentIndex + 1) % sections.length;
  showSection(currentIndex);
});

showSection(0);
