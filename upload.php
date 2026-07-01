<?php
include 'db.php';

if (!empty($_FILES)) {
    $targetDir = "student_uploads/";
    
    if (!file_exists($targetDir)) {
        mkdir($targetDir, 0777, true);
    }

    // Original extension nikalna
    $fileExtension = strtolower(pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION));
    
    // Unique file name banana takay duplicate overwrite na ho
    $fileName = time() . '_' . uniqid() . '.' . $fileExtension;
    $targetFilePath = $targetDir . $fileName;

    if (move_uploaded_file($_FILES['file']['tmp_name'], $targetFilePath)) {
        $query = "INSERT INTO student_media (file_path, file_type) VALUES ('$targetFilePath', '$fileExtension')";
        if (mysqli_query($conn, $query)) {
            echo json_encode(['status' => 'success', 'path' => $targetFilePath]);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'DB Error']);
        }
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Upload Failed']);
    }
}
?>