<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card shadow-sm mt-5">
            <div class="card-header bg-dark text-white text-center">
                <h4 class="mb-0">Registrarse</h4>
            </div>
            <div class="card-body p-4">
                
                <?php if (session()->getFlashdata('error')): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <?= session()->getFlashdata('error') ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <form action="<?= base_url('registro') ?>" method="post">
                    <?= csrf_field() ?> 
                    
                    <div class="mb-3">
                        <label for="nombre_usuario" class="form-label">Nombre de Usuario</label>
                        <input type="text" name="nombre_usuario" id="nombre_usuario" class="form-control" value="<?= old('nombre_usuario') ?>" required>
                    </div>

                    <div class="mb-4">
                        <label for="clave" class="form-label">Contraseña</label>
                        <input type="password" name="clave" id="clave" class="form-control" required minlength="4">
                    </div>
                    
                    <div class="mb-4">
                        <label for="clave_confirmar" class="form-label">Confirmar Contraseña</label>
                        <input type="password" name="clave_confirmar" id="clave_confirmar" class="form-control" required minlength="4">
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-dark">Crear Cuenta</button>
                    </div>
                </form>
                
                <div class="text-center mt-3">
                    <a href="<?= base_url('login') ?>">¿Ya tienes cuenta? Inicia sesión aquí</a>
                </div>
                
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>