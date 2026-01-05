<?php
$message = '';
if (isset($_GET['status'])) {
    if ($_GET['status'] == 'success') {
        $message = '<div class="alert alert-success" role="alert">Randevunuz başarıyla oluşturuldu!</div>';
    } elseif ($_GET['status'] == 'error') {
        $message = '<div class="alert alert-danger" role="alert">Hata: ' . htmlspecialchars($_GET['msg']) . '</div>';
    } elseif ($_GET['status'] == 'filled') {
        $message = '<div class="alert alert-warning" role="alert">Seçtiğiniz tarih ve saat dolu. Lütfen başka bir zaman dilimi seçin.</div>';
    }
}
?>
<!doctype html>
<html lang="tr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>İngilizce Öğretmeni Randevu Sistemi</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8f9fa;
        }
        .hero-section {
            background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), url('https://images.unsplash.com/photo-1543269865-cbf427effbad?q=80&w=2070&auto=format&fit=crop');
            background-size: cover;
            background-position: center;
            color: white;
            padding: 80px 0; 
            text-align: center;
        }
        .profile-pic {
            width: 150px;
            height: 150px;
            border-radius: 50%; 
            border: 4px solid rgba(255, 255, 255, 0.8); 
            object-fit: cover;
            box-shadow: 0 4px 10px rgba(0,0,0,0.2); 
        }
        .form-section {
            padding: 60px 0;
        }
        .card {
            border: none;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                Mehmet Kerim Gündemir - Randevu Sistemi
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="index.php">Ana Sayfa</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="admin.php">Öğretmen Paneli</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <header class="hero-section">
        <div class="container">
            <img src="resimsss/ciks.jpeg" alt="Mehmet Kerim Gündemir" class="profile-pic mb-3">
            <h1 class="display-4">Kerim ile İngilizcenizi Geliştirin</h1>
            <p class="lead">Akıcı konuşma, YDT/TOEFL hazırlık ve genel İngilizce dersleri için hemen randevunuzu alın.</p>
        </div>
    </header>

    <section class="form-section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-8">
                    <div class="card p-4 p-md-5">
                        <h2 class="text-center mb-4">Yeni Randevu Oluştur</h2>
                        
                        <?php echo $message; ?>

                        <form action="book.php" method="POST">
                            <div class="mb-3">
                                <label for="student_name" class="form-label">Adınız Soyadınız</label>
                                <input type="text" class="form-control" id="student_name" name="student_name" required>
                            </div>
                            <div class="mb-3">
                                <label for="student_email" class="form-label">E-posta Adresiniz</label>
                                <input type="email" class="form-control" id="student_email" name="student_email" required>
                            </div>
                            <div class="mb-3">
                            <label for="lesson_topic" class="form-label">Ders Konusu</label>
                            <select class="form-select" id="lesson_topic" name="lesson_topic" required>
                                <option value="">Lütfen bir konu seçin</option>
                                <option value="Genel İngilizce">Genel İngilizce</option>
                                <option value="Sınav Hazırlık (YDT/TOEFL)">Sınav Hazırlık (YDT/TOEFL)</option>
                                <option value="Konuşma Pratiği (Speaking)">Konuşma Pratiği (Speaking)</option>
                                <option value="İş İngilizcesi">İş İngilizcesi</option>
                            </select>
                        </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="appointment_date" class="form-label">Randevu Tarihi</label>
                                    <input type="date" class="form-control" id="appointment_date" name="appointment_date" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="appointment_time" class="form-label">Randevu Saati</label>
                                    <select class="form-select" id="appointment_time" name="appointment_time" required>
                                        <option value="">Lütfen bir saat seçin</option>
                                        <option value="09:00:00">09:00</option>
                                        <option value="10:00:00">10:00</option>
                                        <option value="11:00:00">11:00</option>
                                        <option value="13:00:00">13:00</option>
                                        <option value="14:00:00">14:00</option>
                                        <option value="15:00:00">15:00</option>
                                        <option value="16:00:00">16:00</option>
                                    </select>
                                </div>
                            </div>
                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary btn-lg">Randevu Al</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>