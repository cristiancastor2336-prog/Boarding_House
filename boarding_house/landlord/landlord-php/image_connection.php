<?php

include 'add_conn.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $upload_dir = "../uploads/";
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }

    $featured = $_FILES['featured']['name'];
    $gallery = $_FILES['gallery']['name'];
    $permit = $_FILES['permit']['name'];

    $featured_path = $upload_dir . basename($featured);
    $gallery_path = $upload_dir . basename($gallery);
    $permit_path = $upload_dir . basename($permit);

    move_uploaded_file($_FILES['featured']['tmp_name'], $featured_path);
    move_uploaded_file($_FILES['gallery']['tmp_name'], $gallery_path);
    move_uploaded_file($_FILES['permit']['tmp_name'], $permit_path);

    $sql = "INSERT INTO image (featured, gallery, permit)
    VALUES (:featured, :gallery, :permit)";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':featured', $featured);
    $stmt->bindParam(':gallery', $gallery);
    $stmt->bindParam(':permit', $permit);

    if ($stmt->execute()) {
        echo "<script>
                alert('Images uploaded and saved successfully!');
                window.location.href='../add_property.php';
              </script>";
    } else {
        echo "<script>alert('Error saving images.');</script>";
    }
}
?>
