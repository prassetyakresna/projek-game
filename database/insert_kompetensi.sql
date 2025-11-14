-- Hapus data kompetensi yang ada
DELETE FROM competency_details;
DELETE FROM competencies;

-- Reset auto increment
ALTER TABLE competencies AUTO_INCREMENT = 1;
ALTER TABLE competency_details AUTO_INCREMENT = 1;

-- INSERT KOMPETENSI
INSERT INTO competencies (type, title, description, order_number) VALUES
('standar_kompetensi', 'Standar Kompetensi', '<p class="section-text">Memahami karakteristik dan potensi provinsi-provinsi di Indonesia sebagai bagian dari pembelajaran geografi sosial, termasuk aspek fisik, sosial, budaya, dan ekonomi.</p><p class="section-text">Kompetensi ini mencakup pemahaman mendalam tentang keragaman wilayah Indonesia dan bagaimana karakteristik geografis mempengaruhi kehidupan masyarakat di setiap provinsi.</p><p class="section-text">Siswa diharapkan mampu mengintegrasikan pengetahuan geografis dengan konteks sosial-budaya untuk membangun pemahaman holistik tentang Indonesia sebagai negara kepulauan terbesar di dunia.</p>', 1),

('kompetensi_dasar', 'Kompetensi Dasar', '<p class="section-text">Mengidentifikasi karakteristik geografis, budaya, dan sumber daya alam setiap provinsi di Indonesia untuk meningkatkan pemahaman tentang keberagaman nasional dan pengembangan potensi daerah.</p>', 2),

('indikator', 'Indikator Pencapaian Kompetensi', '<p class=section-text">Siswa mampu mengidentifikasi, menganalisis, dan mengevaluasi karakteristik provinsi di Indonesia dengan berbagai aspek kognitif, psikomotorik, dan afektif.</p>', 3),

('tujuan_pembelajaran', 'Tujuan Pembelajaran', '<p class="section-text">Setelah mengikuti pembelajaran ini, siswa diharapkan mampu:</p>', 4);

-- INSERT DETAIL STANDAR KOMPETENSI
INSERT INTO competency_details (competency_id, sub_title, content, order_number) VALUES
(1, 'Aspek Geografis', 'Memahami letak astronomis, geologis, dan strategis setiap provinsi', 1),
(1, 'Aspek Demografis', 'Menganalisis komposisi penduduk, kepadatan, dan persebaran', 2),
(1, 'Aspek Ekonomi', 'Mengenal potensi sumber daya dan sektor unggulan', 3),
(1, 'Aspek Sosial-Budaya', 'Menghargai keberagaman suku, bahasa, dan tradisi', 4),
(1, 'Aspek Lingkungan', 'Memahami keanekaragaman hayati dan ekosistem', 5);

-- INSERT DETAIL KOMPETENSI DASAR
INSERT INTO competency_details (competency_id, sub_title, content, order_number) VALUES
(2, '1. Kompetensi Pengetahuan (Knowledge)', '<ul class="section-list"><li>Mengidentifikasi 38 provinsi di Indonesia beserta ibu kota dan letak geografisnya</li><li>Menjelaskan karakteristik fisik wilayah (topografi, iklim, flora, fauna)</li><li>Memahami sejarah pembentukan dan perkembangan setiap provinsi</li><li>Mengenal simbol-simbol daerah (lambang, bendera, lagu daerah)</li><li>Menganalisis kondisi geografis dan pengaruhnya terhadap kehidupan</li></ul>', 1),

(2, '2. Kompetensi Keterampilan (Skills)', '<ul class="section-list"><li>Membaca dan menginterpretasi peta Indonesia dengan akurat</li><li>Mengumpulkan dan mengolah data geografis dari berbagai sumber</li><li>Membuat presentasi multimedia tentang provinsi tertentu</li><li>Melakukan observasi dan analisis perbandingan antarprovinsi</li><li>Menyusun laporan penelitian sederhana tentang potensi daerah</li></ul>', 2),

(2, '3. Kompetensi Sikap (Attitude)', '<ul class="section-list"><li>Menghargai keberagaman budaya dan suku bangsa Indonesia</li><li>Mengembangkan rasa cinta tanah air dan bangga sebagai warga Indonesia</li><li>Menunjukkan sikap toleransi terhadap perbedaan</li><li>Peduli terhadap pelestarian lingkungan dan budaya lokal</li><li>Berpartisipasi aktif dalam menjaga persatuan dan kesatuan bangsa</li></ul>', 3);

