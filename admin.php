<?php
include 'includes/koneksi.php';
session_start();

// Check if user is logged in
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$message = '';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $description = $_POST['description'];
    $location = $_POST['location'];

    // Handle file upload
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] == 0) {
        $photo_name = $_FILES['photo']['name'];
        $photo_tmp = $_FILES['photo']['tmp_name'];
        $photo_path = 'assets/images/' . $photo_name;

        // Move uploaded file to assets/images folder
        if (move_uploaded_file($photo_tmp, $photo_path)) {
            $photo_db_path = 'images/' . $photo_name;
            $sql = "INSERT INTO attractions (name, description, photo, location) VALUES (?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ssss", $name, $description, $photo_db_path, $location);

            if ($stmt->execute()) {
                $message = "Attraction added successfully!";
            } else {
                $message = "Error adding attraction.";
            }
        } else {
            $message = "Error uploading photo.";
        }
    } else {
        $message = "Please select a photo.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Add Attraction</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: #333333ff;
            min-height: 100vh;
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
        .admin-container {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            animation: slideIn 0.8s ease-out;
            max-width: 600px;
            width: 100%;
        }
        .admin-container h2 {
            color: #667eea;
            text-align: center;
            margin-bottom: 30px;
        }
        .form-control {
            border: 2px solid #e1e5e9;
            border-radius: 10px;
            transition: all 0.3s ease;
        }
        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }
        .btn-primary {
            background: linear-gradient(45deg, #667eea, #764ba2);
            border: none;
            border-radius: 25px;
            padding: 12px 30px;
            font-weight: bold;
            transition: all 0.3s ease;
            width: 100%;
        }
        .btn-primary:hover {
            transform: scale(1.05);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }
        .btn-primary:active {
            transform: scale(0.95);
        }
        .alert {
            border-radius: 10px;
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
                <li class="nav-item">
                    <a class="nav-link" href="attractions.php">Attractions</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active" href="admin.php">Admin</a>
                </li>
            </ul>
            <div class="d-flex">
                <span class="navbar-text me-3">Welcome, <?php echo $_SESSION['username']; ?>!</span>
                <a href="logout.php" class="btn btn-outline-primary"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        </div>
    </div>
</nav>

<div class="container" style="margin-top: 100px;">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="admin-container">
                <h2><i class="fas fa-plus-circle"></i> Add New Attraction</h2>
                <?php if ($message): ?>
                    <div class="alert alert-success" role="alert">
                        <i class="fas fa-check-circle"></i> <?php echo $message; ?>
                    </div>
                <?php endif; ?>
                <form method="post" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label for="name" class="form-label"><i class="fas fa-tag"></i> Attraction Name</label>
                        <input type="text" class="form-control" id="name" name="name" required>
                    </div>
                    <div class="mb-3">
                        <label for="description" class="form-label"><i class="fas fa-align-left"></i> Description</label>
                        <textarea class="form-control" id="description" name="description" rows="4" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="location" class="form-label"><i class="fas fa-map-marker-alt"></i> Location</label>
                        <input type="text" class="form-control" id="location" name="location" required>
                    </div>
                    <div class="mb-3">
                        <label for="photo" class="form-label"><i class="fas fa-camera"></i> Photo</label>
                        <input type="file" class="form-control" id="photo" name="photo" accept="image/*" required>
                        <div class="form-text">Upload a photo for the attraction (JPG, PNG, etc.)</div>
                    </div>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Add Attraction</button>
                </form>
            </div>
        </div>
    </div>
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

    // Floating animation for navbar brand
    const navbarBrand = document.querySelector('.navbar-brand');
    let floatDirection = 1;
    setInterval(() => {
        navbarBrand.style.transform = `translateY(${floatDirection * 2}px)`;
        floatDirection *= -1;
    }, 2000);

    // Add hover effects to form controls
    document.querySelectorAll('.form-control').forEach(control => {
        control.addEventListener('focus', function() {
            this.style.animation = 'glow 1s infinite';
        });
        control.addEventListener('blur', function() {
            this.style.animation = 'none';
        });
    });

    // Typing effect for page title
    const pageTitle = document.querySelector('.admin-container h2');
    if (pageTitle) {
        const text = pageTitle.textContent;
        pageTitle.textContent = '';
        let i = 0;
        const typeWriter = () => {
            if (i < text.length) {
                pageTitle.textContent += text.charAt(i);
                i++;
                setTimeout(typeWriter, 100);
            }
        };
        setTimeout(typeWriter, 500);
    }

    // Rainbow text effect for title
    let hue = 0;
    setInterval(() => {
        hue = (hue + 1) % 360;
        const pageTitle = document.querySelector('.admin-container h2');
        if (pageTitle) {
            pageTitle.style.background = `linear-gradient(${hue}deg, #ff0000, #ff8000, #ffff00, #80ff00, #00ff00, #00ff80, #00ffff, #0080ff, #0000ff, #8000ff, #ff00ff, #ff0080)`;
            pageTitle.style.backgroundClip = 'text';
            pageTitle.style.webkitBackgroundClip = 'text';
            pageTitle.style.webkitTextFillColor = 'transparent';
        }
    }, 50);

    // Smooth scroll for navigation
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            document.querySelector(this.getAttribute('href')).scrollIntoView({
                behavior: 'smooth'
            });
        });
    });

    // Add particle effect to background
    function createParticle() {
        const particle = document.createElement('div');
        particle.style.position = 'absolute';
        particle.style.width = '3px';
        particle.style.height = '3px';
        particle.style.background = 'rgba(255, 255, 255, 0.5)';
        particle.style.borderRadius = '50%';
        particle.style.pointerEvents = 'none';
        particle.style.left = Math.random() * window.innerWidth + 'px';
        particle.style.top = window.innerHeight + 'px';
        particle.style.animation = 'float 8s linear infinite';
        document.body.appendChild(particle);

        setTimeout(() => {
            particle.remove();
        }, 8000);
    }

    // Create particles every 500ms
    setInterval(createParticle, 500);

    // Add bounce effect to form labels
    document.querySelectorAll('.form-label').forEach(label => {
        label.addEventListener('mouseenter', function() {
            this.style.animation = 'bounceIn 0.6s ease-out';
        });
    });
</script>
</body>
</html>
