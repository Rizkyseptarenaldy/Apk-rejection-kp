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
                    <a href="<?= base_url('mesin/create') ?>" class="btn btn-primary float-right">
                        <i class="fas fa-plus"></i> Tambah Mesin
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Daftar Mesin</h3>
                    <div class="card-tools">
                        <form action="<?= base_url('mesin') ?>" method="get">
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
                                <th>Kode Mesin</th>
                                <th>Nama Mesin</th>
                                <th>Lokasi</th>
                                <th>Status</th>
                                <th>Kapasitas</th>
                                <th>Dibuat Oleh</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($mesin as $m): ?>
                            <tr>
                                <td><?= $m['kode_mesin'] ?></td>
                                <td><?= $m['nama_mesin'] ?></td>
                                <td><?= $m['lokasi'] ?></td>
                                <td>
                                    <span class="badge badge-<?= $m['status'] == 'active' ? 'success' : ($m['status'] == 'maintenance' ? 'warning' : 'danger') ?>">
                                        <?= ucfirst($m['status']) ?>
                                    </span>
                                </td>
                                <td><?= $m['kapasitas_produksi'] ?></td>
                                <td><?= $m['creator'] ?></td>
                                <td>
                                    <a href="<?= base_url('mesin/edit/' . $m['id']) ?>" class="btn btn-sm btn-warning">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="<?= base_url('mesin/delete/' . $m['id']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin menghapus mesin?')">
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