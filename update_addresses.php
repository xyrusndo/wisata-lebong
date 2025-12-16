<?php
include 'includes/config.php';

$updates = [
    ['Danau Picung', 'Tj. Agung, Kec. Tubei, Kabupaten Lebong, Bengkulu 39264'],
    ['Air Terjun Paliak', 'Desa Talang Babat, Kecamatan Lebong Tengah, Kabupaten Lebong, Bengkulu'],
    ['Danau Tes', 'https://maps.app.goo.gl/UdXqHA5aoyPRvEzc7'],
    ['Lobang Kacamata', 'Desa Lubuk Beringin, Kecamatan Lebong Utara, Kabupaten Lebong, Bengkulu'],
    ['Air Putih Lebong', 'Desa Talang Babat, Kecamatan Lebong Tengah, Kabupaten Lebong, Bengkulu'],
    ['Telaga 7 Putri Warna', 'Desa Lubuk Beringin, Kecamatan Lebong Utara, Kabupaten Lebong, Bengkulu']
];

foreach ($updates as $update) {
    $sql = "UPDATE attractions SET location = ? WHERE name = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $update[1], $update[0]);
    if ($stmt->execute()) {
        echo "Updated " . $update[0] . " successfully<br>";
    } else {
        echo "Error updating " . $update[0] . ": " . $conn->error . "<br>";
    }
}

$conn->close();
echo "All addresses updated successfully!";
?>
