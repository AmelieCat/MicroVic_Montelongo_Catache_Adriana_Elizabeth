<?php
session_start();
if(isset($_SESSION["usuario_id"])) { header("Location: index.php"); exit; }
include "includes/conexion.php";
$error = "";
if($_SERVER["REQUEST_METHOD"] === "POST"){
    $correo = $conn->real_escape_string($_POST["correo"]);
    $pass   = $_POST["password"];
    $res    = $conn->query("SELECT * FROM usuarios WHERE correo='$correo' LIMIT 1");
    if($res && $row = $res->fetch_assoc()){
        if(password_verify($pass, $row["password"])){
            $_SESSION["usuario_id"]  = $row["id"];
            $_SESSION["usuario_nombre"] = $row["nombre"];
            header("Location: index.php"); exit;
        }
    }
    $error = "Correo o contraseña incorrectos.";
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Iniciar sesión — MicroVic</title>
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
    .link{text-align:center;margin-top:16px;font-size:13px;color:#888}
    .link a{color:#1D9E75;text-decoration:none}
  </style>
</head>
<body>
<div class="card">
  <div class="logo">
    <h1>🚌 MicroVic</h1>
    <p>Rutas de Ciudad Victoria</p>
  </div>
  <?php if($error): ?>
  <div class="error"><?= $error ?></div>
  <?php endif; ?>
  <form method="POST">
    <label>Correo electrónico</label>
    <input type="email" name="correo" required placeholder="tu@correo.com">
    <label>Contraseña</label>
    <input type="password" name="password" required placeholder="••••••••">
    <button class="btn" type="submit">Iniciar sesión</button>
  </form>
  <div class="link">¿No tienes cuenta? <a href="registro.php">Regístrate aquí</a></div>
</div>
</body>
</html>