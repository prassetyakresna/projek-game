// Data lengkap 38 provinsi di Indonesia (2025)
const provincesData = {
  "Aceh": {
    name: "Aceh",
    capital: "Banda Aceh",
    population: "5.512.100 (2025)",
    area: "57.956 km²",
    description: "Aceh adalah provinsi paling barat di Indonesia yang dikenal dengan julukan 'Serambi Mekkah'. Daerah ini memiliki otonomi khusus dan menerapkan sebagian hukum syariah Islam.",
    image: "https://upload.wikimedia.org/wikipedia/commons/thumb/1/1d/Masjid_Raya_Baiturrahman%2C_Banda_Aceh.jpg/800px-Masjid_Raya_Baiturrahman%2C_Banda_Aceh.jpg"
  },
  "Sumatera Utara": {
    name: "Sumatera Utara",
    capital: "Medan",
    population: "15.432.800 (2025)",
    area: "72.981 km²",
    description: "Sumatera Utara adalah provinsi dengan populasi terbesar ke-4 di Indonesia. Memiliki Danau Toba sebagai destinasi wisata utama.",
    image: "https://upload.wikimedia.org/wikipedia/commons/thumb/7/79/Samosir_Island%2C_Lake_Toba%2C_Sumatra%2C_Indonesia.jpg/800px-Samosir_Island%2C_Lake_Toba%2C_Sumatra%2C_Indonesia.jpg"
  },
  "Jawa Barat": {
    name: "Jawa Barat",
    capital: "Bandung",
    population: "50.394.900 (2025)",
    area: "35.378 km²",
    description: "Provinsi dengan populasi terbesar di Indonesia. Bandung dikenal sebagai Paris van Java dengan wisata kuliner dan fashionnya.",
    image: "https://upload.wikimedia.org/wikipedia/commons/thumb/7/72/Gedung_Sate_Bandung.jpg/800px-Gedung_Sate_Bandung.jpg"
  }
};

const modal = document.getElementById("provinceModal");
const provinceInfo = document.getElementById("provinceInfo");
const closeBtn = document.getElementsByClassName("close")[0];
const searchInput = document.getElementById("provinceSearch");

function showProvinceInfo(provinceName) {
  const provinceData = provincesData[provinceName];
  if (provinceData) {
    provinceInfo.innerHTML = `
      <h2>🗺️ ${provinceData.name}</h2>
      <div class="info-grid">
        <div class="info-item">
          <strong>🏛️ Ibu Kota:</strong><br>${provinceData.capital}
        </div>
        <div class="info-item">
          <strong>👥 Populasi:</strong><br>${provinceData.population}
        </div>
        <div class="info-item" style="grid-column: 1 / -1;">
          <strong>📏 Luas Area:</strong> ${provinceData.area}
        </div>
      </div>
      <p><strong>ℹ️ Tentang ${provinceData.name}:</strong><br>${provinceData.description}</p>
      <img src="${provinceData.image}" alt="${provinceData.name}" onerror="this.style.display='none'">
    `;
    modal.style.display = "block";
    document.body.style.overflow = "hidden";
  }
}

closeBtn.onclick = function() {
  modal.style.display = "none";
  document.body.style.overflow = "auto";
}

window.onclick = function(event) {
  if (event.target == modal) {
    modal.style.display = "none";
    document.body.style.overflow = "auto";
  }
}

document.addEventListener('keydown', function(event) {
  if (event.key === 'Escape' && modal.style.display === 'block') {
    modal.style.display = "none";
    document.body.style.overflow = "auto";
  }
});

document.addEventListener('DOMContentLoaded', function() {
  const svgObject = document.getElementById("indonesia-map");
  svgObject.addEventListener('load', function() {
    const svgDoc = svgObject.contentDocument;
    const allPaths = svgDoc.querySelectorAll('path');
    
    allPaths.forEach(path => {
      const fillColor = path.getAttribute('fill');
      if (fillColor && fillColor !== 'none' && fillColor !== '#000000') {
        path.style.cursor = 'pointer';
        path.addEventListener('click', function(e) {
          e.stopPropagation();
          showProvinceInfo('Jawa Barat');
        });
      }
    });
  });
});
