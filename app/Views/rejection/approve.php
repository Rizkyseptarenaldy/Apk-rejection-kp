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
                    <a href="<?= base_url('rejection') ?>" class="btn btn-secondary float-right">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Detail Rejection</h3>
                </div>
                <div class="card-body">
                    <?php if (session()->getFlashdata('error')): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                            <i class="fas fa-exclamation-circle"></i> <strong>Error!</strong>
                            <?= session()->getFlashdata('error') ?>
                        </div>
                    <?php endif; ?>

                    <?php if (session()->getFlashdata('success')): ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                            <i class="fas fa-check-circle"></i> <strong>Success!</strong>
                            <?= session()->getFlashdata('success') ?>
                        </div>
                    <?php endif; ?>

                    <!-- Detail Rejection -->
                    <div class="row">
                        <div class="col-md-6">
                            <table class="table table-bordered">
                                <tr>
                                    <th width="40%">Batch</th>
                                    <td><?= $rejection['kode_batch'] ?> - <?= $rejection['nama_produk'] ?></td>
                                </tr>
                                <tr>
                                    <th>Mesin</th>
                                    <td><?= $rejection['nama_mesin'] ?></td>
                                </tr>
                                <tr>
                                    <th>Tanggal</th>
                                    <td><?= $rejection['tanggal_rejection'] ?> <?= $rejection['jam_rejection'] ?></td>
                                </tr>
                                <tr>
                                    <th>Shift</th>
                                    <td><?= str_replace('_', ' ', $rejection['shift']) ?></td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <table class="table table-bordered">
                                <tr>
                                    <th width="40%">Jenis Rejection</th>
                                    <td><?= str_replace('_', ' ', $rejection['jenis_rejection']) ?></td>
                                </tr>
                                <tr>
                                    <th>Quantity</th>
                                    <td><?= number_format($rejection['quantity']) ?></td>
                                </tr>
                                <tr>
                                    <th>Status</th>
                                    <td>
                                        <span class="badge badge-<?= 
                                            $rejection['status'] == 'open' ? 'warning' : 
                                            ($rejection['status'] == 'in_progress' ? 'info' : 
                                            ($rejection['status'] == 'resolved' ? 'success' : 'secondary')) 
                                        ?>">
                                            <?= ucfirst(str_replace('_', ' ', $rejection['status'])) ?>
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Dilaporkan Oleh</th>
                                    <td><?= $rejection['reporter_name'] ?></td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    <!-- Deskripsi -->
                    <?php if (!empty($rejection['deskripsi'])): ?>
                    <div class="form-group">
                        <label>Deskripsi:</label>
                        <div class="alert alert-info">
                            <?= nl2br(htmlspecialchars($rejection['deskripsi'])) ?>
                        </div>
                    </div>
                    <?php endif; ?>

                    <!-- Form Approval -->
                    <?php if ($rejection['status'] === 'resolved'): ?>
                        <div class="alert alert-success">
                            <i class="fas fa-check-circle"></i> <strong>Rejection Resolved</strong>
                            <p>Status rejection ini sudah di-resolve. Tidak ada action yang dapat dilakukan.</p>
                        </div>
                    <?php else: ?>
                    <form action="<?= base_url('rejection/approve/' . $rejection['id']) ?>" method="post">
                        <?= csrf_field() ?>
                        
                        <div class="form-group">
                            <label for="action">Action *</label>
                            <select name="action" class="form-control" required>
                                <option value="">Pilih Action</option>
                                <option value="approve">Approve & Resolve</option>
                                <option value="review">Mark as In Progress</option>
                                <option value="reject">Reject & Re-open</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="notes">Catatan</label>
                            <textarea name="notes" class="form-control" rows="4" placeholder="Tambahkan catatan atau instruksi..."><?= old('notes') ?></textarea>
                        </div>

                        <div class="form-group">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-check"></i> Submit Action
                            </button>
                            <a href="<?= base_url('rejection') ?>" class="btn btn-secondary">Batal</a>
                        </div>
                    </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>
</div>

<?= $this->include('templates/footer') ?>