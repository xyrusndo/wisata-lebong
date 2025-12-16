<?php
include 'includes/koneksi.php';

$attraction = null;
$photos = [];
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "SELECT * FROM attractions WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $attraction = $result->fetch_assoc();

    // Get all media for this attraction
    $media_sql = "SELECT media_type, media_filename FROM attraction_photos WHERE attraction_id = ? ORDER BY id";
    $media_stmt = $conn->prepare($media_sql);
    $media_stmt->bind_param("i", $id);
    $media_stmt->execute();
    $media_result = $media_stmt->get_result();
    $media_items = [];
    while ($media_row = $media_result->fetch_assoc()) {
        $media_items[] = ['type' => $media_row['media_type'], 'src' => $media_row['media_filename']];
    }
    // Debug: uncomment to see media_items
    // echo "<!-- Media items: " . json_encode($media_items) . " -->";

    // Set specific Google Maps URLs for attractions
    if ($attraction['name'] == 'Danau Picung') {
        $attraction['map_url'] = 'https://maps.app.goo.gl/93AUpCfQnVNmLBqX8';
    } elseif ($attraction['name'] == 'Danau Tes') {
        $attraction['map_url'] = 'https://maps.app.goo.gl/32tLxWY3ebgvyd4N8';
    } elseif ($attraction['name'] == 'Air Terjun Paliak') {
        $attraction['map_url'] = 'https://maps.app.goo.gl/2rGz5KWY8fm7B8PL8';
    } elseif ($attraction['name'] == 'Lobang Kacamata') {
        $attraction['map_url'] = 'https://maps.app.goo.gl/Tj42KfWsDDdA2jZHA';
    } elseif ($attraction['name'] == 'Air Putih Lebong') {
        $attraction['map_url'] = 'https://maps.app.goo.gl/7kEWajCf3SG998BcA';
    } elseif ($attraction['name'] == 'Telaga 7 Putri Warna') {
        $attraction['map_url'] = 'https://maps.app.goo.gl/ZPaDSqLygeFimZ72A';
    }
}


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Attractions - Wisata Lebong</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: #333;
        }
        .navbar {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .navbar-brand {
            font-weight: bold;
            color: #667eea !important;
        }
        .nav-link {
            transition: color 0.3s ease;
        }
        .nav-link:hover {
            color: #667eea !important;
        }
        .hero {
            background: white;
            padding: 60px 0;
            text-align: center;
            font-size: 3rem;
            margin: 0;
            animation: fadeInUp 1s ease-out;
        }
        .hero p {
            font-size: 1.2rem;
            animation: fadeInUp 1.2s ease-out;
        }
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(50px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            overflow: hidden;
            animation: slideIn 0.6s ease-out;
        }
        .card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
        }
        .card-img-top {
            height: 200px;
            object-fit: cover;
            transition: transform 0.3s ease;
        }
        .card:hover .card-img-top {
            transform: scale(1.1);
        }
        .btn-primary {
            background: linear-gradient(45deg, #667eea, #764ba2);
            border: none;
            border-radius: 25px;
            transition: all 0.3s ease;
        }
        .btn-primary:hover {
            transform: scale(1.05);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }
        .btn-primary:active {
            transform: scale(0.95);
        }
        .btn-success {
            background: linear-gradient(45deg, #28a745, #20c997);
            border: none;
            border-radius: 25px;
            transition: all 0.3s ease;
        }
        .btn-success:hover {
            transform: scale(1.05);
            box-shadow: 0 5px 15px rgba(40, 167, 69, 0.4);
        }
        .btn-success:active {
            transform: scale(0.95);
        }
        .detail-container {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            animation: slideIn 0.8s ease-out;
        }
        .detail-img {
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            transition: transform 0.3s ease;
        }
        .detail-img:hover {
            transform: scale(1.05);
        }
        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(50px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        .login-btn {
            background: linear-gradient(45deg, #667eea, #764ba2);
            color: white;
            border: none;
            border-radius: 25px;
            padding: 8px 20px;
            transition: all 0.3s ease;
        }
        .login-btn:hover {
            transform: scale(1.05);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }
        .login-btn:active {
            transform: scale(0.95);
        }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-light">
    <div class="container">
        <a class="navbar-brand" href="index.php"><i class="fas fa-mountain"></i> Wisata Lebong</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link" href="index.php">Home</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<div class="hero">
    <h1>Discover Amazing Places</h1>
    <p>Explore the beauty of Kabupaten Lebong</p>
</div>

<div class="container mt-5">
    <?php if ($attraction): ?>
        <div class="detail-container mx-auto" style="max-width: 800px;">
            <h2 class="text-center mb-4"><?php echo $attraction['name']; ?></h2>
            <div class="row">
                <div class="col-md-6">
                    <?php
                    if (count($media_items) > 1): ?>
                        <div id="mediaCarousel" class="carousel slide" data-bs-ride="carousel">
                            <div class="carousel-inner">
                                <?php foreach ($media_items as $index => $item): ?>
                                    <div class="carousel-item <?php echo $index === 0 ? 'active' : ''; ?>">
                                        <?php if ($item['type'] === 'video'): ?>
                                            <video controls class="d-block w-100 detail-img" style="width: 100%; height: 400px; object-fit: cover;" loop="false">
                                                <source src="assets/images/<?php echo $item['src']; ?>" type="video/mp4">
                                                Your browser does not support the video tag.
                                            </video>
                                        <?php else: ?>
                                            <img src="assets/images/<?php echo $item['src']; ?>" class="d-block w-100 detail-img" alt="<?php echo $attraction['name']; ?>" style="width: 100%; height: 400px; object-fit: cover;">
                                        <?php endif; ?>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                            <button class="carousel-control-prev" type="button" data-bs-target="#mediaCarousel" data-bs-slide="prev">
                                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                <span class="visually-hidden">Previous</span>
                            </button>
                            <button class="carousel-control-next" type="button" data-bs-target="#mediaCarousel" data-bs-slide="next">
                                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                <span class="visually-hidden">Next</span>
                            </button>
                        </div>
                    <?php elseif (count($media_items) === 1): ?>
                        <?php if ($media_items[0]['type'] === 'video'): ?>
                            <video controls class="img-fluid detail-img mb-3" style="width: 100%; max-height: 400px;">
                                <source src="assets/images/<?php echo $media_items[0]['src']; ?>" type="video/mp4">
                                Your browser does not support the video tag.
                            </video>
                        <?php else: ?>
                            <img src="assets/images/<?php echo $media_items[0]['src']; ?>" class="img-fluid detail-img mb-3" alt="<?php echo $attraction['name']; ?>">
                        <?php endif; ?>
                    <?php else: ?>
                        <img src="assets/images/<?php echo $attraction['photo']; ?>" class="img-fluid detail-img mb-3" alt="<?php echo $attraction['name']; ?>">
                    <?php endif; ?>
                </div>
                <div class="col-md-6">
                    <div class="mb-4">
                        <h5 class="text-primary mb-3">Deskripsi</h5>
                        <p class="lead"><?php echo $attraction['description']; ?></p>
                    </div>
                    <div class="mb-4">
                        <h5 class="text-primary mb-3">Informasi Lokasi</h5>
                        <?php
                        if (isset($attraction['map_url'])) {
                            $map_url = $attraction['map_url'];
                        } elseif (strpos($attraction['location'], 'https://') === 0) {
                            $map_url = $attraction['location'];
                        } else {
                            $map_url = 'https://www.google.com/maps/search/?api=1&query=' . urlencode($attraction['location']);
                        }
                        ?>
                        <p><strong><i class="fas fa-map-marker-alt"></i> Lokasi:</strong> <a href="<?php echo $map_url; ?>" target="_blank"><?php echo $attraction['location']; ?></a></p>
                        <div class="mb-3">
                            <strong><i class="fas fa-star text-warning"></i> Rating:</strong>
                            <div class="d-inline">
                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                    <?php if ($i <= $attraction['rating']): ?>
                                        <i class="fas fa-star text-warning"></i>
                                    <?php else: ?>
                                        <i class="far fa-star text-warning"></i>
                                    <?php endif; ?>
                                <?php endfor; ?>
                                <span class="ms-2">(<?php echo $attraction['rating']; ?>)</span>
                            </div>
                        </div>
                        <p><strong><i class="fas fa-clock"></i> Jam Buka:</strong> <?php echo $attraction['opening_hours']; ?></p>
                        <p><strong><i class="fas fa-concierge-bell"></i> Fasilitas:</strong> <?php echo $attraction['facilities']; ?></p>
                        <div class="mt-3">
                            <a href="<?php echo $map_url; ?>" target="_blank" class="btn btn-outline-primary btn-sm"><i class="fas fa-map-marked-alt"></i> Lihat di Google Maps</a>
                        </div>
                    </div>
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <button class="btn btn-success"><i class="fas fa-heart"></i> Tambah ke Favorit</button>
                    <?php endif; ?>
                    <a href="index.php" class="btn btn-primary ms-2"><i class="fas fa-arrow-left"></i> Kembali ke Menu</a>
                </div>
            </div>
        </div>
    <?php else: ?>
        <h2 class="text-center mb-5" style="color: white; text-shadow: 2px 2px 4px rgba(0,0,0,0.5);">All Attractions</h2>
        <div class="row">
            <?php
            $sql = "SELECT * FROM attractions";
            $result = $conn->query($sql);
            $delay = 0;
            while ($row = $result->fetch_assoc()) {
                echo '<div class="col-lg-4 col-md-6 mb-4" style="animation-delay: ' . $delay . 's;">';
                echo '<div class="card h-100">';
                echo '<a href="attractions.php?id=' . $row['id'] . '" class="text-decoration-none">';
                echo '<img src="assets/images/' . $row['photo'] . '" class="card-img-top" alt="' . $row['name'] . '" style="cursor: pointer;">';
                echo '</a>';
                echo '<div class="card-body d-flex flex-column text-center">';
                echo '<h5 class="card-title">' . $row['name'] . '</h5>';
                if (strpos($row['location'], 'https://') === 0) {
                    $map_url = $row['location'];
                } else {
                    $map_url = 'https://www.google.com/maps/search/?api=1&query=' . urlencode($row['location']);
                }
                echo '<p class="card-text"><small class="text-muted"><i class="fas fa-map-marker-alt"></i> <a href="' . $map_url . '" target="_blank">' . $row['location'] . '</a></small></p>';
                echo '<div class="mt-auto">';
                echo '<div class="d-flex justify-content-center mb-2">';
                for ($i = 1; $i <= 5; $i++) {
                    if ($i <= $row['rating']) {
                        echo '<i class="fas fa-star text-warning"></i>';
                    } else {
                        echo '<i class="far fa-star text-warning"></i>';
                    }
                }
                echo '<span class="ms-2">(' . $row['rating'] . ')</span>';
                echo '</div>';
                echo '<a href="attractions.php?id=' . $row['id'] . '" class="btn btn-primary"><i class="fas fa-eye"></i> Lihat Detail</a>';
                echo '</div></div></div>';
                $delay += 0.1;
            }
            ?>
        </div>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Add click animation to buttons
    document.querySelectorAll('.btn').forEach(btn => {
        btn.addEventListener('click', function() {
            this.style.transform = 'scale(0.95)';
            setTimeout(() => {
                this.style.transform = '';
            }, 150);
        });
    });

    // Add staggered animation to cards
    const cards = document.querySelectorAll('.card');
    cards.forEach((card, index) => {
        card.style.animationDelay = `${index * 0.1}s`;
    });

    // Smooth scroll for navigation
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            document.querySelector(this.getAttribute('href')).scrollIntoView({
                behavior: 'smooth'
            });
        });
    });

    // Auto advance carousel when video ends
    const mediaCarousel = document.getElementById('mediaCarousel');
    if (mediaCarousel) {
        const videos = mediaCarousel.querySelectorAll('video');
        videos.forEach(video => {
            video.addEventListener('ended', function() {
                // Check if this video is in the active slide
                const activeSlide = mediaCarousel.querySelector('.carousel-item.active');
                if (activeSlide && activeSlide.contains(video)) {
                    const carousel = new bootstrap.Carousel(mediaCarousel);
                    carousel.next();
                }
            });
        });
    }
</script>
</body>
</html>
