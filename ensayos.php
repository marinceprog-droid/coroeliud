<?php
include("conexion.php");$mensaje="";
if($_SERVER["REQUEST_METHOD"]==="POST"){$b=$_POST["button"]??"";$id=(int)($_POST["id_ensayo"]??0);$f=$_POST["fecha"]??"";$h=$_POST["hora"]??"";$l=trim($_POST["lugar"]??"");
if($b==="Insertar"){$s=$con->prepare("INSERT INTO ensayos(fecha,hora,lugar) VALUES(?,?,?)");$s->bind_param("sss",$f,$h,$l);$mensaje=$s->execute()?"Ensayo insertado.":"Error: ".$s->error;}
elseif($b==="Actualizar"){$s=$con->prepare("UPDATE ensayos SET fecha=?,hora=?,lugar=? WHERE id_ensayo=?");$s->bind_param("sssi",$f,$h,$l,$id);$mensaje=$s->execute()?"Ensayo actualizado.":"Error: ".$s->error;}
elseif($b==="Eliminar"){$s=$con->prepare("DELETE FROM ensayos WHERE id_ensayo=?");$s->bind_param("i",$id);$mensaje=$s->execute()?"Ensayo eliminado.":"No se puede eliminar: tiene asistencias relacionadas.";}}
$datos=$con->query("SELECT * FROM ensayos ORDER BY fecha DESC")->fetch_all(MYSQLI_ASSOC);
?>
<!doctype html><html lang="es"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Ensayos</title><link rel="stylesheet" href="FormCss/practica2.css"></head><body>
    <div class="contenedor-logo">
    <img src="image/logo.png" alt="Logo Coro Eliud">
</div><div class="filtro"></div><div class="contenido"><div class="formulario">
<h1>Formulario de la tabla Ensayos</h1><form method="post"><label>ID del ensayo (para actualizar/eliminar):</label><br><input type="number" name="id_ensayo"><br><br><label>Fecha:</label><br><input type="date" name="fecha" required><br><br><label>Hora:</label><br><input type="time" name="hora"><br><br><label>Lugar:</label><br><input name="lugar" maxlength="100"><br><br><input type="submit" name="button" value="Insertar"><input type="submit" name="button" value="Actualizar"><input type="submit" name="button" value="Eliminar"></form><p><?=htmlspecialchars($mensaje)?></p>
<h2>Ensayos registrados</h2><table border="1" cellpadding="6"><tr><th>ID</th><th>Fecha</th><th>Hora</th><th>Lugar</th></tr><?php foreach($datos as $d): ?><tr><td><?=$d["id_ensayo"]?></td><td><?=htmlspecialchars($d["fecha"])?></td><td><?=htmlspecialchars($d["hora"])?></td><td><?=htmlspecialchars($d["lugar"])?></td></tr><?php endforeach; ?></table><p><a href="index(1).html">Inicio</a></p></div></div></body></html>