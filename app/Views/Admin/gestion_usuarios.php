<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row mb-4">
    <div class="col-12">
        <h2 class="border-bottom pb-2">Gestión de Usuarios</h2>
    </div>
</div>

                <?php if (session()->getFlashdata('msg')): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <?= session()->getFlashdata('msg') ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <?php if (session()->getFlashdata('error')): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <?= session()->getFlashdata('error') ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

<div class="card shadow-sm border-0">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>Nombre de Usuario</th>
                        <th>Roles Actuales</th>
                        <th>Asignar Nuevo Rol</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(!empty($usuarios)): ?>
                        <?php foreach($usuarios as $usuario): ?>
                        <tr>
                            <td class="fw-bold"><?= esc($usuario['nombre_usuario']) ?></td>
                            <td>
                                <?php if(!empty($usuario['roles'])): ?>
                                    <?php foreach($usuario['roles'] as $rol): ?>
                                        <span class="badge bg-secondary"><?= esc($rol) ?></span>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <span class="text-muted">Sin rol</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <form action="<?= site_url('admin/usuarios/asignar-rol') ?>" method="post" class="d-flex">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="id_usuario" value="<?= $usuario['id_usuario'] ?>">
                                    <select name="nombre_rol" class="form-select form-select-sm me-2" required>
                                        <option value="" disabled selected>Seleccione...</option>
                                        <?php foreach($rolesDisponibles as $rolDisp): ?>
                                            <option value="<?= $rolDisp?>"><?= esc($rolDisp) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                    <button type="submit" class="btn btn-primary btn-sm">Asignar</button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="4" class="text-center">No hay usuarios registrados.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>