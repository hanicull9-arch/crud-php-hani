<?php

include 'config/app.php';

?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= $title; ?></title>

  <!-- Google Font -->
  <link rel="stylesheet"
        href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">

  <!-- Font Awesome -->
  <link rel="stylesheet"
        href="assets-template/plugins/fontawesome-free/css/all.min.css">

  <!-- Ionicons -->
  <link rel="stylesheet"
        href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">

  <!-- AdminLTE -->
  <link rel="stylesheet"
        href="assets-template/dist/css/adminlte.min.css">

  <!-- DataTables Bootstrap 4 -->
  <link rel="stylesheet"
        href="assets-template/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">

  <link rel="stylesheet"
        href="assets-template/plugins/datatables-responsive/css/responsive.bootstrap4.min.css">

  <link rel="stylesheet"
        href="assets-template/plugins/datatables-buttons/css/buttons.bootstrap4.min.css">

  <!-- OverlayScrollbars -->
  <link rel="stylesheet"
        href="assets-template/plugins/overlayScrollbars/css/OverlayScrollbars.min.css">

  <!-- Daterangepicker -->
  <link rel="stylesheet"
        href="assets-template/plugins/daterangepicker/daterangepicker.css">

  <!-- Summernote -->
  <link rel="stylesheet"
        href="assets-template/plugins/summernote/summernote-bs4.min.css">

  <!-- jQuery -->
  <script src="assets-template/plugins/jquery/jquery.min.js"></script>

  <style>
    /* Sidebar */
    .main-sidebar {
      background: #2c2f48 !important;
    }

    .brand-link {
      background: #342b4f !important;
      border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    }

    .brand-text {
      color: #fff !important;
      font-size: 15px;
      font-weight: 600;
    }

    .user-panel .info a {
      color: #fff !important;
      font-size: 14px;
    }

    .nav-sidebar .nav-link {
      color: #d1d1d1 !important;
      font-size: 14px;
    }

    .nav-sidebar .nav-link:hover {
      background: rgba(255, 255, 255, 0.1);
    }

    .nav-header {
      color: #cfcfcf !important;
    }
  </style>

</head>

<body class="hold-transition sidebar-mini layout-fixed">

<div class="wrapper">


  <!-- Navbar -->
  <nav class="main-header navbar navbar-expand navbar-white navbar-light">

    <!-- Left Navbar -->
    <ul class="navbar-nav">

      <li class="nav-item">
        <a class="nav-link"
           data-widget="pushmenu"
           href="#"
           role="button">
          <i class="fas fa-bars"></i>
        </a>
      </li>

      <li class="nav-item d-none d-sm-inline-block">
        <a href="index.php" class="nav-link">Home</a>
      </li>

    </ul>

    <!-- Right Navbar -->
    <ul class="navbar-nav ml-auto">

      <!-- Search -->
      <li class="nav-item">
        <a class="nav-link"
           data-widget="navbar-search"
           href="#"
           role="button">
          <i class="fas fa-search"></i>
        </a>
      </li>

      <!-- Notification -->
      <li class="nav-item dropdown">

        <a class="nav-link"
           data-toggle="dropdown"
           href="#">
          <i class="far fa-bell"></i>
          <span class="badge badge-warning navbar-badge">15</span>
        </a>

        <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">

          <span class="dropdown-item dropdown-header">
            15 Notifications
          </span>

          <div class="dropdown-divider"></div>

          <a href="#" class="dropdown-item">
            <i class="fas fa-envelope mr-2"></i>
            4 new messages
          </a>

          <div class="dropdown-divider"></div>

          <a href="#" class="dropdown-item">
            <i class="fas fa-users mr-2"></i>
            8 friend requests
          </a>

        </div>

      </li>

      <!-- Fullscreen -->
      <li class="nav-item">
        <a class="nav-link"
           data-widget="fullscreen"
           href="#"
           role="button">
          <i class="fas fa-expand-arrows-alt"></i>
        </a>
      </li>

    </ul>

  </nav>
  <!-- /.navbar -->

  <!-- Sidebar -->
  <aside class="main-sidebar elevation-4">

    <!-- Logo -->
    <a href="index.php" class="brand-link">
      <span class="brand-text font-weight-light">
        CRUD PHP EL
      </span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">

      <!-- User Panel -->
      <div class="user-panel mt-3 pb-3 mb-3 d-flex">

        <div class="image">
          <img src="assets-template/dist/img/user2-160x160.jpg"
               class="img-circle elevation-2"
               alt="User Image">
        </div>

        <div class="info">
          <a href="index.php" class="d-block">
            <?= htmlspecialchars($_SESSION['nama']); ?>
          </a>
        </div>

      </div>

      <!-- Sidebar Search -->
      <div class="form-inline">

        <div class="input-group" data-widget="sidebar-search">

          <input class="form-control form-control-sidebar"
                 type="search"
                 placeholder="Search"
                 aria-label="Search">

          <div class="input-group-append">
            <button class="btn btn-sidebar">
              <i class="fas fa-search fa-fw"></i>
            </button>
          </div>

        </div>

      </div>

      <!-- Sidebar Menu -->
      <nav class="mt-2">

        <ul class="nav nav-pills nav-sidebar flex-column"
            data-widget="treeview"
            role="menu"
            data-accordion="false">

          <li class="nav-header">Daftar Menu</li>

         <?php if ($_SESSION["level"] != 0 && $_SESSION["level"] != 3) { ?>
          <li class="nav-item">
            <a href="index.php" class="nav-link">
              <i class="nav-icon fas fa-box"></i>
              <p>Data Barang</p>
            </a>
          </li>
          <?php } ?>



          <li class="nav-item">
             <?php if ($_SESSION["level"] != 0 && $_SESSION["level"] != 2) { ?>
            <a href="mahasiswa.php" class="nav-link">
              <i class="nav-icon fas fa-user-graduate"></i>
              <p>Data Mahasiswa</p>
            </a>
             <?php } ?>
          </li>

          <li class="nav-item">
            <?php if ($_SESSION["level"] != 3) { ?>
            <a href="pegawai.php" class="nav-link">
              <i class="nav-icon fas fa-user"></i>
              <p>Data Pegawai</p>
            </a>
            <?php } ?>
          </li>

          <li class="nav-item">
            <a href="email.php" class="nav-link">
              <i class="nav-icon fas fa-envelope"></i>
              <p>Kirim Email</p>
            </a>
          </li>

          <li class="nav-item">     
            <a href="akun.php" class="nav-link">
              <i class="nav-icon fas fa-user"></i>
              <p>Data Akun</p>
            </a>
          </li>

          <li class="nav-item">
            <a href="logout.php"
               class="nav-link"
               onclick="return confirm('Yakin Anda Ingin Keluar?');">
              <i class="nav-icon fas fa-sign-out-alt"></i>
              <p>Logout</p>
            </a>
          </li>

        </ul>

      </nav>

    </div>
    <!-- /.sidebar -->

  </aside>