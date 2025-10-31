<?php
require_once './src/db.php';
session_start();

$_SESSION["cedula"] = 12345;

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Radicados</title>
</head>

<body>
    <?php
    echo $_SESSION["cedula"];
    ?>
    <a href="public/form.php">Form</a>
    <a href="public/selecionar_radicado.php">Seleccionar radicado</a>
</body>

</html>