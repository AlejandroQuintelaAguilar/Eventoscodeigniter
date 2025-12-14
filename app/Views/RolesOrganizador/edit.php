<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Actualizar</title>
    <link rel="stylesheet" href="<?php echo base_url('bootstrap/css/bootstrap.min.css')?>">
</form>
</head>
<body>
       <form action="../update/<?php echo $RolesOrganizador['id']   ?>" method="post">
  <div class="mb-3">
    <label for="nombre" class="form-label">Nombre</label>
    <input type="text" class="form-control" id="nombre" name="nombre"  value= <?php echo  $RolesOrganizador['nombre']?>>
   
  </div>
 
  <button type="submit" class="btn btn-primary" name="botonenviar">Editar</button>
</body>
</html>