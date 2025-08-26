<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<div class="container">
    <h1 class="mb-4">Edit Section Header</h1>

    <form action="<?= base_url('admin/sections/update/'.$section['id']) ?>" method="post">
        <div class="form-group mb-3">
            <label for="section">Section Name</label>
            <input type="text" name="section" id="section" class="form-control" value="<?= esc($section['section']) ?>" required>
        </div>

        <div class="form-group mb-3">
            <label for="title">Title</label>
            <input type="text" name="title" id="title" class="form-control" value="<?= esc($section['title']) ?>" required>
        </div>

        <div class="form-group mb-3">
            <label for="description">Description</label>
            <textarea name="description" id="description" class="form-control" rows="3" required><?= esc($section['description']) ?></textarea>
        </div>

        <button type="submit" class="btn btn-success">Update</button>
        <a href="<?= base_url('admin/sections') ?>" class="btn btn-secondary">Kembali</a>
    </form>
</div>

<?= $this->endSection() ?>
