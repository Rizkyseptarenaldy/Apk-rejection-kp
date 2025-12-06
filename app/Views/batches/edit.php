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
                    <a href="<?= base_url('batches') ?>" class="btn btn-secondary float-right">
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
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                <?php foreach (session()->getFlashdata('errors') as $error): ?>
                                    <li><?= $error ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <?php if (session()->getFlashdata('error')): ?>
                        <div class="alert alert-danger">
                            <?= session()->getFlashdata('error') ?>
                        </div>
                    <?php endif; ?>

                    <?php if (session()->getFlashdata('success')): ?>
                        <div class="alert alert-success">
                            <?= session()->getFlashdata('success') ?>
                        </div>
                    <?php endif; ?>

                    <form action="<?= base_url('batches/edit/' . $batch['id']) ?>" method="post">
                        <?= csrf_field() ?>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="kode_batch">Kode Batch *</label>
                                    <input type="text" name="kode_batch" class="form-control" value="<?= old('kode_batch', $batch['kode_batch']) ?>" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="nama_produk">Nama Produk *</label>
                                    <input type="text" name="nama_produk" class="form-control" value="<?= old('nama_produk', $batch['nama_produk']) ?>" required>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="mesin_id">Lokasi Mesin * (pilih satu atau lebih)</label>
                                        <select name="mesin_id[]" class="form-control" multiple required>
                                            <?php foreach ($mesin as $m): ?>
                                            <?php
                                                $selected = false;
                                                $old = old('mesin_id');
                                                if ($old !== null) {
                                                    $selected = in_array($m['id'], (array)$old);
                                                } else {
                                                    $selected = in_array($m['id'], $selectedMesin ?? []) ;
                                                }
                                            ?>
                                            <option value="<?= $m['id'] ?>" <?= $selected ? 'selected' : '' ?>>
                                                <?= $m['kode_mesin'] ?> - <?= $m['lokasi'] ?: '-' ?>
                                            </option>
                                            <?php endforeach; ?>
                                        </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="target_produksi">Target Produksi *</label>
                                    <input type="number" name="target_produksi" class="form-control" value="<?= old('target_produksi', $batch['target_produksi']) ?>" required>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="tanggal_mulai">Tanggal Mulai *</label>
                                    <input type="date" name="tanggal_mulai" class="form-control" value="<?= old('tanggal_mulai', $batch['tanggal_mulai']) ?>" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="tanggal_selesai">Tanggal Selesai</label>
                                    <input type="date" name="tanggal_selesai" class="form-control" value="<?= old('tanggal_selesai', $batch['tanggal_selesai']) ?>">
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="status">Status</label>
                            <select name="status" class="form-control" required>
                                <option value="planning" <?= old('status', $batch['status']) == 'planning' ? 'selected' : '' ?>>Planning</option>
                                <option value="running" <?= old('status', $batch['status']) == 'running' ? 'selected' : '' ?>>Running</option>
                                <option value="completed" <?= old('status', $batch['status']) == 'completed' ? 'selected' : '' ?>>Completed</option>
                                <option value="cancelled" <?= old('status', $batch['status']) == 'cancelled' ? 'selected' : '' ?>>Cancelled</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Update Batch
                            </button>
                            <a href="<?= base_url('batches') ?>" class="btn btn-secondary">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
</div>

<?= $this->include('templates/footer') ?>