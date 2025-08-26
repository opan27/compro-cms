<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<div class="container">
    <h1 class="mb-4">Add New Section Header</h1>

    <form action="<?= base_url('admin/sections/store') ?>" method="post">
        <div class="form-group mb-3">
            <label for="section">Section Name</label>
            <input type="text" name="section" id="section" class="form-control" placeholder="misal: products, testimonials, teams" required>
        </div>

        <div class="form-group mb-3">
            <label for="title">Title</label>
            <input type="text" name="title" id="title" class="form-control" required>
        </div>

        <div class="form-group mb-3">
            <label for="description">Description</label>
            <textarea name="description" id="description" class="form-control" rows="3" required></textarea>
        </div>

        <button type="submit" class="btn btn-primary">Simpan</button>
    </form>
</div>

<?= $this->endSection() ?>
