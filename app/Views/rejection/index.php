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
                    <?php if (in_array(session()->get('role'), ['admin', 'manager_produksi', 'qa'])): ?>
                    <a href="<?= base_url('rejection/create') ?>" class="btn btn-primary float-right">
                        <i class="fas fa-plus"></i> Tambah Rejection
                    </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Data Rejection</h3>
                    <div class="card-tools">
                        <form action="<?= base_url('rejection') ?>" method="get">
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
                                <th>Tanggal</th>
                                <th>Batch</th>
                                <th>Mesin</th>
                                <th>Shift</th>
                                <th>Jenis Rejection</th>
                                <th>Quantity</th>
                                <th>Status</th>
                                <th>Dilaporkan Oleh</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($rejections as $rejection): ?>
                            <tr>
                                <td><?= $rejection['tanggal_rejection'] ?> <?= $rejection['jam_rejection'] ?></td>
                                <td><?= $rejection['kode_batch'] ?> - <?= $rejection['nama_produk'] ?></td>
                                <td><?= $rejection['nama_mesin'] ?></td>
                                <td><?= str_replace('_', ' ', $rejection['shift']) ?></td>
                                <td><?= str_replace('_', ' ', $rejection['jenis_rejection']) ?></td>
                                <td><?= number_format($rejection['quantity']) ?></td>
                                <td>
                                    <span class="badge badge-<?= 
                                        $rejection['status'] == 'open' ? 'warning' : 
                                        ($rejection['status'] == 'in_progress' ? 'info' : 
                                        ($rejection['status'] == 'resolved' ? 'success' : 'secondary')) 
                                    ?>">
                                        <?= ucfirst(str_replace('_', ' ', $rejection['status'])) ?>
                                    </span>
                                </td>
                                <td><?= $rejection['reporter_name'] ?></td>
                                <td>
                                    <?php if (in_array(session()->get('role'), ['admin', 'manager_produksi', 'qa'])): ?>
                                    <a href="<?= base_url('rejection/approve/' . $rejection['id']) ?>" class="btn btn-sm btn-primary">
                                        <i class="fas fa-check"></i> Approve
                                    </a>
                                    <?php endif; ?>
                                    <a href="<?= base_url('rejection/logs/' . $rejection['id']) ?>" class="btn btn-sm btn-info">
                                        <i class="fas fa-history"></i> Logs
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