<?php

require_once "../models/Task.php";

$task = new Task();

$tareas = $task->mostrar();

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>

<style>

body{
    font-family: Arial, sans-serif;
    background:#f4f6f9;
    margin:30px;
}

h1,h2{
    color:#2c3e50;
}

form{
    background:white;
    padding:20px;
    border-radius:10px;
    width:400px;
    box-shadow:0px 2px 10px rgba(0,0,0,0.2);
}

input, textarea{
    width:95%;
    padding:10px;
    margin:8px 0;
    border:1px solid #ccc;
    border-radius:5px;
}

button{
    background:#3498db;
    color:white;
    border:none;
    padding:10px 15px;
    border-radius:5px;
    cursor:pointer;
}

button:hover{
    background:#2980b9;
}

.tarea{
    background:white;
    padding:15px;
    margin-top:15px;
    border-radius:10px;
    box-shadow:0px 2px 8px rgba(0,0,0,0.1);
}

.estado{
    color:green;
    font-weight:bold;
}

a{
    text-decoration:none;
    color:#3498db;
    font-weight:bold;
}

a:hover{
    color:#1f618d;
}

hr{
    border:1px solid #ddd;
}

</style>

</head>

<body>

<h1>Bienvenido a TaskOrganizer</h1>

<hr>

<h2>Crear Tarea</h2>

<form action="guardar_tarea.php" method="POST">

<input type="text"
name="titulo"
placeholder="Título"
required>

<textarea
name="descripcion"
placeholder="Descripción"></textarea>

<br>

<button type="submit">

Guardar Tarea

</button>

</form>

<hr>

<h2>Lista de Tareas</h2>

<?php foreach($tareas as $tarea): ?>

<div class="tarea">

<h3>

<?php echo $tarea['titulo']; ?>

</h3>

<p>

<?php echo $tarea['descripcion']; ?>

</p>

<strong class="estado"
id="estado-<?php echo $tarea['id']; ?>">

Estado:
<?php echo $tarea['estado']; ?>

</strong>

<br><br>

<button onclick="completar(<?php echo $tarea['id']; ?>)">

Completar

</button>

<br><br>

<a href="editar_tarea.php?id=<?php echo $tarea['id']; ?>">

Editar

</a>

<br><br>

<a href="eliminar_tarea.php?id=<?php echo $tarea['id']; ?>">

Eliminar

</a>

</div>

<?php endforeach; ?>


<script>

function completar(id){

fetch("cambiar_estado.php",{

method:"POST",

headers:{
"Content-Type":"application/x-www-form-urlencoded"
},

body:"id="+id

})

.then(response=>response.text())

.then(data=>{

if(data=="OK"){

document.getElementById("estado-"+id).innerHTML=
"Estado: Completada";

}

});

}

</script>

</body>
</html>