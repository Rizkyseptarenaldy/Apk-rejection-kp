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
                    <h3 class="card-title">Approval Logs</h3>
                </div>
                <div class="card-body">
                    <?php if (empty($logs)): ?>
                        <div class="alert alert-info">
                            Tidak ada log approval untuk rejection ini.
                        </div>
                    <?php else: ?>
                        <div class="timeline">
                            <?php foreach ($logs as $log): ?>
                            <div class="time-label">
                                <span class="bg-<?= 
                                    $log['action'] == 'approve' ? 'success' : 
                                    ($log['action'] == 'reject' ? 'danger' : 'info')
                                ?>">
                                    <?= date('d M Y', strtotime($log['created_at'])) ?>
                                </span>
                            </div>
                            
                            <div>
                                <i class="fas fa-<?= 
                                    $log['action'] == 'approve' ? 'check bg-success' : 
                                    ($log['action'] == 'reject' ? 'times bg-danger' : 'eye bg-info')
                                ?>"></i>
                                <div class="timeline-item">
                                    <span class="time"><i class="fas fa-clock"></i> <?= date('H:i', strtotime($log['created_at'])) ?></span>
                                    <h3 class="timeline-header">
                                        <strong><?= $log['action_by_name'] ?></strong> 
                                        melakukan action: 
                                        <span class="badge badge-<?= 
                                            $log['action'] == 'approve' ? 'success' : 
                                            ($log['action'] == 'reject' ? 'danger' : 'info')
                                        ?>">
                                            <?= strtoupper($log['action']) ?>
                                        </span>
                                    </h3>
                                    <?php if (!empty($log['notes'])): ?>
                                    <div class="timeline-body">
                                        <?= nl2br(htmlspecialchars($log['notes'])) ?>
                                    </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <?php endforeach; ?>
                            
                            <div>
                                <i class="fas fa-clock bg-gray"></i>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>
</div>

<style>
.timeline {
    position: relative;
    margin: 0 0 30px 0;
    padding: 0;
    list-style: none;
}
.timeline:before {
    content: '';
    position: absolute;
    top: 0;
    bottom: 0;
    width: 4px;
    background: #ddd;
    left: 31px;
    margin: 0;
    border-radius: 2px;
}
.timeline > div {
    position: relative;
    margin-bottom: 20px;
}
.timeline > div:before,
.timeline > div:after {
    content: " ";
    display: table;
}
.timeline > div:after {
    clear: both;
}
.timeline .time-label span {
    padding: 5px 10px;
    color: #fff;
    border-radius: 4px;
    font-weight: 600;
}
.timeline .timeline-item {
    margin-left: 60px;
    margin-right: 15px;
    margin-top: 0;
    padding: 0;
    background: #fff;
    border: 1px solid #ddd;
    border-radius: 3px;
}
.timeline .timeline-header {
    margin: 0;
    padding: 10px;
    border-bottom: 1px solid #f4f4f4;
    font-size: 14px;
}
.timeline .timeline-body {
    padding: 10px;
}
.timeline .timeline-time {
    color: #999;
    float: right;
    padding: 10px;
    font-size: 12px;
}
.timeline > div > .fa {
    position: absolute;
    border-radius: 50%;
    left: 18px;
    top: 0;
    width: 30px;
    height: 30px;
    line-height: 30px;
    text-align: center;
    color: #fff;
}
</style>

<?= $this->include('templates/footer') ?>