document.addEventListener('DOMContentLoaded', function() {
  loadMateriFromDB();
  
  const tabs = document.querySelectorAll('.subject-tab');
  const sections = document.querySelectorAll('.content-section');
  const prevBtn = document.querySelector('.prev-button');
  const nextBtn = document.querySelector('.next-button');
  const currentPage = document.querySelector('.current-page');
  const totalPages = document.querySelector('.total-pages');
  
  let currentIndex = 0;
  totalPages.textContent = sections.length;

  function showSection(index) {
    tabs.forEach(tab => tab.classList.remove('active'));
    sections.forEach(section => section.classList.remove('active'));
    
    tabs[index].classList.add('active');
    sections[index].classList.add('active');
    currentIndex = index;
    currentPage.textContent = index + 1;
    
    prevBtn.disabled = index === 0;
    nextBtn.disabled = index === sections.length - 1;
  }

  tabs.forEach((tab, index) => {
    tab.addEventListener('click', () => {
      showSection(index);
    });
  });

  prevBtn.addEventListener('click', () => {
    if (currentIndex > 0) {
      showSection(currentIndex - 1);
    }
  });

  nextBtn.addEventListener('click', () => {
    if (currentIndex < sections.length - 1) {
      showSection(currentIndex + 1);
    }
  });

  showSection(0);
  
  const observerOptions = {
    threshold: 0.1
  };

  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add('animate');
      }
    });
  }, observerOptions);

  document.querySelectorAll('.knowledge-card').forEach(card => {
    observer.observe(card);
  });
});

async function loadMateriFromDB() {
  try {
    const response = await fetch('../../api/materi/get-materi.php');
    const result = await response.json();
    
    if (result.success && result.data.length > 0) {
      const categories = ['geografis', 'demografi', 'ekonomi', 'budaya'];
      
      categories.forEach(cat => {
        const section = document.getElementById(cat);
        if (!section) return;
        
        const materials = result.data.filter(m => m.category === cat);
        if (materials.length === 0) return;
        
        section.innerHTML = materials.map((mat, idx) => `
          <article class="knowledge-card ${idx % 2 === 0 ? 'primary' : 'secondary'}">
            <div class="card-header">
              <h2><i class="fas ${mat.icon || 'fa-book'}"></i> ${mat.title}</h2>
            </div>
            <div class="card-body">
              ${mat.content}
            </div>
          </article>
        `).join('');
      });
    }
  } catch (error) {
    console.log('Using default content');
  }
}
