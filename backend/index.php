<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

$response = [
    "status" => "active",
    "greeting" => "¡Hola desde el Backend PHP!",
    "promo_message" => "¡Especial de PHP! 20% de descuento en todos los productos hoy.",
    "server_time" => date("H:i:s")
];

echo json_encode($response);
?>

