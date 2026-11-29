<?php
// We only need to require 'config.php' once at the start of any page.
// Since header.php is included in all internal pages, this is the perfect place for it.
require_once __DIR__ . '/../config.php';
?>
<!DOCTYPE html>
<html lang="<?php echo $_SESSION['lang']; ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $lang['page_title']; ?></title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Google Fonts for Khmer (Kantumruy Pro) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Kantumruy+Pro:ital,wght@0,100..700;1,100..700&display=swap" rel="stylesheet">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
        <div class="container-fluid">
            <a class="navbar-brand" href="index.php"><i class="bi bi-person-video2"></i> <?php echo $lang['page_title']; ?></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php"><i class="bi bi-house-door-fill"></i> <?php echo $lang['dashboard']; ?></a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="students.php"><i class="bi bi-people-fill"></i> <?php echo $lang['students']; ?></a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="classes.php"><i class="bi bi-journal-bookmark-fill"></i> <?php echo $lang['classes']; ?></a>
                    </li>
                </ul>
                <!-- User Welcome & Logout Section -->
                <div class="d-flex align-items-center">

                    <!-- Language Dropdown -->
                    <div class="dropdown me-3">
                        <button class="btn btn-outline-light dropdown-toggle btn-sm" type="button" id="dropdownLanguage" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-translate"></i>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownLanguage">
                            <li><a class="dropdown-item" href="?lang=en"><?php echo $lang['english']; ?></a></li>
                            <li><a class="dropdown-item" href="?lang=kh"><?php echo $lang['khmer']; ?></a></li>
                        </ul>
                    </div>

                    <!-- User Info & Logout Button -->
                    <span class="navbar-text text-white me-3">
                        Welcome, <strong><?php echo isset($_SESSION['full_name']) ? htmlspecialchars($_SESSION['full_name']) : 'Guest'; ?></strong>!
                    </span>
                    <a href="logout.php" class="btn btn-danger btn-sm">
                        <i class="bi bi-box-arrow-right"></i> Logout
                    </a>

                </div>
            </div>
        </div>
    </nav>

    <!-- Changed to container-fluid for a wider layout -->
    <main class="container-fluid my-4">