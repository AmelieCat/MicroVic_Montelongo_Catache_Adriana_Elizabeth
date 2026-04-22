<?php
header("Content-Type: application/json");
include __DIR__ . "/../includes/conexion.php";

$query = "SELECT i.id, i.descripcion, i.fecha_hora, r.nombre as ruta_nombre, r.numero as ruta_numero 
          FROM incidentes i 
          LEFT JOIN rutas r ON i.id_ruta = r.id 
          ORDER BY i.fecha_hora DESC LIMIT 20";


$res = $conn->query($query);
$anuncios = [];

if ($res) {
    while ($row = $res->fetch_assoc()) {
        $anuncios[] = $row;
    }
}
else {
    echo json_encode(["error" => $conn->error]);
    exit;
}

echo json_encode($anuncios);
?>
