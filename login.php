<?php
session_start();
include 'db.php';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $correo = trim($_POST["correo"]);
    $contraseña = trim($_POST["contraseña"]);
    $sql = "SELECT * FROM usuarios WHERE correo = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $correo);
    $stmt->execute();
    $resultado = $stmt->get_result();
    if ($resultado->num_rows > 0) {
        $usuario = $resultado->fetch_assoc();
        if (password_verify($contraseña, $usuario['contraseña'])) {
            $_SESSION["usuario_id"] = $usuario["id"];
            $_SESSION["nombre"] = $usuario["nombre"];
            header("Location: home.php");
            exit();
        } else { echo "Contraseña incorrecta."; }
    } else { echo "Usuario no encontrado."; }
}
?>
<link rel='stylesheet' href='styles.css'>
<div class='container'>
<h2>Iniciar Sesión</h2>
<form method="POST">
<input type="email" name="correo" placeholder="Correo" required>
<input type="password" name="contraseña" placeholder="Contraseña" required>
<button type="submit">Ingresar</button>
</form>
<p>¿No tienes cuenta? <a href="register.php">Regístrate</a></p>
</div>
