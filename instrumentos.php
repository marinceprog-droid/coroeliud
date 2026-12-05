<?php
include("conexion.php"); $mensaje="";
if($_SERVER["REQUEST_METHOD"]==="POST"){$b=$_POST["button"]??"";$id=(int)($_POST["id_instrumento"]??0);$n=trim($_POST["nombre_instrumento"]??"");
if($b==="Insertar"){$s=$con->prepare("INSERT INTO instrumentos(nombre_instrumento) VALUES(?)");$s->bind_param("s",$n);$mensaje=$s->execute()?"Instrumento insertado.":"Error: ".$s->error;}
elseif($b==="Actualizar"){$s=$con->prepare("UPDATE instrumentos SET nombre_instrumento=? WHERE id_instrumento=?");$s->bind_param("si",$n,$id);$mensaje=$s->execute()?"Instrumento actualizado.":"Error: ".$s->error;}
elseif($b==="Eliminar"){$s=$con->prepare("DELETE FROM instrumentos WHERE id_instrumento=?");$s->bind_param("i",$id);$mensaje=$s->execute()?"Instrumento eliminado.":"No se puede eliminar: está asignado a un integrante.";}}
$datos=$con->query("SELECT * FROM instrumentos ORDER BY id_instrumento")->fetch_all(MYSQLI_ASSOC);
?>
<!doctype html><html lang="es"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Instrumentos</title><link rel="stylesheet" href="FormCss/practica2.css"></head><body>
    <div class="contenedor-logo">
    <img src="image/logo.png" alt="Logo Coro Eliud">
</div><div class="filtro"></div><div class="contenido"><div class="formulario">
<h1>Formulario de la tabla Instrumentos</h1><form method="post"><label>ID (para actualizar/eliminar):</label><br><input type="number" name="id_instrumento"><br><br><label>Nombre del instrumento:</label><br><input name="nombre_instrumento" maxlength="50" required><br><br><input type="submit" name="button" value="Insertar"><input type="submit" name="button" value="Actualizar"><input type="submit" name="button" value="Eliminar"></form><p><?=htmlspecialchars($mensaje)?></p>
<h2>Instrumentos registrados</h2><table border="1" cellpadding="6"><tr><th>ID</th><th>Instrumento</th></tr><?php foreach($datos as $d): ?><tr><td><?=$d["id_instrumento"]?></td><td><?=htmlspecialchars($d["nombre_instrumento"])?></td></tr><?php endforeach; ?></table><p><a href="index(1).html">Inicio</a></p></div></div></body></html>