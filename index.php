<?php
session_start();
if(!isset($_SESSION['user'])){ header('Location: login.php'); exit; }
include 'header.php';
?>
<div class="row">
  <div class="col-md-8">
    <div class="card shadow-sm mb-3">
      <div class="card-header"><h6 class="mb-0">Resumen</h6></div>
      <div class="card-body">
        <div class="row">
          <div class="col-sm-6 mb-2">
            <div class="p-3 bg-white rounded shadow-sm">
              <h5 id="patientsCount">Pacientes</h5>
              <p class="lead">Ver y administrar pacientes</p>
              <a href="patients.php" class="btn btn-outline-primary btn-sm">Ir a Pacientes</a>
            </div>
          </div>
          <div class="col-sm-6 mb-2">
            <div class="p-3 bg-white rounded shadow-sm">
              <h5>Citas</h5>
              <p class="lead">Crear y visualizar citas</p>
              <a href="appointments.php" class="btn btn-outline-primary btn-sm">Ir a Citas</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card shadow-sm mb-3">
      <div class="card-header"><h6 class="mb-0">Información</h6></div>
      <div class="card-body">
        <p class="mb-1"><strong>Usuario:</strong> <?= htmlspecialchars($_SESSION['user']['name']) ?></p>
        <p class="mb-1"><strong>Email:</strong> <?= htmlspecialchars($_SESSION['user']['email']) ?></p>
      </div>
    </div>
  </div>
</div>
<?php include 'footer.php'; ?>
