<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<h1 class="h3 mb-4 text-gray-800">Tambah Hero</h1>

<form action="<?= base_url('admin/hero/store') ?>" method="post" enctype="multipart/form-data">
    <div class="mb-3">
        <label>Title</label>
        <input type="text" name="title" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Subtitle</label>
        <textarea name="subtitle" class="form-control"></textarea>
    </div>
    <div class="mb-3">
        <label>Button Text</label>
        <input type="text" name="button_text" class="form-control">
    </div>
    <div class="mb-3">
        <label>Button Link</label>
        <input type="text" name="button_link" class="form-control">
    </div>
    <div class="mb-3">
        <label>Image</label>
        <input type="file" name="image" class="form-control">
    </div>
    <button type="submit" class="btn btn-success">Simpan</button>
    <a href="<?= base_url('admin/hero') ?>" class="btn btn-secondary">Batal</a>
</form>

<?= $this->endSection() ?>
