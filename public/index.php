<?php

require_once __DIR__ . '/../sources/funciones.php';
?>

<!doctype html>
<html lang="es">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Registro seguro</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
  <div class="container py-5">
    <h1 class="mb-4">Registro de usuario</h1>

    <form method="post" action="../sources/proces.php" novalidate>
 
      <div class="mb-3">
        <label for="nombre" class="form-label">Nombre *</label>
        <input id="nombre" name="nombre" type="text" class="form-control" maxlength="100" required>
      </div>

      <div class="mb-3">
        <label for="email" class="form-label">Correo electrónico *</label>
        <input id="email" name="email" type="email" class="form-control" maxlength="150" required>
      </div>

      <div class="mb-3">
        <label for="fecha" class="form-label">Fecha de nacimiento *</label>
        <input id="fecha" name="fecha_nacimiento" type="date" class="form-control" required>
      </div>

      <div class="mb-3">
        <label for="telefono" class="form-label">Teléfono </label>
        <input id="telefono" name="telefono" type="number" class="form-control"  maxlength="15">
      </div>

      <div class="mb-3">
        <label for="pass" class="form-label">Contraseña *</label>
        <input id="pass" name="password" type="password" class="form-control" required >
      </div> 

      <button type="submit" class="btn btn-primary">Registrar</button>
    </form>
  </div>

</body>
</html>
