<?php
include("conexion.php");$mensaje="";
if($_SERVER["REQUEST_METHOD"]==="POST"){$b=$_POST["button"]??"";$id=(int)($_POST["id_relacion"]??0);$p=(int)($_POST["id_integrante"]??0);$i=(int)($_POST["id_instrumento"]??0);
if($b==="Insertar"){$s=$con->prepare("INSERT INTO integrante_instrumento(id_integrante,id_instrumento) VALUES(?,?)");$s->bind_param("ii",$p,$i);$mensaje=$s->execute()?"Instrumento asignado.":"Error: verifica los IDs o si ya existe esa asignación.";}
elseif($b==="Actualizar"){$s=$con->prepare("UPDATE integrante_instrumento SET id_integrante=?,id_instrumento=? WHERE id_relacion=?");$s->bind_param("iii",$p,$i,$id);$mensaje=$s->execute()?"Asignación actualizada.":"Error: ".$s->error;}
elseif($b==="Eliminar"){$s=$con->prepare("DELETE FROM integrante_instrumento WHERE id_relacion=?");$s->bind_param("i",$id);$mensaje=$s->execute()?"Asignación eliminada.":"Error al eliminar.";}}
$personas=$con->query("SELECT id,nombre,ap_pt,ap_mt FROM registro ORDER BY nombre")->fetch_all(MYSQLI_ASSOC);
$instrumentos=$con->query("SELECT id_instrumento,nombre_instrumento FROM instrumentos ORDER BY nombre_instrumento")->fetch_all(MYSQLI_ASSOC);
$datos=$con->query("SELECT x.id_relacion,r.nombre,r.ap_pt,i.nombre_instrumento FROM integrante_instrumento x JOIN registro r ON r.id=x.id_integrante JOIN instrumentos i ON i.id_instrumento=x.id_instrumento ORDER BY x.id_relacion")->fetch_all(MYSQLI_ASSOC);
?>
<!doctype html><html lang="es"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Asignar instrumentos</title><link rel="stylesheet" href="FormCss/practica2.css"></head><body>
    <div class="contenedor-logo">
    <img src="image/logo.png" alt="Logo Coro Eliud">
</div><div class="filtro"></div><div class="contenido"><div class="formulario">
<h1>Formulario integrante_instrumento</h1><form method="post"><label>ID de relación (para actualizar/eliminar):</label><br><input type="number" name="id_relacion"><br><br>
<label>Integrante:</label><br><select name="id_integrante" required><option value="">Selecciona</option><?php foreach($personas as $p): ?><option value="<?=$p["id"]?>"><?=$p["id"]." - ".htmlspecialchars($p["nombre"]." ".$p["ap_pt"]." ".$p["ap_mt"])?></option><?php endforeach; ?></select><br><br>
<label>Instrumento:</label><br><select name="id_instrumento" required><option value="">Selecciona</option><?php foreach($instrumentos as $i): ?><option value="<?=$i["id_instrumento"]?>"><?=$i["id_instrumento"]." - ".htmlspecialchars($i["nombre_instrumento"])?></option><?php endforeach; ?></select><br><br>
<input type="submit" name="button" value="Insertar"><input type="submit" name="button" value="Actualizar"><input type="submit" name="button" value="Eliminar"></form><p><?=htmlspecialchars($mensaje)?></p>
<h2>Instrumentos asignados</h2><table border="1" cellpadding="6"><tr><th>ID relación</th><th>Integrante</th><th>Instrumento</th></tr><?php foreach($datos as $d): ?><tr><td><?=$d["id_relacion"]?></td><td><?=htmlspecialchars($d["nombre"]." ".$d["ap_pt"])?></td><td><?=htmlspecialchars($d["nombre_instrumento"])?></td></tr><?php endforeach; ?></table><p><a href="index(1).html">Inicio</a></p></div></div></body></html>