<?php if(session_status() === PHP_SESSION_NONE) session_start(); ?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Sistema Hospital</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    :root { --primary: #0d6efd; } /* azul */
    .brand { font-weight:700; color:var(--primary); }
    .card-header { background: linear-gradient(90deg, rgba(13,110,253,0.06), rgba(13,110,253,0.02)); }
  </style>
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-white bg-white shadow-sm">
  <div class="container">
    <a class="navbar-brand brand" href="index.php">Hospital <small class="text-muted">Gestión</small></a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navMenu">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <?php if(isset($_SESSION['user'])): ?>
        <li class="nav-item"><a class="nav-link" href="patients.php">Pacientes</a></li>
        <li class="nav-item"><a class="nav-link" href="appointments.php">Citas</a></li>
        <?php endif; ?>
      </ul>
      <div class="d-flex">
        <?php if(isset($_SESSION['user'])): ?>
          <div class="me-2 align-self-center">Hola, <strong><?= htmlspecialchars($_SESSION['user']['name']) ?></strong></div>
          <a class="btn btn-outline-primary" href="logout.php">Cerrar sesión</a>
        <?php else: ?>
          <a class="btn btn-primary" href="login.php">Iniciar sesión</a>
        <?php endif; ?>
      </div>
    </div>
  </div>
</nav>
<div class="container my-4">
