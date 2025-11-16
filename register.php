<?php
include 'db.php';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = trim($_POST["nombre"]);
    $correo = trim($_POST["correo"]);
    $contraseña = trim($_POST["contraseña"]);
    if (!empty($nombre) && !empty($correo) && !empty($contraseña)) {
        $hash = password_hash($contraseña, PASSWORD_DEFAULT);
        $sql = "INSERT INTO usuarios (nombre, correo, contraseña) VALUES (?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sss", $nombre, $correo, $hash);
        if ($stmt->execute()) {
            echo "Registro exitoso. <a href='login.php'>Inicia sesión</a>";
        } else { echo "Error: el correo ya existe."; }
        $stmt->close();
    } else { echo "Completa todos los campos."; }
}
?>
<link rel='stylesheet' href='styles.css'>
<div class='container'>
<h2>Registro</h2>
<form method="POST">
<input type="text" name="nombre" placeholder="Nombre" required>
<input type="email" name="correo" placeholder="Correo" required>
<input type="password" name="contraseña" placeholder="Contraseña" required>
<button type="submit">Registrarse</button>
</form>
</div>
