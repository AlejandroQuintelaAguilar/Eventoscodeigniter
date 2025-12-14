<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="<?php echo base_url('bootstrap/css/bootstrap.min.css') ?>">
  <title>Actualizar</title>
  </form>
</head>

<body>
  <form action="../update/<?php echo $Eventos['id']   ?>" method="post">
    <div class="mb-3">
      <label for="nombre" class="form-label">Nombre</label>
      <input type="text" class="form-control" id="nombre" name="nombre" value=<?php echo  $Eventos['nombre'] ?>>

    </div>
    <div class="mb-3">
      <label for="fecha" class="form-label">fecha</label>
      <input type="text" class="form-control" id="direccion" name="fecha" value=<?php echo $Eventos['fecha'] ?>>
    </div>

    <div class="mb-3">
      <label for="organizador" class="form-label">Organizador</label>
      <select class="form-select" aria-label="Default select example" name='organizador_id'>
        <option selected>Organizador</option>
        <?php foreach ($RolesOrganizador as $key => $p): ?>

        <option value=<?php echo $p['id'] ?>><?php echo $p['nombre'] ?></option>

          "<?php endforeach ?>"
      </select>
    </div>

    <div class="mb-3">
      <label for="Lugar" class="form-label">Lugar</label>
      <select class="form-select" aria-label="Default select example" name="lugar_id">
        <option selected>Lugar</option>
        <?php foreach ($Lugares as $key => $p): ?>

        <option value=<?php echo $p['id'] ?>><?php echo $p['nombre'] ?></option>

          "<?php endforeach ?>"
      </select>
    </div>

    <button type="submit" class="btn btn-primary" name="botonenviar">Editar</button>
  </form>
</body>

</html>