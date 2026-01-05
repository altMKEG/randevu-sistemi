<?php
session_start();

if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    header("location: login.php");
    exit;
}

include 'db_connect.php';

if (isset($_GET['id']) && isset($_GET['status'])) {
    
    $appointment_id = (int)$_GET['id'];
    $new_status = $_GET['status'];

    $allowed_statuses = ['Onaylandı', 'İptal Edildi'];
    
    if (in_array($new_status, $allowed_statuses)) {
        
        
        $sql = "UPDATE appointments SET status = ? WHERE id = ?";
        
        if ($stmt = $conn->prepare($sql)) {
            
            $stmt->bind_param("si", $new_status, $appointment_id);
            
            if ($stmt->execute()) {
                header("location: admin.php");
                exit;
            } else {
                echo "Hata: Sorgu çalıştırılamadı.";
            }
            
            $stmt->close();

        } else {
            echo "Hata: Sorgu hazırlanamadı.";
        }

    } else {
        echo "Geçersiz durum bilgisi.";
    }

} else {
    header("location: admin.php");
    exit;
}

$conn->close();
?>