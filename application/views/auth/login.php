<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Login Admin - Toko Elektronik Duta</title>
  <link rel="stylesheet" href="<?= base_url('assets/css/bootstrap.min.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/css/adminlte.min.css') ?>">
</head>
<body class="login-page bg-body-secondary">
<div class="login-box">
  <div class="card card-outline card-primary">
    <div class="card-header text-center">
      <b>Admin</b> Toko Elektronik Duta
    </div>
    <div class="card-body">

      <?php if ($this->session->flashdata('error')): ?>
        <div class="alert alert-danger">
          <?= html_escape($this->session->flashdata('error')) ?>
        </div>
      <?php endif; ?>

      <?= form_open('auth/login') ?>
        <div class="mb-3">
          <label>Email</label>
          <input type="email" name="user_email" class="form-control" required>
        </div>
        <div class="mb-3">
          <label>Password</label>
          <input type="password" name="user_password" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary w-100">Login</button>
      <?= form_close() ?>

    </div>
  </div>
</div>
<script src="<?= base_url('assets/js/bootstrap.bundle.min.js') ?>"></script>
</body>
</html>