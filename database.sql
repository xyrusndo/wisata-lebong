-- Database for Tourism Website
CREATE DATABASE IF NOT EXISTS wisata_db;
USE wisata_db;

-- Users table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Attractions table
CREATE TABLE IF NOT EXISTS attractions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT NOT NULL,
    photo VARCHAR(255) NOT NULL,
    location VARCHAR(255),
    rating FLOAT DEFAULT 0,
    opening_hours VARCHAR(100),
    facilities TEXT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Favorites table (relation between users and attractions)
CREATE TABLE IF NOT EXISTS favorites (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    attraction_id INT NOT NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (attraction_id) REFERENCES attractions(id) ON DELETE CASCADE,
    UNIQUE(user_id, attraction_id)
);

-- Attraction media table (for multiple photos and videos per attraction)
DROP TABLE IF EXISTS attraction_photos;
CREATE TABLE attraction_photos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    attraction_id INT NOT NULL,
    media_type ENUM('image', 'video') NOT NULL DEFAULT 'image',
    media_filename VARCHAR(255) NOT NULL,
    FOREIGN KEY (attraction_id) REFERENCES attractions(id) ON DELETE CASCADE,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Insert sample data
INSERT INTO attractions (name, description, photo, location, rating, opening_hours, facilities) VALUES
('Danau Picung', 'Danau Picung adalah sebuah danau indah di Kabupaten Lebong yang menawarkan pemandangan yang tenang dan berbagai aktivitas rekreasi seperti berperahu dan piknik.', 'Danau-Picung-Lebong.jpg', 'Tanjung Agung, Tubei, Lebong Regency, Bengkulu', 4.5, '06:00 - 18:00', 'Parkir, Toilet, Area Piknik, Perahu Sewa'),
('Air Terjun Paliak', 'Air Terjun Paliak adalah air terjun yang memukau dengan aliran air yang deras dan dikelilingi oleh hutan tropis yang hijau, cocok untuk hiking dan fotografi.', 'air terjun paliak.webp', 'Embong, Uram Jaya, Lebong Regency, Bengkulu', 4.2, '07:00 - 17:00', 'Parkir, Toilet, Area Camping, Guide Lokal'),
('Danau Tes', 'Danau Tes adalah sebuah danau yang tenang dengan legenda lokal, menawarkan suasana yang damai untuk bersantai dan menikmati keindahan alam sekitar.', 'hasil_konversi.jpg', 'Kutai Donok, Kec. Lebong Sel., Kabupaten Lebong, Bengkulu', 4.0, '06:00 - 18:00', 'Parkir, Toilet, Area Piknik, Perahu Sewa'),
('Lobang Kacamata', 'Lobang Kacamata adalah sebuah gua unik dengan formasi batuan yang menarik, memiliki nilai sejarah dan keindahan alam yang luar biasa.', 'lobang_kacamata.jpg', 'Lebong Tambang, Lebong Utara, Lebong Regency, Bengkulu', 4.3, '08:00 - 16:00', 'Parkir, Toilet, Guide Lokal, Lampu Sorot'),
('Air Putih Lebong', 'Air Putih Lebong adalah sebuah air terjun dengan air yang jernih dan segar, dikelilingi oleh pepohonan hijau yang memberikan suasana yang menyegangkan.', 'air_putih_lebong.jpg', 'Air putih, Pinang Belapis, Bengkulu', 4.1, '07:00 - 17:00', 'Parkir, Toilet, Area Berenang, Kamar Ganti'),
('Telaga 7 Putri Warna', 'Telaga 7 Putri Warna adalah sebuah telaga dengan air yang berwarna-warni karena pantulan cahaya, dikelilingi oleh legenda tujuh putri yang menambah misteri tempat ini.', 'telaga_7_putri_warna.jpg', 'Rimbo Pengadang, Lebong Regency, Bengkulu', 4.4, '06:00 - 18:00', 'Parkir, Toilet, Area Piknik, Guide Lokal');

-- Insert media for attractions (photos and videos)
INSERT INTO attraction_photos (attraction_id, media_type, media_filename) VALUES
(1, 'image', 'Danau-Picung-Lebong.jpg'), -- Danau Picung photo 1
(1, 'image', 'danau picung 2.jpg'), -- Danau Picung photo 2
(1, 'video', 'danau picung vidio.mp4'), -- Danau Picung video
(2, 'image', 'air terjun paliak.webp'), -- Air Terjun Paliak photo 1
(2, 'image', 'air terjun paliak 2.jpg'), -- Air Terjun Paliak photo 2
(2, 'video', 'air terjun paliak vidio.mp4'), -- Air Terjun Paliak video
(3, 'image', 'hasil_konversi.jpg'), -- Danau Tes photo 1
(3, 'image', 'hasil_konversi_2.jpg'), -- Danau Tes photo 2
(3, 'video', 'danau tes.mp4'), -- Danau Tes video
(4, 'image', 'lobang_kacamata.jpg'), -- Lobang Kacamata photo 1
(4, 'image', 'lobang kacamata 2.jpg'), -- Lobang Kacamata photo 2
(4, 'video', 'lobang kacamata vidio.mp4'), -- Lobang Kacamata video
(5, 'image', 'air_putih_lebong.jpg'), -- Air Putih Lebong photo 1
(5, 'image', 'air putih 2.jpg'), -- Air Putih Lebong photo 2
(5, 'video', 'air putih vidio.mp4'), -- Air Putih Lebong video
(6, 'image', 'telaga_7_putri_warna.jpg'), -- Telaga 7 Putri Warna photo 1
(6, 'image', 'telaga 7 warna 2.jpg'), -- Telaga 7 Putri Warna photo 2
(6, 'video', 'telaga 7 warna vidio.mp4'); -- Telaga 7 Putri Warna video
