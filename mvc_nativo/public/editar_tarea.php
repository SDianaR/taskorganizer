<?php

require_once "../models/Task.php";

$task = new Task();

$id = $_GET['id'];

$tarea = $task->obtener($id);

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Tarea</title>
</head>
<body>

    <h1>Editar Tarea</h1>

    <form action="actualizar_tarea.php" method="POST">

        <input type="hidden" name="id" value="<?php echo $tarea['id']; ?>">

        <input type="text"
               name="titulo"
               value="<?php echo $tarea['titulo']; ?>"
               required>

        <br><br>

        <textarea name="descripcion"><?php echo $tarea['descripcion']; ?></textarea>

        <br><br>

        <button type="submit">
            Actualizar
        </button>

    </form>

</body>
</html>