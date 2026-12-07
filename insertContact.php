<?php
require_once __DIR__ . '/../Contactos.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (
        isset($_POST['tarjeta'], $_POST['fecha'], $_POST['cvc'])
    ) {
      $contact = new Contactos(
            null,
            trim($_POST['tarjeta']),
            trim($_POST['fecha']),
            trim($_POST['cvc'])
        );

        if ($contact->addContacto()) {
            echo 'Datos de la solicitud almacenados, muchas gracias.';
        } 
    } else {
        echo 'Faltan campos obligatorios en el formulario.';
    }
}
