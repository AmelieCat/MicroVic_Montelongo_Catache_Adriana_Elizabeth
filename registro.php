<?php
session_start();
if(isset($_SESSION["usuario_id"])) { header("Location: index.php"); exit; }
include "includes/conexion.php";
$error = ""; $exito = "";
if($_SERVER["REQUEST_METHOD"] === "POST"){
    $nombre = $conn->real_escape_string(trim($_POST["nombre"]));
    $correo = $conn->real_escape_string(trim($_POST["correo"]));
    $pass   = password_hash($_POST["password"], PASSWORD_DEFAULT);
    $existe = $conn->query("SELECT id FROM usuarios WHERE correo='$correo' LIMIT 1");
    if($existe->num_rows > 0){
        $error = "Ese correo ya está registrado.";
    } else {
        $conn->query("INSERT INTO usuarios (nombre,correo,password) VALUES ('$nombre','$correo','$pass')");
        $exito = "¡Cuenta creada! Ya puedes iniciar sesión.";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Registro — MicroVic</title>
  <style>
    *{box-sizing:border-box;margin:0;padding:0}
    body{font-family:Arial,sans-serif;background:#f0f4f3;display:flex;align-items:center;justify-content:center;min-height:100vh}
    .card{background:white;border-radius:12px;padding:36px 32px;width:100%;max-width:380px;box-shadow:0 2px 12px rgba(0,0,0,.08)}
    .logo{text-align:center;margin-bottom:24px}
    .logo h1{color:#1D9E75;font-size:22px}
    .logo p{color:#888;font-size:13px;margin-top:4px}
    label{display:block;font-size:13px;color:#555;margin-bottom:4px;margin-top:14px}
    input{width:100%;padding:9px 12px;border:1px solid #ddd;border-radius:7px;font-size:14px}
    input:focus{outline:none;border-color:#1D9E75}
    .btn{width:100%;padding:10px;background:#1D9E75;color:white;border:none;border-radius:7px;font-size:14px;cursor:pointer;margin-top:20px}
    .btn:hover{background:#178a64}
    .error{background:#fff0f0;color:#c0392b;border-radius:7px;padding:9px 12px;font-size:13px;margin-top:14px}
    .exito{background:#e8f5ef;color:#0F6E56;border-radius:7px;padding:9px 12px;font-size:13px;margin-top:14px}
    .link{text-align:center;margin-top:16px;font-size:13px;color:#888}
    .link a{color:#1D9E75;text-decoration:none}
  </style>
</head>
<body>
<div class="card">
  <div class="logo">
    <h1>🚌 MicroVic</h1>
    <p>Crear cuenta nueva</p>
  </div>
  <?php if($error): ?><div class="error"><?= $error ?></div><?php endif; ?>
  <?php if($exito): ?><div class="exito"><?= $exito ?> <a href="login.php">Entrar</a></div><?php endif; ?>
  <form method="POST">
    <label>Nombre</label>
    <input type="text" name="nombre" required placeholder="Tu nombre">
    <label>Correo electrónico</label>
    <input type="email" name="correo" required placeholder="tu@correo.com">
    <label>Contraseña</label>
    <input type="password" name="password" required placeholder="Mínimo 6 caracteres" minlength="6">
    <button class="btn" type="submit">Crear cuenta</button>
  </form>
  <div class="link">¿Ya tienes cuenta? <a href="login.php">Inicia sesión</a></div>
</div>
</body>
</html>