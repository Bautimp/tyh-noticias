<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<?php
// Mapeo de estilos para los estados (Atributo de Calidad: Mantenibilidad)
$estilosEstados = [
    'Borrador'               => 'bg-secondary',
    'Lista para Validacion'  => 'bg-info text-dark',
    'Para Correccion'        => 'bg-warning text-dark',
    'Publicada'              => 'bg-success',
    'Expirada'               => 'bg-dark',
    'Anulada'                => 'bg-danger',
    'N/A'                    => 'bg-light text-dark border'
];
?>

<div class="row mb-4">
    <div class="col-12">
        <h2 class="border-bottom pb-2">Historial de Estados</h2>
    </div>
</div>

<!-- Filtro de Selección -->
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

<!-- Tabla de Historial -->
<?php if(isset($historial)): ?>
    <div class="card shadow-sm border-0">
        <div class="card-header bg-dark text-white">
            <h5 class="mb-0">Línea de tiempo de estados</h5>
        </div>
        <div class="card-body">
            <?php if(!empty($historial)): ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Fecha y Hora</th>
                                <th>Estado Anterior</th>
                                <th>Nuevo Estado</th>
                                <th>Modificado por</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($historial as $registro): ?>
                                <?php 
                                    // Procesamos las clases de los badges antes de renderizar
                                    $ant = $registro['estado_anterior'] ?? 'N/A';
                                    $nuevo = $registro['estado_nuevo'];
                                    $claseAnt = $estilosEstados[$ant] ?? 'bg-secondary';
                                    $claseNuevo = $estilosEstados[$nuevo] ?? 'bg-secondary';
                                ?>
                                <tr>
                                    <td class="text-nowrap"><?= esc($registro['fecha']) ?></td>
                                    
                                    <!-- Celda Estado Anterior -->
                                    <td>
                                        <span class="badge <?= $claseAnt ?>"><?= esc($ant) ?></span>
                                    </td>
                                    
                                    <!-- Celda Estado Nuevo -->
                                    <td>
                                        <span class="badge <?= $claseNuevo ?>"><?= esc($nuevo) ?></span>
                                    </td>
                                    
                                    <td>
                                        <span class="text-muted small">ID Usuario:</span> 
                                        <strong><?= esc($registro['id_usuario']) ?></strong>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="alert alert-light mb-0">
                    <i class="bi bi-info-circle me-2"></i> Esta noticia aún no tiene cambios de estado registrados.
                </div>
            <?php endif; ?>
        </div>
    </div>
<?php endif; ?>

<?= $this->endSection() ?>