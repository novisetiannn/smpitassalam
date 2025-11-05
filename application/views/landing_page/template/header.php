
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>SMP IT ASSALAM - TANAH LAUT</title>
  <meta content="" name="description">
  <meta content="" name="keywords">

  <!-- Favicons -->
  <link href="<?= base_url()?>assets/gambar/logo/logo.png" rel="icon">
  <!-- <link href="<?= base_url()?>assets/img/apple-touch-icon.png" rel="apple-touch-icon"> -->

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,700,700i|Raleway:300,400,500,700,800" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="<?= base_url()?>assets/vendor/aos/aos.css" rel="stylesheet">
  <link href="<?= base_url()?>assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="<?= base_url()?>assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="<?= base_url()?>assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
  <link href="<?= base_url()?>assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">

  <!-- Template Main CSS File -->
  <link href="<?= base_url()?>assets/css/style.css" rel="stylesheet">

  <!-- =======================================================
  * Template Name: TheEvent
  * Updated: Sep 18 2023 with Bootstrap v5.3.2
  * Template URL: https://bootstrapmade.com/theevent-conference-event-bootstrap-template/
  * Author: BootstrapMade.com
  * License: https://bootstrapmade.com/license/
  ======================================================== -->
</head>


<body>

  <!-- ======= Header ======= -->
  <header id="header" class="d-flex align-items-center ">
    <div class="container-fluid container-xxl d-flex align-items-center">
    <div class="container">

        <div id="logo" class="me-auto">
            <!-- Uncomment below if you prefer to use a text logo -->
            <!-- <h1><a href="index.html">The<span>Event</span></a></h1>-->
            <a href="<?= base_url('landing_page')?>" class="scrollto"><img src="<?= base_url()?>assets/gambar/logo/logo.png" alt="" title="">
                <span class="text-white"><b>SMP IT ASSALAM</b></span>
            </a>
        </div>
    </div>

      <nav id="navbar" class="navbar order-last order-lg-0">
        <ul>
          <li><a class="nav-link scrollto active" href="<?= base_url()?>">Beranda</a></li>
          <li><a class="nav-link scrollto" href="#berita">Berita</a></li>
          <li class="dropdown"><a href="#"><span>Profile</span> <i class="bi bi-chevron-down"></i></a>
          <ul>
            <li><a href="#visi">Visi Misi</a></li>
            <li><a href="#pengelola">Pengelola Sekolah</a></li>
          </ul>
        </li>
          <li><a class="nav-link scrollto" href="#kurikulum">Kurikulum</a></li>
          <li><a class="nav-link scrollto" href="#hotels">Prestasi</a></li>
          <li><a class="nav-link scrollto" href="#eskuls">Ekstrakurikuler</a></li>
          <li><a class="nav-link scrollto" href="#speakers">Fasilitas</a></li>
          <li><a class="nav-link scrollto" href="#program">Program Unggulan</a></li>
          <li><a class="nav-link scrollto" href="<?= base_url('auth')?>">Login</a></li>
        </ul>
        <i class="bi bi-list mobile-nav-toggle"></i>
      </nav><!-- .navbar -->

    </div>
  </header><!-- End Header -->