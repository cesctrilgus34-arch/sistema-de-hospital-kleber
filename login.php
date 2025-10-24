<?php
session_start();
include 'db.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $email = $_POST['email'] ?? '';
  $password = $_POST['password'] ?? '';
  // Prepared statement (simple plaintext password matching)
  $stmt = $mysqli->prepare('SELECT id,name,email,password FROM users WHERE email = ? LIMIT 1');
  $stmt->bind_param('s', $email);
  $stmt->execute();
  $res = $stmt->get_result();
  if ($row = $res->fetch_assoc()) {
    if ($row['password'] === $password) {
      $_SESSION['user'] = $row;
      header('Location: index.php'); exit;
    } else { $error = 'Credenciales inválidas.'; }
  } else { $error = 'Usuario no encontrado.'; }
}
include 'header.php';
?>
<div class="row justify-content-center">
  <div class="col-md-5">
    <div class="card shadow-sm">
      <div class="card-header"><h5 class="mb-0">Iniciar sesión</h5></div>
      <div class="card-body">
        <?php if($error): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>
        <form method="post" class="needs-validation" novalidate>
          <div class="mb-3"><label class="form-label">Email</label><input type="email" name="email" class="form-control" required></div>
          <div class="mb-3"><label class="form-label">Contraseña</label><input type="password" name="password" class="form-control" required></div>
          <div class="d-grid"><button class="btn btn-primary">Entrar</button></div>
        </form>
      </div>
      <div class="card-footer text-muted small">Credenciales de prueba: admin@hospital.com / admin</div>
    </div>
  </div>
</div>
<?php include 'footer.php'; ?>
