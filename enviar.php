<?php
header('Content-Type: application/json');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = filter_var($_POST['nombre'] ?? '', FILTER_SANITIZE_STRING);
    $correo = filter_var($_POST['correo'] ?? '', FILTER_SANITIZE_EMAIL);
    $telefono = filter_var($_POST['telefono'] ?? '', FILTER_SANITIZE_STRING);
    $solucion = filter_var($_POST['solucion'] ?? '', FILTER_SANITIZE_STRING);
    $ciudad = filter_var($_POST['ciudad'] ?? '', FILTER_SANITIZE_STRING);
    $proyecto = filter_var($_POST['proyecto'] ?? '', FILTER_SANITIZE_STRING);

    if (empty($nombre) || empty($correo) || empty($telefono)) {
        echo json_encode(["success" => false, "message" => "Faltan campos requeridos."]);
        exit;
    }

    $to = "sales@lucernaenergy.com";
    $subject = "Nueva cotización de proyecto - Lucerna Energy";
    $message = "Has recibido una nueva solicitud de cotización.\n\n".
               "Nombre: $nombre\n".
               "Correo: $correo\n".
               "Teléfono: $telefono\n".
               "Tipo de Solución: $solucion\n".
               "Ciudad: $ciudad\n".
               "Proyecto:\n$proyecto\n";

    $headers = "From: noreply@lucernaenergy.com\r\n";
    $headers .= "Reply-To: $correo\r\n";

    if (mail($to, $subject, $message, $headers)) {
        echo json_encode(["success" => true]);
    } else {
        echo json_encode(["success" => false, "message" => "No se pudo enviar la información. Intente de nuevo."]);
    }
} else {
    echo json_encode(["success" => false, "message" => "Método no permitido."]);
}
?>
