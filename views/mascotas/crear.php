<?php
require_once __DIR__ . "/../header.php";
?>

<div class="row justify-content-center">
    <div class="col-md-7 col-lg-6">
        <div class="card shadow-sm">
            <div class="card-header bg-success text-white">
                Crear mascota
            </div>

            <div class="card-body">
                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger">
                        <?php echo htmlspecialchars($error); ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="index.php?action=crear">
                    <div class="mb-3">
                        <label for="nombre" class="form-label">Nombre</label>
                        <input type="text" class="form-control" id="nombre" name="nombre" maxlength="50" required
                            value="<?php echo htmlspecialchars($_POST['nombre'] ?? ''); ?>">
                    </div>
                    <div class="mb-3">
                        <label for="edad" class="form-label">edad</label>
                        <input type="number" class="form-control" id="edad" name="edad" maxlength="120" required
                            value="<?php echo htmlspecialchars($_POST['edad'] ?? ''); ?>">
                    </div>
                    <div class="mb-3">
                        <label for="raza" class="form-label">raza</label>
                        <input type="text" class="form-control" id="raza" name="raza" maxlength="50" required
                            value="<?php echo htmlspecialchars($_POST['raza'] ?? ''); ?>">
                    </div>
                    <div class="mb-3">
                        <label for="id_tipo" class="form-label">tipo mascota</label>
                        <input type="text" class="form-control" id="id_tipo" name="id_tipo" maxlength="50" required
                            value="<?php echo htmlspecialchars($_POST['id_tipo'] ?? ''); ?>">
                    </div>
                    <button type="submit" class="btn btn-success">Guardar</button>
                    <a href="index.php" class="btn btn-secondary">Cancelar</a>
                </form>
            </div>
        </div>
    </div>
</div>