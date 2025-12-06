<?= $this->include('templates/header') ?>
<?= $this->include('templates/navbar') ?>
<?= $this->include('templates/sidebar') ?>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Dashboard</h1>
                </div>
            </div>
        </div>
    </section>

    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            <!-- Info boxes -->
            <div class="row">
                <div class="col-12 col-sm-6 col-md-3">
                    <div class="info-box">
                        <span class="info-box-icon bg-info elevation-1"><i class="fas fa-boxes"></i></span>
                        <div class="info-box-content">
                            <span class="info-box-text">Total Batches</span>
                            <span class="info-box-number"><?= $totalBatches ?></span>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-md-3">
                    <div class="info-box">
                        <span class="info-box-icon bg-success elevation-1"><i class="fas fa-cogs"></i></span>
                        <div class="info-box-content">
                            <span class="info-box-text">Mesin Active</span>
                            <span class="info-box-number"><?= $totalMesin ?></span>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-md-3">
                    <div class="info-box">
                        <span class="info-box-icon bg-warning elevation-1"><i class="fas fa-times-circle"></i></span>
                        <div class="info-box-content">
                            <span class="info-box-text">Total Rejection</span>
                            <span class="info-box-number"><?= $totalRejection ?></span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Charts -->
            <div class="row">
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Rejection by Type</h3>
                        </div>
                        <div class="card-body">
                            <canvas id="rejectionTypeChart" height="250"></canvas>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Rejection by Shift</h3>
                        </div>
                        <div class="card-body">
                            <canvas id="rejectionShiftChart" height="250"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<script>
// Rejection by Type Chart
const typeCtx = document.getElementById('rejectionTypeChart').getContext('2d');
const typeChart = new Chart(typeCtx, {
    type: 'pie',
    data: {
        labels: <?= json_encode(array_column($rejectionByType, 'jenis_rejection')) ?>,
        datasets: [{
            data: <?= json_encode(array_column($rejectionByType, 'total')) ?>,
            backgroundColor: ['#FF6384', '#36A2EB', '#FFCE56', '#4BC0C0', '#9966FF']
        }]
    }
});

// Rejection by Shift Chart
const shiftCtx = document.getElementById('rejectionShiftChart').getContext('2d');
const shiftChart = new Chart(shiftCtx, {
    type: 'bar',
    data: {
        labels: <?= json_encode(array_column($rejectionByShift, 'shift')) ?>,
        datasets: [{
            label: 'Jumlah Rejection',
            data: <?= json_encode(array_column($rejectionByShift, 'total')) ?>,
            backgroundColor: '#36A2EB'
        }]
    }
});
</script>

<?= $this->include('templates/footer') ?>