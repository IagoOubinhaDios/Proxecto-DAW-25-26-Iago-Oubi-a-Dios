<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de usuarios</title>
    <link rel="stylesheet" href="view/css/layout.css?v="<?= time() ?>>
</head>

<body>
    <?php include "view/componentes/header.php"; ?>

    <h1>Listado de usuarios</h1>

    <form method="GET">
        <input type="hidden" name="controller" value="UsuarioController">
        <input type="hidden" name="action" value="index">
        <input type="text" name="nombre" placeholder="Nombre">
        <input type="text" name="apellidos" placeholder="Apellidos">
        <input type="text" name="email" placeholder="Email">
        <input type="text" name="telefono" placeholder="Teléfono">
        <input type="text" name="localizacion" placeholder="Localización">

        <select name="tipo_usuario">
            <option value="">Todos los tipos</option>
            <option value="usuario">Usuario</option>
            <option value="admin">Administrador</option>
            <option value="refugio">Refugio</option>
        </select>

        <select name="estado">
            <option value="">Todos los estados</option>
            <option value="activo">Activo</option>
            <option value="inactivo">Inactivo</option>
            <option value="bloqueado">Bloqueado</option>
        </select>

        <button type="submit">Filtrar</button>
    </form>

    <br>

    <table border="1">

        <tr>
            <th>Nombre</th>
            <th>Apellidos</th>
            <th>Email</th>
            <th>Teléfono</th>
            <th>Localización</th>
            <th>Tipo usuario</th>
            <th>Estado</th>
            <th>Fecha registro</th>
        </tr>

        <?php if (empty($data)): ?>

            <tr>

                <td colspan="9" style="text-align:center;">

                    No hay usuarios con esos filtros

                </td>

            </tr>

        <?php else: ?>

            <?php foreach ($data as $row): ?>

                <tr>

                    <td><?= $row->getNombre() ?></td>

                    <td><?= $row->getApellidos() ?></td>

                    <td><?= $row->getEmail() ?></td>

                    <td><?= $row->getTelefono() ?></td>

                    <td><?= $row->getLocalizacion() ?></td>

                    <td><?= $row->getTipoUsuario() ?></td>

                    <td><?= $row->getEstado() ?></td>

                    <td><?= $row->getFechaRegistro() ?></td>

                </tr>

            <?php endforeach; ?>

        <?php endif; ?>

    </table>
    <a href="javascript:history.back()">Volver</a>
    <?php include "view/componentes/footer.php"; ?>
</body>

</html>