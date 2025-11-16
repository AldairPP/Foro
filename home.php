<?php
session_start();
if (!isset($_SESSION["usuario_id"])) {
    header("Location: login.php");
    exit();
}
?>
<link rel='stylesheet' href='styles.css'>
<div class='container'>
<h2>Bienvenido, <?php echo htmlspecialchars($_SESSION["nombre"]); ?>!</h2>
<p>Esta es la "página protegida", ya que solo se tiene acceso mediante el login de una cuenta creada</p>
<a href="logout.php">Cerrar sesión</a>
</div>
