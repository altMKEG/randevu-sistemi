<?php

include 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $student_name = mysqli_real_escape_string($conn, $_POST['student_name']);
    $student_email = mysqli_real_escape_string($conn, $_POST['student_email']);
    $lesson_topic = mysqli_real_escape_string($conn, $_POST['lesson_topic']);
    $appointment_date = mysqli_real_escape_string($conn, $_POST['appointment_date']);
    $appointment_time = mysqli_real_escape_string($conn, $_POST['appointment_time']);

    $today = date("Y-m-d");
    if ($appointment_date < $today) {
        header("Location: index.php?status=error&msg=Geçmiş bir tarihe randevu alamazsınız.");
        exit(); 
    }

    $check_sql = "SELECT id FROM appointments WHERE appointment_date = '$appointment_date' AND appointment_time = '$appointment_time'";
    
    $result = $conn->query($check_sql);

    if ($result->num_rows > 0) {
        header("Location: index.php?status=filled");
        exit();
    } else {
        $insert_sql = "INSERT INTO appointments (student_name, student_email, lesson_topic, appointment_date, appointment_time) 
                       VALUES ('$student_name', '$student_email', '$lesson_topic', '$appointment_date', '$appointment_time')";
        
        if ($conn->query($insert_sql) === TRUE) {
            header("Location: index.php?status=success");
            exit();
        } else {
            header("Location: index.php?status=error&msg=" . urlencode($conn->error));
            exit();
        }
    }

} else {
    header("Location: index.php");
    exit();
}

$conn->close();

?>