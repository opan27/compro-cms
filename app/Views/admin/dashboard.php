<?= $this->extend('layouts/admin'); ?>
<?= $this->section('content'); ?>

<h1 class="h3 mb-4 text-gray-800">Dashboard Admin</h1>

<div class="row">
    <!-- Username Card -->
    <div class="col-xl-4 col-md-6 mb-4">
        <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                            Username
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            <?= session('username'); ?>
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-user fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Role Card -->
    <div class="col-xl-4 col-md-6 mb-4">
        <div class="card border-left-success shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                            Role
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            <?= session('role'); ?>
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-user-shield fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Logout Button -->
<a href="<?= base_url('logout'); ?>" class="btn btn-danger btn-icon-split mt-3">
    <span class="icon text-white-50"><i class="fas fa-sign-out-alt"></i></span>
    <span class="text">Logout</span>
</a>

<?= $this->endSection(); ?>
