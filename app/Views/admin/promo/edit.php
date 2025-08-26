<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<h1 class="h3 mb-4 text-gray-800">Edit Promo</h1>

<form action="<?= base_url('admin/promo/update/'.$promo['id']) ?>" method="post" enctype="multipart/form-data">
    <div class="mb-3">
        <label>Title</label>
        <input type="text" name="title" class="form-control" value="<?= esc($promo['title']) ?>" required>
    </div>
    <div class="mb-3">
        <label>Subtitle</label>
        <input type="text" name="subtitle" class="form-control" value="<?= esc($promo['subtitle']) ?>">
    </div>
    <div class="mb-3">
        <label>Description</label>
        <textarea name="description" class="form-control"><?= esc($promo['description']) ?></textarea>
    </div>
    <div class="mb-3">
        <label>Highlight</label>
        <input type="text" name="highlight" class="form-control" value="<?= esc($promo['highlight']) ?>">
    </div>
    <div class="mb-3">
        <label>Button Text</label>
        <input type="text" name="button_text" class="form-control" value="<?= esc($promo['button_text']) ?>">
    </div>
    <div class="mb-3">
        <label>Button Link</label>
        <input type="text" name="button_link" class="form-control" value="<?= esc($promo['button_link']) ?>">
    </div>
    <div class="mb-3">
        <label>Image</label>
        <?php if($promo['image']): ?>
            <img src="<?= base_url('uploads/'.$promo['image']) ?>" width="120" class="mb-2">
        <?php endif; ?>
        <input type="file" name="image" class="form-control">
    </div>
    <button type="submit" class="btn btn-success">Update</button>
    <a href="<?= base_url('admin/promo') ?>" class="btn btn-secondary">Batal</a>
</form>

<?= $this->endSection() ?>
