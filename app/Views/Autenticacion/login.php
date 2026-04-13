<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card shadow-sm mt-5">
            <div class="card-header bg-dark text-white text-center">
                <h4 class="mb-0">Iniciar Sesión</h4>
            </div>
            <div class="card-body p-4">
                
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

                <form action="<?= base_url('login') ?>" method="post">
                    <?= csrf_field() ?> 
                    <div class="mb-3">
                        <label for="nombre_usuario" class="form-label">Usuario</label>
                        <input type="text" name="nombre_usuario" id="nombre_usuario" class="form-control" value="<?= old('nombre_usuario') ?>" required>
                    </div>

                    <div class="mb-4">
                        <label for="clave" class="form-label">Contraseña</label>
                        <input type="password" name="clave" id="clave" class="form-control" required>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-dark">Ingresar</button>
                    </div>
                </form> <div class="text-center mt-3 mb-3">
                    <a href="<?= base_url('registro') ?>" class="text-decoration-none">¿No tienes cuenta? Regístrate aquí</a>
                </div>

                <hr>
                <div class="d-grid gap-2">
                    <a href="<?= base_url('login/invitado') ?>" class="btn btn-outline-secondary">
                        <i class="fas fa-user-secret"></i> Ingresar como Invitado
                    </a>
                </div>
                
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>