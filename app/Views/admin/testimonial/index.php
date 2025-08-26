<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<h1 class="mb-3">Testimonials</h1>
<a href="/admin/testimonial/create" class="btn btn-primary mb-3">+ Tambah Testimonial</a>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>Foto</th>
            <th>Nama</th>
            <th>Role</th>
            <th>Pesan</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($testimonials as $t): ?>
        <tr>
            <td><img src="/uploads/testimonials/<?= $t['photo'] ?>" width="70"></td>
            <td><?= $t['name'] ?></td>
            <td><?= $t['role'] ?></td>
            <td><?= $t['message'] ?></td>
            <td>
                <a href="/admin/testimonial/edit/<?= $t['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                <a href="/admin/testimonial/delete/<?= $t['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus testimonial?')">Hapus</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?= $this->endSection() ?>
