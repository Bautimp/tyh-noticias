<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row mb-4">
    <div class="col-12">
        <h2 class="border-bottom pb-2">Historial de Estados</h2>
    </div>
</div>

<div class="card shadow-sm border-0 mb-4">
    <div class="card-body bg-light">
        <form action="<?= site_url('admin/noticias/historial') ?>" method="get" class="row g-3 align-items-center">
            <div class="col-auto">
                <label for="id_noticia" class="col-form-label fw-bold">Seleccionar Noticia:</label>
            </div>
            <div class="col-md-6">
                <select name="id_noticia" id="id_noticia" class="form-select" required>
                    <option value="" disabled selected>Elija una noticia...</option>
                    <?php if(!empty($todasLasNoticias)): foreach($todasLasNoticias as $n): ?>
                        <option value="<?= $n['id_noticia'] ?>" <?= (isset($_GET['id_noticia']) && $_GET['id_noticia'] == $n['id_noticia']) ? 'selected' : '' ?>>
                            ID: <?= $n['id_noticia'] ?> - <?= esc($n['titulo']) ?>
                        </option>
                    <?php endforeach; endif; ?>
                </select>
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-primary">Ver Historial</button>
            </div>
        </form>
    </div>
</div>

<?php if(isset($historial)): ?>
    <div class="card shadow-sm border-0">
        <div class="card-header bg-dark text-white">
            <h5 class="mb-0">Línea de tiempo de estados</h5>
        </div>
        <div class="card-body">
            <?php if(!empty($historial)): ?>
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Fecha y Hora</th>
                                <th>Estado Anterior</th>
                                <th>Nuevo Estado</th>
                                <th>Modificado por (Usuario ID)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($historial as $registro): ?>
                                <tr>
                                    <td><?= esc($registro['fecha_cambio']) ?></td>
                                    <td><span class="badge bg-secondary"><?= esc($registro['estado_anterior'] ?? 'N/A') ?></span></td>
                                    <td><span class="badge bg-primary"><?= esc($registro['estado_nuevo']) ?></span></td>
                                    <td><?= esc($registro['id_usuario']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <p class="text-muted mb-0">Esta noticia aún no tiene cambios de estado registrados.</p>
            <?php endif; ?>
        </div>
    </div>
<?php endif; ?>
<?= $this->endSection() ?>