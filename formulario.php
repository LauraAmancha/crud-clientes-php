<?php
include "Cliente.php";

$cliente = new Cliente();

// Inicializar variables vacías
$id = "";
$nombre = "";
$email = "";
$telefono = "";

// Ver si estamos editando
if(isset($_GET['id'])) {
    $id = $_GET['id'];
    $c = $cliente->leerPorId($id); // Método que devuelve un solo cliente
    if($c) {
        $nombre = $c['nombre'];
        $email = $c['email'];
        $telefono = $c['telefono'];
    }
}

// Procesar envío del formulario
if($_SERVER['REQUEST_METHOD'] == "POST") {
    $id = isset($_POST['id']) ? $_POST['id'] : "";
    $nombre_post = trim($_POST['nombre']);
    $email_post = trim($_POST['email']);
    $telefono_post = trim($_POST['telefono']);

    // Validar campos
    if(empty($nombre_post) || empty($email_post) || empty($telefono_post)) {
        echo "<p style='color:red;'>Todos los campos son obligatorios.</p>";
    } elseif(!filter_var($email_post, FILTER_VALIDATE_EMAIL)) {
        echo "<p style='color:red;'>Email inválido.</p>";
    } elseif(!preg_match("/^[0-9]+$/", $telefono_post)) {
        echo "<p style='color:red;'>Teléfono inválido: solo números.</p>";
    } else {
        if($id != "") {
            // Editar cliente existente
            $cliente->actualizar($id, $nombre_post, $email_post, $telefono_post);
        } else {
            // Crear nuevo cliente
            $cliente->crear($nombre_post, $email_post, $telefono_post);
        }
        header("Location: index.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title><?php echo ($id != "") ? "Editar Cliente" : "Agregar Cliente"; ?></title>
</head>
<body>
<h2><?php echo ($id != "") ? "Editar Cliente" : "Agregar Cliente"; ?></h2>

<form method="post" action="formulario.php<?php echo ($id != "") ? '?id='.$id : ''; ?>">
    <label>Nombre:</label><br>
    <input type="text" name="nombre" value="<?php echo htmlspecialchars($nombre); ?>"><br><br>

    <label>Email:</label><br>
    <input type="text" name="email" value="<?php echo htmlspecialchars($email); ?>"><br><br>

    <label>Teléfono:</label><br>
    <input type="text" name="telefono" value="<?php echo htmlspecialchars($telefono); ?>"><br><br>

    <?php if($id != ""): ?>
        <input type="hidden" name="id" value="<?php echo $id; ?>">
    <?php endif; ?>

    <input type="submit" value="<?php echo ($id != "") ? "Actualizar" : "Agregar"; ?>">
</form>

<br>
<a href="index.php">Volver al listado</a>
</body>
</html>
