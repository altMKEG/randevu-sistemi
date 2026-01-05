<?php
session_start();

if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    header("location: login.php");
    exit;
}

?>
<?php
include 'db_connect.php';

$sql = "SELECT id, student_name, student_email, lesson_topic, appointment_date, appointment_time, status, created_at 
        FROM appointments 
        ORDER BY appointment_date DESC, appointment_time DESC";

$result = $conn->query($sql);

?>
<!doctype html>
<html lang="tr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Öğretmen Paneli - Randevular</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8f9fa;
        }
        .container {
            margin-top: 40px;
        }
        .card-header {
            background-color: #343a40; 
            color: white;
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
        <span class="nav-link text-light">Hoşgeldin, <?php echo htmlspecialchars($_SESSION["username"]); ?></span>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="index.php">Ana Sayfa</a>
    </li>
    <li class="nav-item">
        <a class="nav-link active" href="admin.php">Randevular</a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="logout.php" style="color: #ffc107;">Çıkış Yap</a>
    </li>
</ul>
                
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-10">
                <div class="card shadow-sm">
                    <div class="card-header">
                        <h2 class="h5 mb-0">Tüm Randevular</h2>
                    </div>
                    <div class="card-body">
                        
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead class="table-dark">
                                    <tr>
                                        <th scope="col">Tarih</th>
                                        <th scope="col">Saat</th>
                                        <th scope="col">Öğrenci Adı</th>
                                        <th scope="col">E-posta</th>
                                        <th scope="col">Ders Konusu</th>
                                        <th scope="col">Durum</th>
                                        <th scope="col">Kayıt Tarihi</th>
                                        <th scope="col">Eylemler</th>
                                    </tr>
                                </thead>
                                <tbody>
    <?php
    
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            echo "<tr>";
            
            echo "<td>" . date("d M Y", strtotime($row['appointment_date'])) . "</td>";
            echo "<td>" . substr($row['appointment_time'], 0, 5) . "</td>";
            
            echo "<td>" . htmlspecialchars($row['student_name']) . "</td>";
            echo "<td>" . htmlspecialchars($row['student_email']) . "</td>";
            echo "<td>" . htmlspecialchars($row['lesson_topic']) . "</td>";
            
            $status_text = $row['status']; 
            $status_class = 'bg-secondary'; 

            if ($row['status'] == 'Beklemede') {
                $status_text = 'Beklemede';
                $status_class = 'bg-warning text-dark';
            } elseif ($row['status'] == 'Onaylandı') {
                $status_text = 'Onaylandı';
                $status_class = 'bg-success';
            } elseif ($row['status'] == 'İptal Edildi') {
                $status_text = 'İptal Edildi';
                $status_class = 'bg-danger';
            }
            echo '<td><span class="badge ' . $status_class . '">' . $status_text . '</span></td>';

            echo "<td>" . date("d M Y, H:i", strtotime($row['created_at'])) . "</td>";
            
            echo '<td class="text-center">';
            
            if ($row['status'] == 'Beklemede') {
                echo '<a href="update_status.php?id=' . $row['id'] . '&status=Onaylandı" class="btn btn-success btn-sm me-1">Onayla</a>';
                
                echo '<a href="update_status.php?id=' . $row['id'] . '&status=İptal Edildi" class="btn btn-danger btn-sm">İptal Et</a>';
            } else {
                echo '-';
            }
            
            echo '</td>';

            echo "</tr>";
            
        } 
        
    } else {
        echo '<tr><td colspan="8" class="text-center">Henüz kayıtlı randevu bulunmamaktadır.</td></tr>';
    }
    ?>
</tbody>
                            </table>
                        </div> </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php
$conn->close();
?>