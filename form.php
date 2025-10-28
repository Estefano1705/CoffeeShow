<?php
// Aseguramos que estamos devolviendo JSON
header('Content-Type: application/json');

// Requerimos los archivos de PHPMailer
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/PHPMailer.php';
require 'PHPMailer/Exception.php';
require 'PHPMailer/SMTP.php';

// Solo permitimos solicitudes POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['status' => 'error', 'message' => 'Método no permitido.']);
    exit;
}

// Recuperamos y decodificamos el JSON recibido
$inputJSON = file_get_contents('php://input'); // Lee el contenido crudo de la solicitud
$formData = json_decode($inputJSON, true); // Lo decodificamos como un array asociativo

// Verificamos que los datos sean válidos
if (json_last_error() !== JSON_ERROR_NONE || !is_array($formData)) {
    echo json_encode(['status' => 'error', 'message' => 'Los datos enviados no son válidos.' , 'datos' => $_GET]);
    exit;
}

// Recuperamos los valores enviados
$nombre = $formData['Nombre'] ?? ''; // Si no está definido, será vacío
$empresa = $formData['Empresa'] ?? 'N/A';
$email = $formData['Email'] ?? '';
$telefono = $formData['Telefono'] ?? 'N/A';
$mensaje = $formData['Mensaje'] ?? '';
$stand = isset($formData['Stand']) && $formData['Stand'] == 1 ? 'Sí' : 'No';
$auspiciante = isset($formData['Auspiciante']) && $formData['Auspiciante'] == 1 ? 'Sí' : 'No';
$autorizo = isset($formData['Autorizo']) && $formData['Autorizo'] == 1 ? 'Sí' : 'No';

// Validaciones básicas
if (empty($nombre) || empty($email) || empty($mensaje)) {
    echo json_encode(['status' => 'error', 'message' => 'Por favor completa todos los campos obligatorios.']);
    exit;
}

// Configuración de PHPMailer para enviar el correo
$mail = new PHPMailer(true);
try {
    // Configuración del servidor SMTP
    $mail->isSMTP();
    $mail->Host = 'mail.derepcompany.dev';
    $mail->SMTPAuth = true;
    $mail->Username = 'altura@derepcompany.dev';
    $mail->Password = 'Panchito1705.';
    $mail->SMTPSecure = 'tls';
    $mail->Port = 587;

    // Configuración del correo
    $mail->setFrom('altura@derepcompany.dev', 'Wom');
    $mail->addAddress('derepcompany@gmail.com', 'Evento Wom'); // Destinatario
    $mail->Subject = 'Nuevo mensaje desde el formulario';

    // Contenido del correo
    $mail->isHTML(true);
    $mail->Body = "
        <h2>Nuevo mensaje desde el formulario web</h2>
        <p><strong>Nombre:</strong> {$nombre}</p>
        <p><strong>Empresa:</strong> {$empresa}</p>
        <p><strong>Email:</strong> {$email}</p>
        <p><strong>Teléfono:</strong> {$telefono}</p>
        <p><strong>Mensaje:</strong> {$mensaje}</p>
        <p><strong>Interesado en Stand:</strong> {$stand}</p>
        <p><strong>Interesado en Auspiciar:</strong> {$auspiciante}</p>
        <p><strong>Aceptó términos:</strong> {$autorizo}</p>
    ";
    $mail->AltBody = "Nuevo mensaje desde el formulario web\n
                      Nombre: {$nombre}\n
                      Empresa: {$empresa}\n
                      Email: {$email}\n
                      Teléfono: {$telefono}\n
                      Mensaje: {$mensaje}\n
                      Interesado en Stand: {$stand}\n
                      Interesado en Auspiciar: {$auspiciante}\n
                      Aceptó términos: {$autorizo}";

    // Enviamos el correo
    $mail->send();
    echo json_encode(['status' => 'success', 'message' => 'Correo enviado correctamente.']);
} catch (Exception $e) {
    echo json_encode(['status' => 'error', 'message' => 'Error al enviar el correo: ' . $mail->ErrorInfo]);
}