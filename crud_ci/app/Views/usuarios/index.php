<!DOCTYPE html>
<html>
<head>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

<h2>Usuarios</h2>

<a href="/usuarios/create" class="btn btn-primary">Nuevo</a>

<table class="table mt-3">
    <tr>
        <th>ID</th>
        <th>Nombre</th>
        <th>Correo</th>
        <th>Acciones</th>
    </tr>

    <?php foreach($usuarios as $u): ?>
    <tr>
        <td><?= $u['id'] ?></td>
        <td><?= $u['nombre'] ?></td>
        <td><?= $u['correo'] ?></td>
        <td>
            <a href="/usuarios/edit/<?= $u['id'] ?>" class="btn btn-warning">Editar</a>
            <a href="/usuarios/delete/<?= $u['id'] ?>" class="btn btn-danger">Eliminar</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>

</body>
</html>