<?php
session_start();
if(!isset($_SESSION['user'])){ header('Location: login.php'); exit; }
include 'db.php';
$msg = '';
if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['create'])){
  $first = trim($_POST['first'] ?? '');
  $last = trim($_POST['last'] ?? '');
  if($first !== '' && $last !== ''){
    $stmt = $mysqli->prepare('INSERT INTO patients(first_name,last_name) VALUES (?,?)');
    $stmt->bind_param('ss',$first,$last);
    $stmt->execute();
    $msg = 'Paciente creado correctamente.';
  } else { $msg = 'Completa los campos.'; }
}
if(isset($_GET['del'])){
  $id = (int)$_GET['del'];
  $stmt = $mysqli->prepare('DELETE FROM patients WHERE id = ?');
  $stmt->bind_param('i',$id);
  $stmt->execute();
  header('Location: patients.php'); exit;
}
$res = $mysqli->query('SELECT * FROM patients ORDER BY id DESC');
include 'header.php';
?>
<div class="card shadow-sm">
  <div class="card-header"><h5 class="mb-0">Pacientes</h5></div>
  <div class="card-body">
    <?php if($msg): ?><div class="alert alert-info"><?= htmlspecialchars($msg) ?></div><?php endif; ?>
    <form method="post" class="row g-2 mb-3">
      <div class="col-md-5"><input name="first" class="form-control" placeholder="Nombre" required></div>
      <div class="col-md-5"><input name="last" class="form-control" placeholder="Apellido" required></div>
      <div class="col-md-2"><button name="create" class="btn btn-primary w-100">Guardar</button></div>
    </form>
    <div class="table-responsive">
      <table class="table table-hover align-middle">
        <thead class="table-light"><tr><th>ID</th><th>Nombre</th><th>Acciones</th></tr></thead>
        <tbody>
          <?php while($p = $res->fetch_assoc()): ?>
            <tr>
              <td><?= $p['id'] ?></td>
              <td><?= htmlspecialchars($p['first_name'] . ' ' . $p['last_name']) ?></td>
              <td>
                <a class="btn btn-sm btn-outline-secondary" href="patients_edit.php?id=<?= $p['id'] ?>">Editar</a>
                <button class="btn btn-sm btn-outline-danger" onclick="confirmDel('patients.php?del=<?= $p['id'] ?>')">Eliminar</button>
              </td>
            </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?php include 'footer.php'; ?>
