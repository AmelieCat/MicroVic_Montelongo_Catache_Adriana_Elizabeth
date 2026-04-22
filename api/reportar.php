<?php
header("Content-Type: application/json");
include "../includes/conexion.php";
$data = json_decode(file_get_contents("php://input"), true);
$id_ruta = intval($data["id_ruta"] ?? 0);
$desc = $conn->real_escape_string($data["descripcion"] ?? "");
if(empty($desc)){ echo json_encode(["ok"=>false]); exit; }
$conn->query("INSERT INTO incidentes (id_ruta,descripcion) VALUES ($id_ruta,'$desc')");
echo json_encode(["ok"=>true]);
?>