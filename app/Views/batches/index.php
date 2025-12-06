<?= $this->include('templates/header') ?>
<?= $this->include('templates/navbar') ?>
<?= $this->include('templates/sidebar') ?>

<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1><?= $title ?></h1>
                </div>
                <div class="col-sm-6">
                    <a href="<?= base_url('batches/create') ?>" class="btn btn-primary float-right">
                        <i class="fas fa-plus"></i> Tambah Batch
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Daftar Batches</h3>
                    <div class="card-tools">
                        <form action="<?= base_url('batches') ?>" method="get">
                            <div class="input-group input-group-sm" style="width: 200px;">
                                <input type="text" name="search" class="form-control" placeholder="Search..." value="<?= $search ?>">
                                <div class="input-group-append">
                                    <button type="submit" class="btn btn-default">
                                        <i class="fas fa-search"></i>
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="card-body">
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>Kode Batch</th>
                                <th>Nama Produk</th>
                                <th>Lokasi</th>
                                <th>Target Produksi</th>
                                <th>Tanggal Mulai</th>
                                <th>Tanggal Selesai</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($batches as $batch): ?>
                            <tr>
                                <td><?= $batch['kode_batch'] ?></td>
                                <td><?= $batch['nama_produk'] ?></td>
                                <td><?= $batch['all_mesin_lokasi'] ?? '-' ?></td>
                                <td><?= number_format($batch['target_produksi']) ?></td>
                                <td><?= $batch['tanggal_mulai'] ?></td>
                                <td><?= $batch['tanggal_selesai'] ?></td>
                                <td>
                                    <span class="badge badge-<?= 
                                        $batch['status'] == 'running' ? 'success' : 
                                        ($batch['status'] == 'planning' ? 'info' : 
                                        ($batch['status'] == 'completed' ? 'primary' : 'danger')) 
                                    ?>">
                                        <?= ucfirst($batch['status']) ?>
                                    </span>
                                </td>
                                <td>
                                    <a href="<?= base_url('batches/edit/' . $batch['id']) ?>" class="btn btn-sm btn-warning">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="<?= base_url('batches/delete/' . $batch['id']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin menghapus batch?')">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <div class="card-footer">
                    <?= $pager->links() ?>
                </div>
            </div>
        </div>
    </section>
</div>

<?= $this->include('templates/footer') ?>