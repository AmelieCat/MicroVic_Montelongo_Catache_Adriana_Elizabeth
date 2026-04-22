<?php
session_start();
header("Content-Type: application/json");
include "../includes/conexion.php";
if(!isset($_SESSION["usuario_id"])){ echo json_encode(["error"=>"no_auth"]); exit; }
$uid = intval($_SESSION["usuario_id"]);
$method = $_SERVER["REQUEST_METHOD"];

if($method === "GET"){
    $res = $conn->query("SELECT r.id, r.numero, r.nombre, r.color FROM favoritos f JOIN rutas r ON f.id_ruta=r.id WHERE f.id_usuario=$uid");
    $favs = [];
    while($row = $res->fetch_assoc()) $favs[] = $row;
    echo json_encode($favs);
} elseif($method === "POST"){
    $data = json_decode(file_get_contents("php://input"), true);
    $id_ruta = intval($data["id_ruta"] ?? 0);
    $existe = $conn->query("SELECT id FROM favoritos WHERE id_usuario=$uid AND id_ruta=$id_ruta");
    if($existe->num_rows > 0){
        $conn->query("DELETE FROM favoritos WHERE id_usuario=$uid AND id_ruta=$id_ruta");
        echo json_encode(["accion"=>"eliminado"]);
    } else {
        $conn->query("INSERT INTO favoritos (id_usuario,id_ruta) VALUES ($uid,$id_ruta)");
        echo json_encode(["accion"=>"agregado"]);
    }
}
?>