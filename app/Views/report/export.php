<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Rejection</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #333;
            background-color: #fff;
            line-height: 1.6;
        }

        .container {
            max-width: 900px;
            margin: 0 auto;
            padding: 40px 20px;
        }

        /* Header */
        .report-header {
            text-align: center;
            border-bottom: 3px solid #2c3e50;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }

        .report-header h1 {
            font-size: 28px;
            color: #2c3e50;
            margin-bottom: 5px;
            font-weight: 700;
        }

        .report-header p {
            font-size: 14px;
            color: #7f8c8d;
            margin: 3px 0;
        }

        /* Report Metadata */
        .report-meta {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin-bottom: 30px;
            background-color: #ecf0f1;
            padding: 15px;
            border-radius: 4px;
        }

        .meta-item {
            font-size: 13px;
        }

        .meta-item strong {
            color: #2c3e50;
            display: block;
            margin-bottom: 3px;
        }

        .meta-item span {
            color: #555;
        }

        /* Summary Statistics */
        .summary-stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
            margin-bottom: 30px;
        }

        .stat-box {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            border-radius: 6px;
            text-align: center;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        .stat-box.alt1 {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        }

        .stat-box.alt2 {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        }

        .stat-box h3 {
            font-size: 12px;
            font-weight: 600;
            opacity: 0.9;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 5px;
        }

        .stat-box .value {
            font-size: 32px;
            font-weight: 700;
        }

        /* Table Styling */
        .table-wrapper {
            margin-bottom: 30px;
            border-radius: 4px;
            overflow: hidden;
            box-shadow: 0 1px 4px rgba(0,0,0,0.08);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background-color: white;
        }

        thead {
            background-color: #2c3e50;
            color: white;
        }

        thead th {
            padding: 14px 10px;
            text-align: left;
            font-weight: 600;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border: none;
        }

        tbody td {
            padding: 12px 10px;
            border-bottom: 1px solid #ecf0f1;
            font-size: 13px;
        }

        tbody tr:hover {
            background-color: #f8f9fa;
        }

        tbody tr:nth-child(even) {
            background-color: #f8f9fa;
        }

        .status-badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 12px;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .status-open {
            background-color: #ffe5e5;
            color: #c0392b;
        }

        .status-in_progress {
            background-color: #e3f2fd;
            color: #1976d2;
        }

        .status-resolved {
            background-color: #e8f5e9;
            color: #388e3c;
        }

        .status-closed {
            background-color: #f3e5f5;
            color: #7b1fa2;
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 40px;
            color: #95a5a6;
        }

        .empty-state p {
            font-size: 14px;
        }

        /* Footer */
        .report-footer {
            border-top: 3px solid #2c3e50;
            padding-top: 20px;
            margin-top: 40px;
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 30px;
            font-size: 12px;
            color: #7f8c8d;
        }

        .footer-item {
            text-align: center;
        }

        .footer-item strong {
            display: block;
            margin-bottom: 30px;
            color: #2c3e50;
        }

        /* Print Styles */
        @media print {
            body {
                padding: 0;
                margin: 0;
            }
            .container {
                padding: 20px;
                max-width: 100%;
            }
            .report-footer {
                margin-top: 80px;
                page-break-inside: avoid;
            }
            tbody tr {
                page-break-inside: avoid;
            }
        }

        @media (max-width: 768px) {
            .summary-stats {
                grid-template-columns: 1fr;
            }
            .report-meta {
                grid-template-columns: 1fr;
            }
            .report-footer {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="report-header">
            <h1>LAPORAN REJECTION</h1>
            <p>Sistem Manajemen Rejection Produksi</p>
            <p style="font-size: 12px; margin-top: 5px;">Report generated on <?= date('d/m/Y H:i:s') ?></p>
        </div>

        <!-- Report Metadata -->
        <div class="report-meta">
            <div class="meta-item">
                <strong>Periode Laporan:</strong>
                <span><?= date('d/m/Y', strtotime($startDate)) ?> - <?= date('d/m/Y', strtotime($endDate)) ?></span>
            </div>
            <div class="meta-item">
                <strong>Total Data Rejection:</strong>
                <span><?= count($rejections) ?> Record(s)</span>
            </div>
        </div>

        <!-- Summary Statistics -->
        <?php if (!empty($rejections)): ?>
        <div class="summary-stats">
            <div class="stat-box">
                <h3>Total Rejection</h3>
                <div class="value"><?= count($rejections) ?></div>
            </div>
            <div class="stat-box alt1">
                <h3>Total Quantity</h3>
                <div class="value"><?= number_format(array_sum(array_column($rejections, 'quantity'))) ?></div>
            </div>
            <div class="stat-box alt2">
                <h3>Status Resolved</h3>
                <div class="value"><?= count(array_filter($rejections, fn($r) => $r['status'] === 'resolved')) ?></div>
            </div>
        </div>
        <?php endif; ?>

        <!-- Data Table -->
        <div class="table-wrapper">
            <?php if (empty($rejections)): ?>
            <div class="empty-state">
                <p>📊 Tidak ada data rejection untuk periode yang dipilih</p>
            </div>
            <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th style="width: 12%;">Tanggal</th>
                        <th style="width: 12%;">Batch</th>
                        <th style="width: 12%;">Mesin</th>
                        <th style="width: 10%;">Shift</th>
                        <th style="width: 18%;">Jenis Rejection</th>
                        <th style="width: 10%;">Quantity</th>
                        <th style="width: 12%;">Status</th>
                        <th style="width: 14%;">Reporter</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($rejections as $rejection): ?>
                    <tr>
                        <td><?= date('d/m/Y', strtotime($rejection['tanggal_rejection'])) ?></td>
                        <td><?= $rejection['kode_batch'] ?? '-' ?></td>
                        <td><?= $rejection['nama_mesin'] ?? '-' ?></td>
                        <td><?= str_replace('_', ' ', ucfirst($rejection['shift'])) ?></td>
                        <td><?= str_replace('_', ' ', ucfirst($rejection['jenis_rejection'])) ?></td>
                        <td style="text-align: center; font-weight: 600;"><?= number_format($rejection['quantity']) ?></td>
                        <td>
                            <span class="status-badge status-<?= $rejection['status'] ?>">
                                <?= ucfirst(str_replace('_', ' ', $rejection['status'])) ?>
                            </span>
                        </td>
                        <td><?= $rejection['reporter_name'] ?? '-' ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <?php endif; ?>
        </div>

        <!-- Footer -->
        <div class="report-footer">
            <div class="footer-item">
                <strong>Disiapkan oleh</strong>
                _____________________
                <p style="margin-top: 5px; font-size: 11px;">Tanggal: ___________</p>
            </div>
            <div class="footer-item">
                <strong>Diketahui oleh</strong>
                _____________________
                <p style="margin-top: 5px; font-size: 11px;">Tanggal: ___________</p>
            </div>
            <div class="footer-item">
                <strong>Disetujui oleh</strong>
                _____________________
                <p style="margin-top: 5px; font-size: 11px;">Tanggal: ___________</p>
            </div>
        </div>
    </div>

    <script>
        // Auto-print when page loads
        window.addEventListener('load', function() {
            window.print();
        });
    </script>
</body>
</html>
