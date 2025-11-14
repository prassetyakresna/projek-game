// Chart Loading Animation
document.addEventListener('DOMContentLoaded', function() {
    // Add loading spinner to all chart containers
    const chartContainers = document.querySelectorAll('.card-body canvas');
    
    chartContainers.forEach(canvas => {
        const parent = canvas.parentElement;
        parent.style.position = 'relative';
        parent.style.minHeight = '350px';
        canvas.style.height = '350px';
        
        // Create loading overlay
        const loadingDiv = document.createElement('div');
        loadingDiv.className = 'chart-loading';
        loadingDiv.innerHTML = `
            <div class="spinner"></div>
            <p>Memuat data...</p>
        `;
        parent.insertBefore(loadingDiv, canvas);
        
        // Hide canvas initially
        canvas.style.opacity = '0';
        
        // Remove loading when chart is ready
        const observer = new MutationObserver(() => {
            if (canvas.style.display !== 'none') {
                setTimeout(() => {
                    loadingDiv.style.opacity = '0';
                    canvas.style.opacity = '1';
                    setTimeout(() => {
                        if (loadingDiv.parentNode) loadingDiv.remove();
                    }, 300);
                }, 800);
                observer.disconnect();
            }
        });
        
        observer.observe(canvas, { attributes: true, attributeFilter: ['style'] });
    });
    
    // Add stagger animation to stat cards
    const statCards = document.querySelectorAll('.stat-card');
    statCards.forEach((card, index) => {
        card.style.animationDelay = `${index * 0.1}s`;
    });
    
    // Add stagger animation to chart cards
    const chartCards = document.querySelectorAll('.chart-card');
    chartCards.forEach((card, index) => {
        card.style.animationDelay = `${index * 0.15}s`;
    });
    
    // Smooth scroll for links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
    
    // Add tooltip functionality
    const badges = document.querySelectorAll('.stat-badge, .rank-badge, .level-badge');
    badges.forEach(badge => {
        badge.addEventListener('mouseenter', function() {
            this.style.transform = 'scale(1.1)';
        });
        badge.addEventListener('mouseleave', function() {
            this.style.transform = 'scale(1)';
        });
    });
    
    // Auto-refresh stats every 5 minutes
    setInterval(() => {
        console.log('Auto-refreshing dashboard stats...');
        location.reload();
    }, 300000); // 5 minutes
    
    // Add real-time clock
    function updateClock() {
        const now = new Date();
        const timeString = now.toLocaleTimeString('id-ID', {
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit'
        });
        const dateString = now.toLocaleDateString('id-ID', {
            weekday: 'long',
            year: 'numeric',
            month: 'long',
            day: 'numeric'
        });
        
        // Update if clock element exists
        const clockElement = document.getElementById('dashboard-clock');
        if (clockElement) {
            clockElement.innerHTML = `
                <div class="time">${timeString}</div>
                <div class="date">${dateString}</div>
            `;
        }
    }
    
    updateClock();
    setInterval(updateClock, 1000);
});

// Add CSS for loading animation
const style = document.createElement('style');
style.textContent = `
    .chart-loading {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        text-align: center;
        z-index: 10;
        transition: opacity 0.3s ease;
    }
    
    .spinner {
        width: 50px;
        height: 50px;
        margin: 0 auto 1rem;
        border: 4px solid rgba(139, 195, 74, 0.2);
        border-top: 4px solid #8bc34a;
        border-radius: 50%;
        animation: spin 1s linear infinite;
    }
    
    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }
    
    .chart-loading p {
        color: #aed581;
        font-size: 0.9rem;
        margin: 0;
    }
    
    .card-body canvas {
        transition: opacity 0.5s ease;
    }
    
    .stat-badge, .rank-badge, .level-badge {
        transition: transform 0.2s ease;
        cursor: default;
    }
    

    

`;
document.head.appendChild(style);
