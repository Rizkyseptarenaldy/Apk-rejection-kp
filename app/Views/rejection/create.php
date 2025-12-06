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
                <div class="card-body">
                    <?php if (session()->getFlashdata('errors')): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                            <i class="fas fa-exclamation-circle"></i> <strong>Error!</strong>
                            <ul class="mb-0 mt-2">
                                <?php foreach (session()->getFlashdata('errors') as $error): ?>
                                    <li><?= $error ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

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

                    <form action="<?= base_url('rejection/create') ?>" method="post">
                        <?= csrf_field() ?>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="batch_id">Batch *</label>
                                    <select name="batch_id" class="form-control <?= session()->getFlashdata('errors.batch_id') ? 'is-invalid' : '' ?>" required>
                                        <option value="">Pilih Batch</option>
                                        <?php foreach ($batches as $batch): ?>
                                        <option value="<?= $batch['id'] ?>" <?= old('batch_id') == $batch['id'] ? 'selected' : '' ?>>
                                            <?= $batch['kode_batch'] ?> - <?= $batch['nama_produk'] ?>
                                        </option>
                                        <?php endforeach; ?>
                                    </select>
                                    <?php if (session()->getFlashdata('errors.batch_id')): ?>
                                        <div class="invalid-feedback">
                                            <?= session()->getFlashdata('errors.batch_id') ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="mesin_id">Mesin *</label>
                                    <select name="mesin_id" class="form-control <?= session()->getFlashdata('errors.mesin_id') ? 'is-invalid' : '' ?>" required>
                                        <option value="">Pilih Mesin</option>
                                        <?php foreach ($mesin as $m): ?>
                                        <option value="<?= $m['id'] ?>" <?= old('mesin_id') == $m['id'] ? 'selected' : '' ?>>
                                            <?= $m['kode_mesin'] ?> - <?= $m['nama_mesin'] ?>
                                        </option>
                                        <?php endforeach; ?>
                                    </select>
                                    <?php if (session()->getFlashdata('errors.mesin_id')): ?>
                                        <div class="invalid-feedback">
                                            <?= session()->getFlashdata('errors.mesin_id') ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="shift">Shift *</label>
                                    <select name="shift" class="form-control <?= session()->getFlashdata('errors.shift') ? 'is-invalid' : '' ?>" required>
                                        <option value="">Pilih Shift</option>
                                        <option value="shift_1" <?= old('shift') == 'shift_1' ? 'selected' : '' ?>>Shift 1</option>
                                        <option value="shift_2" <?= old('shift') == 'shift_2' ? 'selected' : '' ?>>Shift 2</option>
                                        <option value="shift_3" <?= old('shift') == 'shift_3' ? 'selected' : '' ?>>Shift 3</option>
                                    </select>
                                    <?php if (session()->getFlashdata('errors.shift')): ?>
                                        <div class="invalid-feedback">
                                            <?= session()->getFlashdata('errors.shift') ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="tanggal_rejection">Tanggal Rejection *</label>
                                    <input type="date" name="tanggal_rejection" class="form-control <?= session()->getFlashdata('errors.tanggal_rejection') ? 'is-invalid' : '' ?>" value="<?= old('tanggal_rejection', date('Y-m-d')) ?>" required>
                                    <?php if (session()->getFlashdata('errors.tanggal_rejection')): ?>
                                        <div class="invalid-feedback">
                                            <?= session()->getFlashdata('errors.tanggal_rejection') ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="jam_rejection">Jam Rejection *</label>
                                    <input type="time" name="jam_rejection" class="form-control <?= session()->getFlashdata('errors.jam_rejection') ? 'is-invalid' : '' ?>" value="<?= old('jam_rejection', date('H:i')) ?>" required>
                                    <?php if (session()->getFlashdata('errors.jam_rejection')): ?>
                                        <div class="invalid-feedback">
                                            <?= session()->getFlashdata('errors.jam_rejection') ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="jenis_rejection">Jenis Rejection *</label>
                                    <select name="jenis_rejection" class="form-control <?= session()->getFlashdata('errors.jenis_rejection') ? 'is-invalid' : '' ?>" required>
                                        <option value="">Pilih Jenis</option>
                                        <option value="cacat_produksi" <?= old('jenis_rejection') == 'cacat_produksi' ? 'selected' : '' ?>>Cacat Produksi</option>
                                        <option value="material_defect" <?= old('jenis_rejection') == 'material_defect' ? 'selected' : '' ?>>Material Defect</option>
                                        <option value="operator_error" <?= old('jenis_rejection') == 'operator_error' ? 'selected' : '' ?>>Operator Error</option>
                                        <option value="mesin_trouble" <?= old('jenis_rejection') == 'mesin_trouble' ? 'selected' : '' ?>>Mesin Trouble</option>
                                        <option value="lainnya" <?= old('jenis_rejection') == 'lainnya' ? 'selected' : '' ?>>Lainnya</option>
                                    </select>
                                    <?php if (session()->getFlashdata('errors.jenis_rejection')): ?>
                                        <div class="invalid-feedback">
                                            <?= session()->getFlashdata('errors.jenis_rejection') ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="quantity">Quantity *</label>
                                    <input type="number" name="quantity" class="form-control <?= session()->getFlashdata('errors.quantity') ? 'is-invalid' : '' ?>" value="<?= old('quantity') ?>" min="1" required>
                                    <?php if (session()->getFlashdata('errors.quantity')): ?>
                                        <div class="invalid-feedback">
                                            <?= session()->getFlashdata('errors.quantity') ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="deskripsi">Deskripsi</label>
                            <textarea name="deskripsi" class="form-control <?= session()->getFlashdata('errors.deskripsi') ? 'is-invalid' : '' ?>" rows="3" placeholder="Keterangan tambahan..."><?= old('deskripsi') ?></textarea>
                            <?php if (session()->getFlashdata('errors.deskripsi')): ?>
                                <div class="invalid-feedback">
                                    <?= session()->getFlashdata('errors.deskripsi') ?>
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="form-group">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Simpan
                            </button>
                            <a href="<?= base_url('rejection') ?>" class="btn btn-secondary">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
</div>

<?= $this->include('templates/footer') ?>