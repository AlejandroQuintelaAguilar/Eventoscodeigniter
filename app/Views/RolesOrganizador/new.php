<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nuevo lugar</title>
  <link rel="stylesheet" href="<?php echo base_url('bootstrap/css/bootstrap.min.css')?>">
</head>
<body>
        <form action="create" method="post">
  <div class="mb-3">
    <label for="nombre" class="form-label">Nombre</label>
    <input type="text" class="form-control" id="nombre" name="nombre" >
    <div id="nombrehelp" class="form-text">Ingrese el nombre.</div>
  </div>
 
 
  <button type="submit" class="btn btn-primary" name="botonenviar">Crear</button>
</form>
</body>
</html>