<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<h1 class="h3 mb-4 text-gray-800">Edit Hero</h1>

<form action="<?= base_url('admin/hero/update/'.$hero['id']) ?>" method="post" enctype="multipart/form-data">
    <div class="mb-3">
        <label>Title</label>
        <input type="text" name="title" class="form-control" value="<?= esc($hero['title']) ?>" required>
    </div>
    <div class="mb-3">
        <label>Subtitle</label>
        <textarea name="subtitle" class="form-control"><?= esc($hero['subtitle']) ?></textarea>
    </div>
    <div class="mb-3">
        <label>Button Text</label>
        <input type="text" name="button_text" class="form-control" value="<?= esc($hero['button_text']) ?>">
    </div>
    <div class="mb-3">
        <label>Button Link</label>
        <input type="text" name="button_link" class="form-control" value="<?= esc($hero['button_link']) ?>">
    </div>
    <div class="mb-3">
        <label>Image</label>
        <?php if($hero['image']): ?>
            <img src="<?= base_url('uploads/'.$hero['image']) ?>" width="120" class="mb-2">
        <?php endif; ?>
        <input type="file" name="image" class="form-control">
    </div>
    <button type="submit" class="btn btn-success">Update</button>
    <a href="<?= base_url('admin/hero') ?>" class="btn btn-secondary">Batal</a>
</form>

<?= $this->endSection() ?>
