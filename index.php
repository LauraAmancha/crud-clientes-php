<?php
include "Cliente.php";

$cliente = new Cliente();

// Procesar eliminación
if($_SERVER['REQUEST_METHOD'] == "POST" && isset($_POST['accion']) && $_POST['accion'] == "eliminar") {
    $cliente->eliminar($_POST['id']);
    header("Location: index.php");
    exit;
}

// Leer todos los clientes
$clientes = $cliente->leer();
$buscar = isset($_GET['buscar']) ? $_GET['buscar'] : '';
$orden = isset($_GET['orden']) ? $_GET['orden'] : "id";
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>CRUD Clientes - PHP POO</title>
    <style>
        table { border-collapse: collapse; width: 80%; }
        th, td { border: 1px solid #444; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        tr:nth-child(even) { background-color: #f9f9f9; }
        a { text-decoration: none; color: blue; }
    </style>
</head>
<body>
<h2>CRUD Clientes - PHP POO</h2>
<a href="formulario.php">Agregar Cliente</a>
<br><br>

<form method="get" action="index.php">
    <input type="text" name="buscar" placeholder="Buscar por nombre o email">
    <input type="submit" value="Buscar">
</form>
<br>

<table border="1" cellpadding="5" cellspacing="0">
    <tr>
        <th><a href="index.php?orden=id">ID</a></th>
        <th><a href="index.php?orden=nombre">Nombre</a></th>
        <th><a href="index.php?orden=email">Email</a></th>
        <th><a href="index.php?orden=telefono">Teléfono</a></th>
        <th>Acciones</th>
    </tr>
    <?php
    if (!empty($clientes)) {
        foreach ($clientes as $c) {
            echo "<tr>";
            echo "<td>" . $c['id'] . "</td>";

            // Resaltar coincidencias en nombre y email
            $nombre_resaltado = $c['nombre'];
            $email_resaltado = $c['email'];
            if($buscar != "") {
                $nombre_resaltado = str_ireplace($buscar, "<mark>$buscar</mark>", $c['nombre']);
                $email_resaltado = str_ireplace($buscar, "<mark>$buscar</mark>", $c['email']);
            }

            echo "<td>" . $nombre_resaltado . "</td>";
            echo "<td>" . $email_resaltado . "</td>";

            echo "<td>" . $c['telefono'] . "</td>";

            // Acciones: Editar / Eliminar
            echo "<td>";
            echo '<a href="formulario.php?id=' . $c['id'] . '">Editar</a> ';
            echo '<form style="display:inline;" method="post" action="index.php" onsubmit="return confirm(\'¿Seguro que quieres eliminar este cliente?\');">';
            echo '<input type="hidden" name="id" value="' . $c['id'] . '">';
            echo '<input type="hidden" name="accion" value="eliminar">';
            echo '<input type="submit" value="Eliminar">';
            echo '</form>';
            echo "</td>";

            echo "</tr>";
        }
    } else {
        echo "<tr><td colspan='5' style='text-align:center;'>No hay clientes agregados.</td></tr>";
    }
    ?>
</table>
</body>
</html>
