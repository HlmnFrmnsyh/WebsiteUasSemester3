<?php
if (session_status() == PHP_SESSION_NONE) { session_start(); }
if (!isset($_SESSION['login'])) { header("location:index.php"); exit; }
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <title>KickOff Arena - Dashboard</title>
    <!-- Bootstrap 5 & FontAwesome -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

    
    <style>
        :root {
            --primary-color: #1e3c72; /* Navy Blue */
            --secondary-color: #2a5298; /* Lighter Blue */
            --accent-color: #00d25b; /* Neon Green (Sporty) */
            --dark-bg: #191c24;
            --light-bg: #f4f7fa;
            --text-dark: #343a40;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--light-bg);
            color: var(--text-dark);
        }

        /* Navbar Styling */
        .navbar {
            background: linear-gradient(to right, var(--primary-color), var(--secondary-color));
            padding: 15px 0;
        }
        .navbar-brand {
            font-weight: 700;
            letter-spacing: 1px;
            font-size: 1.5rem;
        }
        .nav-link {
            font-weight: 500;
            color: rgba(255,255,255,0.8) !important;
            transition: 0.3s;
        }
        .nav-link:hover, .nav-link.active {
            color: #fff !important;
            transform: translateY(-2px);
        }

        /* Card Styling (Glassmorphism-lite) */
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
            background: #fff;
            transition: transform 0.3s ease;
            overflow: hidden;
        }
       
        .card-header {
            background: #fff;
            border-bottom: 2px solid #f0f0f0;
            font-weight: 700;
            padding: 15px 20px;
            color: var(--primary-color);
        }

        /* Table Styling */
        .table thead th {
            background-color: var(--primary-color);
            color: #fff;
            border: none;
            font-weight: 500;
        }
        .table-hover tbody tr:hover {
            background-color: #eef2f7;
        }

        /* Button Styling */
        .btn {
            border-radius: 8px;
            padding: 8px 20px;
            font-weight: 500;
            transition: 0.3s;
        }
        .btn-primary {
            background-color: var(--primary-color);
            border: none;
        }
        .btn-primary:hover {
            background-color: var(--secondary-color);
        }
        .btn-success {
            background-color: var(--accent-color);
            border: none;
            color: #fff;
        }
        .btn-success:hover {
            background-color: #00a849;
            color: #fff;
        }

        /* Badge Styling */
        .badge {
            padding: 8px 12px;
            border-radius: 6px;
            font-weight: 500;
        }
    </style>
</head>
<body>

<!-- Navbar Modern -->
<nav class="navbar navbar-expand-lg navbar-dark shadow-sm sticky-top">
  <div class="container">
    <a class="navbar-brand" href="dashboard.php">
        <i class="fas fa-futbol me-2 text-warning"></i>KickOff<span class="text-info">Arena</span>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto align-items-center">
        <li class="nav-item mx-1"><a class="nav-link" href="dashboard.php"><i class="fas fa-home me-1"></i> Dashboard</a></li>
        <li class="nav-item mx-1"><a class="nav-link" href="booking.php"><i class="fas fa-calendar-plus me-1"></i> Booking</a></li>
        
        <?php if(isset($_SESSION['role']) && $_SESSION['role'] == 'admin'): ?>
        <li class="nav-item dropdown mx-1">
          <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
            <i class="fas fa-database me-1"></i> Master Data
          </a>
          <ul class="dropdown-menu border-0 shadow">
            <li><a class="dropdown-item py-2" href="lapangan.php"><i class="fas fa-list text-primary me-2"></i> Data Lapangan</a></li>
            <li><a class="dropdown-item py-2" href="produk.php"><i class="fas fa-store text-success me-2"></i> Warung & Sewa</a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item py-2" href="users.php"><i class="fas fa-users-cog text-danger me-2"></i> Kelola User</a></li>
          </ul>
        </li>
        <li class="nav-item mx-1"><a class="nav-link" href="laporan.php"><i class="fas fa-file-invoice-dollar me-1"></i> Laporan</a></li>
        <?php endif; ?>
        
        <li class="nav-item ms-3">
            <a class="btn btn-danger btn-sm px-3" href="logout.php">
                <i class="fas fa-sign-out-alt me-1"></i> Logout
            </a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<div class="container py-5">
<!-- Konten halaman akan masuk di sini -->