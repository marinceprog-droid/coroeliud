<?php
include("conexion.php");$mensaje="";
if($_SERVER["REQUEST_METHOD"]==="POST"){$b=$_POST["button"]??"";$id=(int)($_POST["id_asistencia"]??0);$p=(int)($_POST["id_integrante"]??0);$e=(int)($_POST["id_ensayo"]??0);$estado=$_POST["estado"]??"Presente";
if($b==="Insertar"){$s=$con->prepare("INSERT INTO asistencia(id_integrante,id_ensayo,estado) VALUES(?,?,?)");$s->bind_param("iis",$p,$e,$estado);$mensaje=$s->execute()?"Asistencia registrada.":"Error: verifica los IDs o si ya existe la asistencia.";}
elseif($b==="Actualizar"){$s=$con->prepare("UPDATE asistencia SET id_integrante=?,id_ensayo=?,estado=? WHERE id_asistencia=?");$s->bind_param("iisi",$p,$e,$estado,$id);$mensaje=$s->execute()?"Asistencia actualizada.":"Error: ".$s->error;}
elseif($b==="Eliminar"){$s=$con->prepare("DELETE FROM asistencia WHERE id_asistencia=?");$s->bind_param("i",$id);$mensaje=$s->execute()?"Asistencia eliminada.":"Error al eliminar.";}}
$personas=$con->query("SELECT id,nombre,ap_pt,ap_mt FROM registro ORDER BY nombre")->fetch_all(MYSQLI_ASSOC);
$ensayos=$con->query("SELECT id_ensayo,fecha,hora FROM ensayos ORDER BY fecha DESC")->fetch_all(MYSQLI_ASSOC);
$datos=$con->query("SELECT a.id_asistencia,r.nombre,r.ap_pt,e.fecha,e.hora,a.estado FROM asistencia a JOIN registro r ON r.id=a.id_integrante JOIN ensayos e ON e.id_ensayo=a.id_ensayo ORDER BY e.fecha DESC")->fetch_all(MYSQLI_ASSOC);
?>
<!doctype html><html lang="es"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Asistencia</title><link rel="stylesheet" href="FormCss/practica2.css"></head><body>
    <div class="contenedor-logo">
    <img src="image/logo.png" alt="Logo Coro Eliud">
</div><div class="filtro"></div><div class="contenido"><div class="formulario">
<h1>Formulario de la tabla Asistencia</h1><form method="post"><label>ID de asistencia (para actualizar/eliminar):</label><br><input type="number" name="id_asistencia"><br><br>
<label>Integrante:</label><br><select name="id_integrante" required><option value="">Selecciona</option><?php foreach($personas as $p): ?><option value="<?=$p["id"]?>"><?=$p["id"]." - ".htmlspecialchars($p["nombre"]." ".$p["ap_pt"]." ".$p["ap_mt"])?></option><?php endforeach; ?></select><br><br>
<label>Ensayo:</label><br><select name="id_ensayo" required><option value="">Selecciona</option><?php foreach($ensayos as $e): ?><option value="<?=$e["id_ensayo"]?>"><?=$e["id_ensayo"]." - ".htmlspecialchars($e["fecha"]." ".$e["hora"])?></option><?php endforeach; ?></select><br><br>
<label>Estado:</label><br><select name="estado"><option>Presente</option><option>Ausente</option><option>Justificado</option></select><br><br>
<input type="submit" name="button" value="Insertar"><input type="submit" name="button" value="Actualizar"><input type="submit" name="button" value="Eliminar"></form><p><?=htmlspecialchars($mensaje)?></p>
<h2>Asistencias registradas</h2><table border="1" cellpadding="6"><tr><th>ID</th><th>Integrante</th><th>Ensayo</th><th>Estado</th></tr><?php foreach($datos as $d): ?><tr><td><?=$d["id_asistencia"]?></td><td><?=htmlspecialchars($d["nombre"]." ".$d["ap_pt"])?></td><td><?=htmlspecialchars($d["fecha"]." ".$d["hora"])?></td><td><?=htmlspecialchars($d["estado"])?></td></tr><?php endforeach; ?></table><p><a href="index(1).html">Inicio</a></p></div></div></body></html>