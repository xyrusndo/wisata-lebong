<?php
include 'includes/config.php';

$sql = "UPDATE attractions SET photo = 'hasil_konversi.jpg' WHERE name = 'Danau Tes'";
if ($conn->query($sql) === TRUE) {
    echo "Photo updated successfully";
} else {
    echo "Error updating photo: " . $conn->error;
}

$conn->close();
?>
