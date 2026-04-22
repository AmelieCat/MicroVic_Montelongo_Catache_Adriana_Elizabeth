<?php
header("Content-Type: application/json");
include "../includes/conexion.php";
$id = intval($_GET["id_ruta"] ?? 0);
$stmt = $conn->prepare("SELECT latitud,longitud FROM puntos_ruta WHERE id_ruta=? ORDER BY orden ASC");
$stmt->bind_param("i",$id);
$stmt->execute();
$res = $stmt->get_result();
$puntos = [];
while($row = $res->fetch_assoc()) $puntos[] = [(float)$row["latitud"],(float)$row["longitud"]];
echo json_encode($puntos);
?>