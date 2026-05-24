<?php 
// Veritabanı bağlantı dosyamızı dahil ediyoruz
require_once 'db.php'; 

// Tüm verileri hocanın istediği gibi dinamik sorgularla çekiyoruz
$general_query = $db->query("SELECT * FROM general_info LIMIT 1")->fetch(PDO::FETCH_ASSOC);
$education_data = $db->query("SELECT * FROM education ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
$experience_data = $db->query("SELECT * FROM experience ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);

// Yetenekleri kategorilerine göre SQL'den filtreleyerek çekiyoruz
$skills_1 = $db->query("SELECT * FROM skills WHERE level = 1 ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
$skills_2 = $db->query("SELECT * FROM skills WHERE level = 2 ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
$skills_3 = $db->query("SELECT * FROM skills WHERE level = 3 ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
$skills_4 = $db->query("SELECT * FROM skills WHERE level = 4 ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($general_query['name_surname']); ?> - Bilgi Güvenliği & Siber Güvenlik Uzmanlığı</title>
    <meta name="description" content="Siber Güvenlik Öğrencisi Profesyonel Özgeçmiş ve Portfolyo Sitesi">
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Fira+Code:wght@300;400;500;700&family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
</head>
<body>

    <nav class="navbar">
        <div class="logo">
            <img src="profil.jpg" alt="<?php echo htmlspecialchars($general_query['name_surname']); ?>" class="nav-profile-img">
            <span data-text="<?php echo htmlspecialchars($general_query['name_surname']); ?>"><?php echo htmlspecialchars($general_query['name_surname']); ?></span>
        </div>
        <ul class="nav-links">
            <li><a href="#home" class="active">/home</a></li>
            <li><a href="#about">/hakkimda</a></li>
            <li><a href="#skills">/yetenekler</a></li>
            <li><a href="#resume">/ozgecmis</a></li>
            <li><a href="#contact">/iletisim</a></li>
        </ul>
        <div class="hamburger">
            <i class='bx bx-menu'></i>
        </div>
    </nav>

    <section id="home" class="hero">
        <div class="hero-content">
            <div class="terminal-header">
                <span class="user">sec-analyst@workspace</span><span class="prompt">:~$</span>
                <span class="typing-text">whoami</span>
            </div>
            <h1 class="hero-name">
                <?php echo htmlspecialchars($general_query['name_surname']); ?>
            </h1>
            <div class="status-badge">
                <span class="status-dot"></span>
                <span class="status-text"><?php echo htmlspecialchars($general_query['title']); ?></span>
            </div>
            
            <div class="analyst-card hidden">
                <p class="analyst-desc">
                    Sistem güvenliği, ağ analizi, sızma testleri ve savunma odaklı güvenlik mühendisliği alanlarında kendimi geliştiren, kurumsal standartlarda güvenlik yaklaşımlarını benimsemiş bir siber güvenlik öğrencisiyim.
                </p>
                <div class="analyst-specs">
                    <div class="spec-item"><i class='bx bx-shield-quarter'></i> <span>Purple Team</span></div>
                    <div class="spec-item"><i class='bx bx-network-chart'></i> <span>Ağ Güvenliği</span></div>
                </div>
            </div>
            <div class="cta-buttons">
                <a href="#resume" class="btn primary-btn"><i class='bx bx-briefcase-alt-2'></i> Özgeçmişi İncele</a>
                <a href="#contact" class="btn secondary-btn"><i class='bx bx-envelope'></i> İletişime Geç</a>
            </div>
        </div>
        <div class="hero-graphics">
            <div class="sec-monitor">
                <div class="monitor-header">
                    <div class="monitor-dots">
                        <span class="monitor-dot red"></span>
                        <span class="monitor-dot yellow"></span>
                        <span class="monitor-dot green"></span>
                    </div>
                    <span class="monitor-title">ANALYST_PROFILE</span>
                </div>
                <div class="monitor-body">
                    <div class="monitor-row">
                        <span class="label">> FOCUS</span>
                        <span class="val high"><?php echo htmlspecialchars($general_query['focus']); ?></span>
                    </div>
                    <div class="monitor-row">
                        <span class="label">> LAB_SOLVED</span>
                        <span class="val success"><?php echo htmlspecialchars($general_query['lab_solved']); ?></span>
                    </div>
                    <div class="monitor-row">
                        <span class="label">> CERTS</span>
                        <span class="val success"><?php echo htmlspecialchars($general_query['certs_count']); ?></span>
                    </div>
                    <div class="monitor-row">
                        <span class="label">> STATUS</span>
                        <span class="val info"><?php echo htmlspecialchars($general_query['status_work']); ?></span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="about" class="about section">
        <h2 class="section-title" data-text="> Hakkımda">> Hakkımda</h2>
        <div class="about-container">
            <div class="about-text hidden">
                <p><?php echo nl2br(htmlspecialchars($general_query['about_me'])); ?></p>
                <div class="contact-info">
                    <div class="info-item">
                        <i class='bx bx-map'></i>
                        <span><?php echo htmlspecialchars($general_query['city']); ?></span>
                    </div>
                    <div class="info-item">
                        <i class='bx bx-envelope'></i>
                        <span><a href="mailto:<?php echo htmlspecialchars($general_query['email']); ?>"><?php echo htmlspecialchars($general_query['email']); ?></a></span>
                    </div>
                    <div class="info-item">
                        <i class='bx bx-phone'></i>
                        <span><?php echo htmlspecialchars($general_query['phone']); ?></span>
                    </div>
                    <div class="info-item">
                        <i class='bx bxl-linkedin'></i>
                        <span><a href="https://linkedin.com/in/furkanyvz/" target="_blank">linkedin.com/in/furkanyvz/</a></span>
                    </div>
                </div>
            </div>
            <div class="about-stats hidden">
                <div class="stat-box">
                    <i class='bx bx-flag'></i>
                    <div class="stat-box-info">
                        <h3 class="counter" data-target="<?php echo (int)$general_query['ctf_count']; ?>">0</h3>
                        <p>Çözülen CTF</p>
                    </div>
                </div>
                <div class="stat-box">
                    <i class='bx bx-bug-alt'></i>
                    <div class="stat-box-info">
                        <h3 class="counter" data-target="<?php echo (int)filter_var($general_query['lab_solved'], FILTER_SANITIZE_NUMBER_INT); ?>">0</h3>
                        <p>Çözülen Lab</p>
                    </div>
                </div>
                <div class="stat-box">
                    <i class='bx bx-certification'></i>
                    <div class="stat-box-info">
                        <h3 class="counter" data-target="<?php echo (int)filter_var($general_query['certs_count'], FILTER_SANITIZE_NUMBER_INT); ?>">0</h3>
                        <p>Sertifikalar</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="skills" class="skills section">
        <h2 class="section-title" data-text="> Yetenekler">> Yetenekler</h2>
        <div class="skills-container">
            <div class="skill-category hidden">
                <h3><i class='bx bx-network-chart'></i> Ağ & Sistem Temelleri</h3>
                <div class="skill-items">
                    <?php foreach($skills_1 as $s): ?>
                        <span class="skill-tag"><?php echo htmlspecialchars($s['skill_name']); ?></span>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="skill-category hidden">
                <h3><i class='bx bx-shield-quarter'></i> Siber Güvenlik</h3>
                <div class="skill-items">
                    <?php foreach($skills_2 as $s): ?>
                        <span class="skill-tag"><?php echo htmlspecialchars($s['skill_name']); ?></span>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="skill-category hidden">
                <h3><i class='bx bx-code-curly'></i> Programlama & Script</h3>
                <div class="skill-items">
                    <?php foreach($skills_3 as $s): ?>
                        <span class="skill-tag"><?php echo htmlspecialchars($s['skill_name']); ?></span>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="skill-category hidden">
                <h3><i class='bx bx-buildings'></i> Kurumsal Güvenlik (IT/OT)</h3>
                <div class="skill-items">
                    <?php foreach($skills_4 as $s): ?>
                        <span class="skill-tag"><?php echo htmlspecialchars($s['skill_name']); ?></span>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>

    <section id="resume" class="resume section">
        <h2 class="section-title" data-text="> Özgeçmiş">> Özgeçmiş</h2>
        <div class="resume-container">
            <div class="resume-column hidden">
                <h3 class="column-title"><i class='bx bx-briefcase-alt-2'></i> Deneyimler</h3>
                <div class="timeline">
                    <?php foreach($experience_data as $exp): ?>
                        <div class="timeline-item">
                            <div class="timeline-dot"></div>
                            <div class="timeline-date"><?php echo htmlspecialchars($exp['start_date']); ?> <?php echo !empty($exp['end_date']) ? '– '.htmlspecialchars($exp['end_date']) : ''; ?></div>
                            <div class="timeline-content">
                                <h3><?php echo htmlspecialchars($exp['position']); ?></h3>
                                <h4 class="highlight"><?php echo htmlspecialchars($exp['company_name']); ?></h4>
                                <p><?php echo nl2br(htmlspecialchars($exp['description'])); ?></p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="resume-column hidden">
                <h3 class="column-title"><i class='bx bx-graduation'></i> Eğitim Bilgileri</h3>
                <div class="timeline">
                    <?php foreach($education_data as $edu): ?>
                        <div class="timeline-item">
                            <div class="timeline-dot"></div>
                            <div class="timeline-date"><?php echo htmlspecialchars($edu['start_date']); ?> – <?php echo htmlspecialchars($edu['end_date']); ?></div>
                            <div class="timeline-content">
                                <h3><?php echo htmlspecialchars($edu['department']); ?></h3>
                                <h4 class="highlight"><?php echo htmlspecialchars($edu['school_name']); ?></h4>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>

    <section id="contact" class="contact section">
        <h2 class="section-title" data-text="> İletişim">> İletişim</h2>
        <div class="contact-container hidden">
            <div class="terminal-window">
                <div class="terminal-header-bar">
                    <span class="circle red"></span>
                    <span class="circle yellow"></span>
                    <span class="circle green"></span>
                    <span class="title">iletisim.sh</span>
                </div>
                <div class="terminal-body">
                    <p><span class="prompt">$</span> ./send_message.sh</p>
                    <form id="contact-form">
                        <div class="input-group">
                            <label for="name">İsim:</label>
                            <input type="text" id="name" required placeholder="Adınız Soyadınız">
                        </div>
                        <div class="input-group">
                            <label for="email">E-posta:</label>
                            <input type="email" id="email" required placeholder="ornek@domain.com">
                        </div>
                        <div class="input-group">
                            <label for="message">Mesaj:</label>
                            <textarea id="message" rows="4" required placeholder="Mesajınızı buraya yazın..."></textarea>
                        </div>
                        <button type="submit" class="btn primary-btn">Mesajı İlet</button>
                    </form>
                    <p id="form-status" class="success-msg"></p>
                </div>
            </div>
        </div>
    </section>

    <footer>
        <p>© 2026 Tüm hakları saklıdır. | <span class="highlight"><?php echo htmlspecialchars($general_query['name_surname']); ?></span></p>
        <div class="social-links">
            <a href="https://linkedin.com/in/furkanyvz/" target="_blank"><i class='bx bxl-linkedin'></i></a>
            <a href="#" target="_blank"><i class='bx bxl-github'></i></a>
        </div>
    </footer>

    <script src="script.js"></script>
</body>
</html>