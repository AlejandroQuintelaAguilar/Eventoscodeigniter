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
        <form action="../update/<?php echo $Asistentes['id']?>" method="post">
    <div class="mb-3">
      <label for="nombre" class="form-label">Nombre</label>
      <input type="text" class="form-control" id="nombre" name="nombre" value=<?php echo $Asistentes['nombre']?>>
      <div id="nombrehelp" class="form-text">Ingrese el nombre.</div>
    </div>
    <div class="mb-3">
      <label for="contacto" class="form-label">contacto</label>
      <input type="text" class="form-control" id="fecha" name="contacto" value=<?php echo $Asistentes['contacto']?>
    </div>
    <div class="mb-3">
      <label for="Evento" class="form-label">Evento</label>
      <select class="form-select" aria-label="Default select example" name='evento_id'>
        <option selected>Evento</option>
        <?php foreach ($Eventos as $key => $p): ?>

          <option value=<?php echo $p['id'] ?>><?php echo $p['nombre'] ?></option>

          "<?php endforeach ?>"
      </select>
    </div>


    <button type="submit" class="btn btn-primary" name="botonenviar">Crear</button>
</body>
</html>