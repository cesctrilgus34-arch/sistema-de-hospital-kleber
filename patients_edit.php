<?php
session_start(); if(!isset($_SESSION['user'])){ header('Location: login.php'); exit; }
include 'db.php';
$id = (int)($_GET['id'] ?? 0);
if($id <= 0) { header('Location: patients.php'); exit; }
$msg = '';
if($_SERVER['REQUEST_METHOD'] === 'POST'){
  $first = $_POST['first'] ?? ''; $last = $_POST['last'] ?? '';
  $stmt = $mysqli->prepare('UPDATE patients SET first_name=?, last_name=? WHERE id=?');
  $stmt->bind_param('ssi', $first, $last, $id); $stmt->execute();
  $msg = 'Paciente actualizado.';
}
$stmt = $mysqli->prepare('SELECT * FROM patients WHERE id = ?'); $stmt->bind_param('i',$id); $stmt->execute(); $res = $stmt->get_result()->fetch_assoc();
include 'header.php';
?>
<div class="card shadow-sm">
  <div class="card-header"><h5 class="mb-0">Editar Paciente</h5></div>
  <div class="card-body">
    <?php if($msg): ?><div class="alert alert-success"><?= htmlspecialchars($msg) ?></div><?php endif; ?>
    <form method="post" class="row g-2">
      <div class="col-md-6"><label class="form-label">Nombre</label><input name="first" value="<?= htmlspecialchars($res['first_name']) ?>" class="form-control" required></div>
      <div class="col-md-6"><label class="form-label">Apellido</label><input name="last" value="<?= htmlspecialchars($res['last_name']) ?>" class="form-control" required></div>
      <div class="col-12 mt-2"><button class="btn btn-primary">Guardar</button> <a href="patients.php" class="btn btn-link">Cancelar</a></div>
    </form>
  </div>
</div>
<?php include 'footer.php'; ?>
