<?php

require_once __DIR__ . '/../header.php';

?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Listado de mascotas</h1>
    <a href="index.php?action=crear" class="btn btn-success">Nueva mascota</a>
</div>
<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle mb-0">
            <thead class="table-dark">
                <tr>
                    <th>id_mascota</th>
                    <th>Nombre</th>
                    <th>edad</th>
                    <th>raza</th>
                    <th>tipo mascota</th>
                    <th class="text-center">Acciones</th>

                </tr>
            </thead>
            <tbody>
                <?php if (empty($mascotas)): ?>
                    <tr>
                        <td colspan="5" class="text-center py-4">
                            No hay mascotas registrados.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($mascotas as $mascota): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($mascota['id_mascota']); ?></td>

                            <td><?php echo htmlspecialchars($mascota['nombre']); ?></td>
                            <td><?php echo htmlspecialchars($mascota['edad']); ?></td>
                            <td><?php echo htmlspecialchars($mascota['raza']); ?></td>
                            <td><?php echo htmlspecialchars($mascota['id_tipo']); ?></td>

                            <td class="text-center">
                                <!-- boton editar -->
                                <a class="btn btn-sm btn-warning"
                                    href="index.php?action=editar&id=<?php echo urlencode($mascota['id_mascota']); ?>"> Editar
                                </a>

                                <!-- formulario eliminar -->
                                <form method="POST"
                                    action="index.php?action=mascotaes_eliminar"
                                    class="d-inline"
                                    onsubmit="return confirm('¿seguro desea eliminar este mascota?');">

                                    <input type="hidden"
                                        name="id"
                                        value="<?php echo htmlspecialchars($mascota['id_mascota']); ?>">

                                    <button type="submit" class="btn btn-sm btn-danger">
                                        Eliminar
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
</div>