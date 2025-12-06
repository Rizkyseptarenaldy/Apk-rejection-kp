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
                    <a href="<?= base_url('report/export') . '?start_date=' . $startDate . '&end_date=' . $endDate . '&mesin_id=' . $mesinId ?>" 
                       class="btn btn-success float-right" target="_blank">
                        <i class="fas fa-download"></i> Export PDF
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <!-- Filter Form -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Filter Laporan</h3>
                </div>
                <div class="card-body">
                    <form action="<?= base_url('report') ?>" method="get">
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="start_date">Tanggal Mulai</label>
                                    <input type="date" name="start_date" class="form-control" value="<?= $startDate ?>">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="end_date">Tanggal Selesai</label>
                                    <input type="date" name="end_date" class="form-control" value="<?= $endDate ?>">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="mesin_id">Mesin</label>
                                    <select name="mesin_id" class="form-control">
                                        <option value="">Semua Mesin</option>
                                        <?php foreach ($mesinList as $mesin): ?>
                                        <option value="<?= $mesin['id'] ?>" <?= $mesinId == $mesin['id'] ? 'selected' : '' ?>>
                                            <?= $mesin['nama_mesin'] ?>
                                        </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>&nbsp;</label>
                                    <button type="submit" class="btn btn-primary btn-block">Filter</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Summary Cards -->
            <div class="row">
                <div class="col-md-3">
                    <div class="small-box bg-info">
                        <div class="inner">
                            <h3><?= count($rejections) ?></h3>
                            <p>Total Rejection</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-times-circle"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Charts -->
            <div class="row">
                <div class="col-md-6">
                    <div class="card">
                                <div class="card-header">
                                    <h3 class="card-title">Rejection by Date & Jam</h3>
                                </div>
                                <div class="card-body">
                                    <canvas id="rejectionDateChart" height="250"></canvas>
                                </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Rejection by Mesin</h3>
                        </div>
                        <div class="card-body">
                            <canvas id="rejectionMesinChart" height="250"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Data Table -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Detail Data Rejection</h3>
                </div>
                <div class="card-body">
                    <?php if (empty($rejections)): ?>
                        <div class="alert alert-info">Tidak ada data rejection untuk periode yang dipilih.</div>
                    <?php else: ?>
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
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($rejections as $rejection): ?>
                            <tr>
                                <td><?= $rejection['tanggal_rejection'] ?></td>
                                <td><?= $rejection['kode_batch'] ?? '-' ?></td>
                                <td><?= $rejection['nama_mesin'] ?? '-' ?></td>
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
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>
</div>

<script>
// Rejection by Date & Jam Chart (line)
<?php if (!empty($rejectionByDateHour)): ?>
const dateCtx = document.getElementById('rejectionDateChart').getContext('2d');
const dateLabels = <?= json_encode(array_column($rejectionByDateHour, 'tanggal_jam')) ?>;
const dateData = <?= json_encode(array_map('intval', array_column($rejectionByDateHour, 'total'))) ?>;

// Create a line chart showing rejection count per date-hour
const dateChart = new Chart(dateCtx, {
    type: 'line',
    data: {
        labels: dateLabels,
        datasets: [{
            label: 'Total Rejection',
            data: dateData,
            borderColor: '#36A2EB',
            backgroundColor: 'rgba(54, 162, 235, 0.15)',
            fill: true,
            tension: 0.25,
            pointRadius: 3
        }]
    },
    options: {
        plugins: {
            tooltip: {
                callbacks: {
                    title: function(items) {
                        return items[0].label; // shows YYYY-MM-DD HH:00
                    }
                }
            }
        },
        scales: {
            x: {
                display: true,
                title: {
                    display: true,
                    text: 'Tanggal dan Jam'
                },
                ticks: {
                    maxRotation: 45,
                    minRotation: 30,
                    autoSkip: true,
                    maxTicksLimit: 20
                }
            },
            y: {
                beginAtZero: true,
                title: {
                    display: true,
                    text: 'Total Rejection'
                }
            }
        }
    }
});
<?php endif; ?>

// Rejection by Mesin Chart
<?php if (!empty($rejectionByMesin)): ?>
const mesinCtx = document.getElementById('rejectionMesinChart').getContext('2d');
const mesinChart = new Chart(mesinCtx, {
    type: 'bar',
    data: {
        labels: <?= json_encode(array_column($rejectionByMesin, 'nama_mesin')) ?>,
        datasets: [{
            label: 'Total Rejection',
            data: <?= json_encode(array_column($rejectionByMesin, 'total')) ?>,
            backgroundColor: '#FF6384'
        }]
    },
    options: {
        scales: {
            y: {
                beginAtZero: true
            }
        }
    }
});
<?php endif; ?>
</script>

<?= $this->include('templates/footer') ?>