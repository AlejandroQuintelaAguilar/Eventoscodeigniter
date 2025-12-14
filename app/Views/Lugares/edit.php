<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <link rel="stylesheet" href="<?php echo base_url('bootstrap/css/bootstrap.min.css')?>">
    <title>Actualizar</title>
</form>
</head>
<body>
        <form action="../update/<?php echo $Lugares['id']   ?>" method="post">
  <div class="mb-3">
    <label for="nombre" class="form-label">Nombre</label>
    <input type="text" class="form-control" id="nombre" name="nombre"  value= <?php echo  $Lugares['nombre']?>>
   
  </div>
  <div class="mb-3">
    <label for="direccion" class="form-label">direccion</label>
    <input type="text" class="form-control" id="direccion" name="direccion" value=<?php echo $Lugares['direccion']?>>
  </div>
 
  <button type="submit" class="btn btn-primary" name="botonenviar">Editar</button>
</form>
</body>
</html>