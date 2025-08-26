<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<h1>Edit Testimonial</h1>

<form action="/admin/testimonial/update/<?= $testimonial['id'] ?>" method="post" enctype="multipart/form-data">
    <div class="mb-3">
        <label>Nama</label>
        <input type="text" name="name" class="form-control" value="<?= $testimonial['name'] ?>">
    </div>
    <div class="mb-3">
        <label>Role</label>
        <input type="text" name="role" class="form-control" value="<?= $testimonial['role'] ?>">
    </div>
    <div class="mb-3">
        <label>Pesan</label>
        <textarea name="message" class="form-control"><?= $testimonial['message'] ?></textarea>
    </div>
    <div class="mb-3">
        <label>Foto</label><br>
        <img src="/uploads/testimonials/<?= $testimonial['photo'] ?>" width="100" class="mb-2"><br>
        <input type="file" name="photo" class="form-control">
    </div>
    <button type="submit" class="btn btn-primary">Update</button>
</form>

<?= $this->endSection() ?>
