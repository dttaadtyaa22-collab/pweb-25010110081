<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= html_escape($title ?? 'Admin') ?> - Toko Elektronik Duta</title>

  <link rel="stylesheet" href="<?= base_url('assets/css/bootstrap.min.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/css/adminlte.min.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/font/css/all.min.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/css/dataTables.bootstrap5.min.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/css/select2.min.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/css/summernote-bs5.min.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/css/cropper.min.css') ?>">
</head>
<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
<div class="app-wrapper">

  <!-- Navbar -->
  <nav class="app-header navbar navbar-expand bg-body">
    <div class="container-fluid">
      <a class="navbar-brand" href="<?= base_url('kategori') ?>">Toko Elektronik Duta</a>
      <ul class="navbar-nav ms-auto">
        <li class="nav-item">
          <span class="nav-link"><?= html_escape($this->session->userdata('user_name')) ?></span>
        </li>
        <li class="nav-item">
          <a class="nav-link btn btn-danger btn-sm text-white" href="<?= base_url('auth/logout') ?>">Logout</a>
        </li>
      </ul>
    </div>
  </nav>

  <!-- Sidebar -->
  <aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
    <div class="sidebar-brand">
      <a href="<?= base_url('kategori') ?>" class="brand-link">Admin Toko</a>
    </div>
    <div class="sidebar-wrapper">
      <nav class="mt-2">
        <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview">
          <li class="nav-item">
            <a href="<?= base_url('kategori') ?>" class="nav-link"><span>Kategori</span></a>
          </li>
          <li class="nav-item">
            <a href="<?= base_url('produk') ?>" class="nav-link"><span>Produk</span></a>
          </li>
        </ul>
      </nav>
    </div>
  </aside>

  <!-- Main content -->
  <main class="app-main">
    <div class="app-content">
      <div class="container-fluid pt-3">