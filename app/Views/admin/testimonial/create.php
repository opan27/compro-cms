<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<h1>Tambah Testimonial</h1>

<form action="/admin/testimonial/store" method="post" enctype="multipart/form-data">
    <div class="mb-3">
        <label>Nama</label>
        <input type="text" name="name" class="form-control">
    </div>
    <div class="mb-3">
        <label>Role</label>
        <input type="text" name="role" class="form-control">
    </div>
    <div class="mb-3">
        <label>Pesan</label>
        <textarea name="message" class="form-control"></textarea>
    </div>
    <div class="mb-3">
        <label>Foto</label>
        <input type="file" name="photo" class="form-control">
    </div>
    <button type="submit" class="btn btn-success">Simpan</button>
</form>

<?= $this->endSection() ?>