-- INSERT DETAIL INDIKATOR
INSERT INTO competency_details (competency_id, sub_title, content, order_number) VALUES
(3, 'A. Indikator Kognitif', '<ul class="section-list"><li><strong>C1 (Mengingat):</strong> Menyebutkan nama 38 provinsi dan ibu kotanya dengan benar</li><li><strong>C2 (Memahami):</strong> Menjelaskan letak geografis dan batas wilayah setiap provinsi</li><li><strong>C3 (Menerapkan):</strong> Menggunakan peta untuk menunjukkan lokasi provinsi tertentu</li><li><strong>C4 (Menganalisis):</strong> Menganalisis hubungan kondisi geografis dengan aktivitas ekonomi</li><li><strong>C5 (Mengevaluasi):</strong> Menilai potensi dan tantangan pembangunan di setiap provinsi</li><li><strong>C6 (Mencipta):</strong> Merancang program pengembangan potensi daerah</li></ul>', 1),

(3, 'B. Indikator Psikomotorik', '<ul class="section-list"><li>Menggambar peta Indonesia dan menandai lokasi provinsi dengan tepat</li><li>Membuat maket atau diorama yang menggambarkan karakteristik provinsi</li><li>Mempresentasikan hasil penelitian dengan percaya diri</li><li>Melakukan simulasi perdagangan antarprovinsi</li><li>Membuat video dokumenter tentang keunikan suatu provinsi</li></ul>', 2),

(3, 'C. Indikator Afektif', '<ul class="section-list"><li>Menunjukkan antusiasme dalam mempelajari keberagaman Indonesia</li><li>Berpartisipasi aktif dalam diskusi kelompok</li><li>Menghormati pendapat teman yang berbeda</li><li>Menunjukkan kepedulian terhadap isu-isu lingkungan dan sosial</li><li>Mengapresiasi karya seni dan budaya dari berbagai daerah</li></ul>', 3),

(3, 'D. Indikator Keterampilan Abad 21', '<ul class="section-list"><li><strong>Critical Thinking:</strong> Menganalisis data demografis dan ekonomi provinsi</li><li><strong>Creativity:</strong> Membuat infografis menarik tentang provinsi</li><li><strong>Communication:</strong> Mempresentasikan hasil penelitian dengan efektif</li><li><strong>Collaboration:</strong> Bekerja sama dalam proyek kelompok</li><li><strong>Digital Literacy:</strong> Menggunakan teknologi untuk riset dan presentasi</li></ul>', 4);

-- INSERT DETAIL TUJUAN PEMBELAJARAN
INSERT INTO competency_details (competency_id, sub_title, content, order_number) VALUES
(4, '1. Tujuan Pembelajaran Umum', '<ul class="section-list"><li>Memahami dan menghargai keberagaman provinsi di Indonesia sebagai kekayaan bangsa</li><li>Mengembangkan wawasan kebangsaan dan cinta tanah air</li><li>Membangun kesadaran akan pentingnya persatuan dalam keberagaman</li><li>Mengenali potensi dan tantangan pembangunan di setiap provinsi</li></ul>', 1),

(4, '2. Tujuan Pembelajaran Khusus', '<ul class="section-list"><li>Menyebutkan dan menunjukkan lokasi 38 provinsi di Indonesia pada peta dengan akurasi 100%</li><li>Mengidentifikasi minimal 5 karakteristik unik dari setiap provinsi</li><li>Menjelaskan 3 potensi unggulan (sumber daya alam, budaya, pariwisata) setiap provinsi</li><li>Membandingkan karakteristik geografis minimal 3 provinsi dari pulau berbeda</li><li>Menganalisis hubungan antara kondisi geografis dengan mata pencaharian penduduk</li><li>Membuat peta konsep yang menghubungkan aspek geografis, ekonomi, dan budaya</li><li>Menyajikan presentasi multimedia tentang satu provinsi pilihan (minimal 10 menit)</li><li>Menulis esai perbandingan antara dua provinsi (minimal 500 kata)</li><li>Merancang rencana perjalanan wisata edukatif ke 5 provinsi</li><li>Membuat infografis yang menampilkan data statistik provinsi</li></ul>', 2),

(4, '3. Capaian Pembelajaran Terukur', '<ul class="section-list"><li><strong>Pengetahuan:</strong> Skor minimal 80 pada tes pengetahuan provinsi Indonesia</li><li><strong>Keterampilan:</strong> Mampu membuat presentasi dengan rating minimal "Baik"</li><li><strong>Sikap:</strong> Menunjukkan partisipasi aktif dalam minimal 80% kegiatan pembelajaran</li><li><strong>Proyek:</strong> Menyelesaikan proyek akhir dengan nilai minimal B</li></ul>', 3),

(4, '4. Kompetensi Lintas Kurikulum', '<ul class="section-list"><li><strong>Bahasa Indonesia:</strong> Menulis laporan dan presentasi dengan bahasa yang baik dan benar</li><li><strong>Matematika:</strong> Mengolah data statistik dan membuat grafik</li><li><strong>Seni Budaya:</strong> Mengapresiasi kesenian dan arsitektur tradisional</li><li><strong>IPA:</strong> Memahami keanekaragaman hayati dan ekosistem</li><li><strong>Teknologi:</strong> Menggunakan aplikasi digital untuk riset dan presentasi</li></ul>', 4);
