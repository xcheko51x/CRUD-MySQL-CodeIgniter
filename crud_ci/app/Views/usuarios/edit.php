<form method="post" action="/usuarios/update/<?= $usuario['id'] ?>">
    <input type="text" name="nombre" value="<?= $usuario['nombre'] ?>" class="form-control mb-2">
    <input type="email" name="correo" value="<?= $usuario['correo'] ?>" class="form-control mb-2">
    <button class="btn btn-primary">Actualizar</button>
</form>