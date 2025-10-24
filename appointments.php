<?php
session_start(); if(!isset($_SESSION['user'])){ header('Location: login.php'); exit; }
include 'db.php';
$msg = '';
if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['create'])){
  $patient = (int)($_POST['patient'] ?? 0);
  $date = $_POST['date'] ?? '';
  if($patient>0 && $date!=''){
    $stmt = $mysqli->prepare('INSERT INTO appointments(patient_id,user_id,scheduled_at) VALUES (?,?,?)');
    $uid = (int)$_SESSION['user']['id'];
    $stmt->bind_param('iis',$patient,$uid,$date);
    $stmt->execute();
    $msg = 'Cita agendada correctamente.';
  } else { $msg = 'Completa los campos.'; }
}
$patients = $mysqli->query('SELECT * FROM patients ORDER BY first_name');
$apps = $mysqli->query('SELECT a.id, a.scheduled_at, p.first_name, p.last_name FROM appointments a JOIN patients p ON a.patient_id = p.id ORDER BY a.scheduled_at DESC');
include 'header.php';
?>
<div class="card shadow-sm">
  <div class="card-header"><h5 class="mb-0">Citas</h5></div>
  <div class="card-body">
    <?php if($msg): ?><div class="alert alert-info"><?= htmlspecialchars($msg) ?></div><?php endif; ?>
    <form method="post" class="row g-2 mb-3">
      <div class="col-md-6">
        <label class="form-label">Paciente</label>
        <select name="patient" class="form-select" required>
          <?php while($p = $patients->fetch_assoc()): ?>
            <option value="<?= $p['id'] ?>"><?= htmlspecialchars($p['first_name'] . ' ' . $p['last_name']) ?></option>
          <?php endwhile; ?>
        </select>
      </div>
      <div class="col-md-4">
        <label class="form-label">Fecha y hora</label>
        <input type="datetime-local" name="date" class="form-control" required>
      </div>
      <div class="col-md-2 align-self-end"><button name="create" class="btn btn-primary w-100">Guardar</button></div>
    </form>
    <div class="table-responsive">
      <table class="table table-striped">
        <thead class="table-light"><tr><th>ID</th><th>Paciente</th><th>Fecha</th></tr></thead>
        <tbody>
          <?php while($a = $apps->fetch_assoc()): ?>
            <tr>
              <td><?= $a['id'] ?></td>
              <td><?= htmlspecialchars($a['first_name'] . ' ' . $a['last_name']) ?></td>
              <td><?= htmlspecialchars($a['scheduled_at']) ?></td>
            </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?php include 'footer.php'; ?>
