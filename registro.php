<?php
require_once __DIR__ . "/conexion.php";
include("conexion.php"); $mensaje="";
if($_SERVER["REQUEST_METHOD"]==="POST"){
$b=$_POST["button"]??""; $id=(int)($_POST["id"]??0);
$n=trim($_POST["nombre"]??""); $ap=trim($_POST["ap_pt"]??""); $am=trim($_POST["ap_mt"]??"");
$c=trim($_POST["correo"]??""); $t=trim($_POST["num_tel"]??"");
if($b==="Insertar"){
$s=$con->prepare("INSERT INTO registro(nombre,ap_pt,ap_mt,correo,num_tel) VALUES(?,?,?,?,?)"); $s->bind_param("sssss",$n,$ap,$am,$c,$t);
$mensaje=$s->execute()?"Integrante insertado.":"Error: ".$s->error;
}elseif($b==="Actualizar"){
$s=$con->prepare("UPDATE registro SET nombre=?,ap_pt=?,ap_mt=?,correo=?,num_tel=? WHERE id=?"); $s->bind_param("sssssi",$n,$ap,$am,$c,$t,$id);
$mensaje=$s->execute()?"Integrante actualizado.":"Error: ".$s->error;
}elseif($b==="Eliminar"){
$s=$con->prepare("DELETE FROM registro WHERE id=?"); $s->bind_param("i",$id);
$mensaje=$s->execute()?"Integrante eliminado.":"No se puede eliminar: tiene instrumentos o asistencias relacionados.";
}}
$datos=$con->query("SELECT * FROM registro ORDER BY id")->fetch_all(MYSQLI_ASSOC);
?>
<!doctype html><html lang="es"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Registro</title><link rel="stylesheet" href="FormCss/practica2.css"></head><body>
    <div class="contenedor-logo">
    <img src="image/logo.png" alt="Logo Coro Eliud">
</div><div class="filtro"></div><div class="contenido"><div class="formulario">
<h1>Formulario de la tabla Registro</h1><form method="post">
<label>ID (para actualizar/eliminar):</label><br><input type="number" name="id"><br><br>
<label>Nombre:</label><br><input name="nombre" maxlength="25" required><br><br>
<label>Apellido paterno:</label><br><input name="ap_pt" maxlength="25"><br><br>
<label>Apellido materno:</label><br><input name="ap_mt" maxlength="25"><br><br>
<label>Correo:</label><br><input type="email" name="correo" maxlength="50"><br><br>
<label>Teléfono:</label><br><input name="num_tel" maxlength="25"><br><br>
<input type="submit" name="button" value="Insertar"><input type="submit" name="button" value="Actualizar"><input type="submit" name="button" value="Eliminar"></form>
<p><?=htmlspecialchars($mensaje)?></p><h2>Integrantes registrados</h2><table border="1" cellpadding="6"><tr><th>ID</th><th>Nombre</th><th>Apellidos</th><th>Correo</th><th>Teléfono</th></tr>
<?php foreach($datos as $d): ?><tr><td><?=$d["id"]?></td><td><?=htmlspecialchars($d["nombre"])?></td><td><?=htmlspecialchars($d["ap_pt"]." ".$d["ap_mt"])?></td><td><?=htmlspecialchars($d["correo"])?></td><td><?=htmlspecialchars($d["num_tel"])?></td></tr><?php endforeach; ?></table><p><a href="index(1).html">Inicio</a></p></div></div></body></html>