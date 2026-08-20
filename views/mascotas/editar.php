<?php

require_once __DIR__ . '/../header.php';


if (
    !isset($mascota) || !is_array($mascota)
    || !isset($mascota['id_mascota']) || $mascota['id_mascota'] === ''
) {
    $volver = function_exists('url') ? urldecode('mascota') : 'index.php';

    echo '<div class="alert-danger">';
    echo 'no se encontro la mascota que desea editar';
    echo '</div>';

    echo '<a href="' . htmlspecialchars($volver) . '" class="btn btn-secondary">';
    echo 'volver al listado';
    echo '</a>';


    return;
}

$id_mascota = (string) $mascota['id_mascota'];

$nombre = $_POST['nombre'] ?? $mascota['nombre'] ?? '';
$edad = $_POST['edad'] ?? $mascota['edad'] ?? '';
$raza = $_POST['raza'] ?? $mascota['raza'] ?? '';
$tipo_mascota = $_POST['tipo_mascota'] ?? $mascota['tipo_mascota'] ?? '';

$formAction = function_exists('url')
    ? url('mascotas/editar/' . urldecode($id_mascota))
    : 'index.php?action=editar&id_mascota=' . urlencode($id_mascota);

$cancelAction = function_exists('url')
    ? url('mascotas')
    : 'index.php';

?>

<div class="row justify-content-center">
    <div class="col-md-7 col-lg-6">

        <!-- Encabezado de la tarjeta -->
        <div class="card-header bg-primary text-white">
            editar mascota 
        </div>

        <!-- Cuerpo de la tarjeta con el formulario -->
        <div class="card-body">

            <?php if (!empty($error)): ?>
                <div class="alert alert-danger">
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <form method="POST"
                action="index.php?action=mascota$editar&id=<?php echo htmlspecialchars($mascota['id']); ?>">

                <input type="hidden"
                    name="id"
                    value="<?php echo htmlspecialchars($mascota['id_mascota']); ?>">

                <div class="mb-3">
                    <label class="form-label">id</label>
                    <input type="number"
                        class="form-control"
                        value="<?php echo htmlspecialchars($mascota['id_mascota']); ?>"
                        readonly>

                    <div class="form-text">
                        el id no se puede modificar
                    </div>
                </div>

                <!-- Campo para editar el Nombre -->
                <div class="mb-3">
                    <label for="nombre" class="form-label">nombre</label>
                    <input type="text"
                        class="form-control"
                        id="nombre"
                        name="nombre"
                        maxlength="50"
                        required
                        value="<?php echo htmlspecialchars($_POST['nombre'] ?? $mascota['nombre']); ?>">
                </div>

                <!-- Campo para editar la edad -->
                <div class="mb-3">
                    <label for="edad" class="form-label">edad</label>
                    <input type="number"
                        class="form-control"
                        id="edad"
                        name="edad"
                        maxlength="120"
                        required
                        value="<?php echo htmlspecialchars($_POST['edad'] ?? $mascota['edad']); ?>">
                </div>

                <!-- Campo para editar el raza -->
                <div class="mb-3">
                    <label for="raza" class="form-label">raza</label>
                    <input type="text"
                        class="form-control"
                        id="raza"
                        name="raza"
                        maxlength="50"
                        required
                        value="<?php echo htmlspecialchars($_POST['raza'] ?? $mascota['raza']); ?>">
                </div>

                <!-- Campo para editar el tipo_mascota -->
                <div class="mb-3">
                    <label for="tipo_mascota" class="form-label">tipo_mascota</label>
                    <input type="text"
                        class="form-control"
                        id="tipo_mascota"
                        name="tipo_mascota"
                        maxlength="50"
                        required
                        value="<?php echo htmlspecialchars($_POST['tipo_mascota'] ?? $mascota['tipo_mascota']); ?>">
                </div>

                <!-- Botones de acción del formulario -->
                <button type="submit" class="btn btn-primary">actualizar</button>
                <a href="index.php" class="btn btn-secondary">cancelar</a>

            </form>
        </div>
    </div>
</div>

