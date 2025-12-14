<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="<?php echo base_url('bootstrap/css/bootstrap.min.css')?>">
    <title>Lugares</title>
</head>
<body>
  <nav class="navbar navbar-expand-lg bg-body-tertiary">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">Gestion de Eventos Codeigniter</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarText" aria-controls="navbarText" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarText">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link " aria-current="page" href="Lugares">Lugares</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="Eventos">Eventos</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="RolesOrganizador">Roles</a>
        </li>
          <li class="nav-item">
          <a class="nav-link active" href="Asistentes">Asistentes</a>
        </li>
      </ul>
      <span class="navbar-text">
        Navbar text with an inline element
      </span>
    </div>
  </div>
</nav>


  <div class="CRUD">
   <a class="btn btn-primary tabla__boton" role="button" href="Asistentes/new ">Crear</a>
  
    <table class="table Tabla table-dark table-striped-columns">
  <thead>
    <tr>
      <th scope="col">#</th>
      <th scope="col">Nombre</th>
      <th scope="col">contacto</th>
      <th scope="col">Evento</th>
     <th scope="col"></th>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($Asistentes as $key => $p) :?>
        <tr>
          <td><?php echo $p['id'] ?></td>
        <td><?php echo $p['nombre'] ?></td>
       <td><?php echo $p['contacto'] ?></td>
        <td><?php echo $p['Evento_nombre'] ?></td>
       
       <td class="botones"> <a class="btn btn-success"  role="button" href="Asistentes/edit/ <?php echo $p['id'] ?> ">Editar</a>
        <form action="Asistentes/delete/<?php  echo $p['id'] ?>" method="post">
       <button type="submit" class="btn btn-danger">Eliminar</button>

        </form>
    
    
    
    
    </td>
      </tr>
    <?php endforeach ?> 
  </tbody>
</table>

</div>







<style>
.botones{
display:flex;
gap:1rem
}
.Tabla{
width:60% ;
height:100%;

}
.CRUD{
  display:flex;
  flex-direction:column;
  margin-left:30rem;
  row-gap:1rem;
  margin-top:5rem;
}
.tabla__boton{
width:5rem ;

}
</style>
</body>
</html>