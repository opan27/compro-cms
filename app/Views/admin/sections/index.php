<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<div class="container mt-4">
    <h2>Manage Section Headers</h2>
    <a href="<?= base_url('admin/sections/create') ?>" class="btn btn-primary mb-3">+ Tambah Section</a>

    <table class="table table-bordered table-striped mt-3">
        <thead>
            <tr>
                <th width="50">No</th>
                <th>Section</th>
                <th>Title</th>
                <th>Description</th>
                <th width="160">Action</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($sections)): ?>
                <?php $no = 1; foreach ($sections as $row): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= ucfirst($row['section']) ?></td>
                        <td><?= esc($row['title']) ?></td>
                        <td><?= esc($row['description']) ?></td>
                        <td>
                            <a href="<?= base_url('admin/sections/edit/'.$row['id']) ?>" 
                               class="btn btn-sm btn-warning">Edit</a>
                            <form action="<?= base_url('admin/sections/delete/'.$row['id']) ?>" 
                                  method="post" 
                                  style="display:inline;" 
                                  onsubmit="return confirm('Yakin mau hapus?');">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach ?>
            <?php else: ?>
                <tr>
                    <td colspan="5" class="text-center">Belum ada data</td>
                </tr>
            <?php endif ?>
        </tbody>
    </table>
</div>

<?= $this->endSection() ?>
