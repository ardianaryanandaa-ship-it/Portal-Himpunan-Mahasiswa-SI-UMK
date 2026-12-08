<?php
$months = [1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
$periodStart = strtotime($period['start_date']);
$periodEnd = strtotime($period['end_date']);
$periodRange = date('j', $periodStart) . ' ' . $months[(int) date('n', $periodStart)] . ' ' . date('Y', $periodStart)
    . ' - ' . date('j', $periodEnd) . ' ' . $months[(int) date('n', $periodEnd)] . ' ' . date('Y', $periodEnd);
$statusLabels = [
    'pending' => 'Menunggu ditinjau',
    'document_review' => 'Seleksi berkas',
    'interview' => 'Wawancara',
    'accepted' => 'Diterima',
    'rejected' => 'Tidak diterima',
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar Pelamar - <?= esc($period['title']) ?></title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; background: #f3f6f9; color: #17212f; font: 13px/1.45 Arial, sans-serif; }
        .report { width: min(100% - 32px, 1400px); margin: 28px auto; }
        .report-toolbar { display: flex; justify-content: flex-end; gap: 8px; margin-bottom: 16px; }
        .report-toolbar button { border: 0; border-radius: 6px; background: #0d6efd; color: #fff; cursor: pointer; font: inherit; font-weight: 700; padding: 10px 16px; }
        .report-header { background: #fff; border: 1px solid #dce3eb; border-radius: 10px; margin-bottom: 16px; padding: 22px 26px; }
        .report-header h1 { font-size: 24px; margin: 0 0 6px; }
        .report-header p { color: #58677a; margin: 3px 0; }
        .table-wrap { background: #fff; border: 1px solid #dce3eb; border-radius: 10px; overflow-x: auto; }
        table { border-collapse: collapse; min-width: 1200px; table-layout: fixed; width: 100%; }
        th, td { border: 1px solid #dce3eb; overflow-wrap: anywhere; padding: 9px; text-align: left; vertical-align: top; }
        th { background: #edf2f7; color: #344054; font-size: 11px; text-transform: uppercase; }
        td { font-size: 12px; }
        .empty { background: #fff; border: 1px solid #dce3eb; border-radius: 10px; color: #58677a; padding: 24px; text-align: center; }
        @media print {
            @page { size: A4 landscape; margin: 9mm; }
            body { background: #fff; font-size: 8pt; }
            .report { margin: 0; width: 100%; }
            .report-toolbar { display: none; }
            .report-header, .table-wrap, .empty { border-color: #9da8b5; border-radius: 0; }
            .table-wrap { overflow: visible; }
            table { min-width: 0; }
            thead { display: table-header-group; }
            tr { break-inside: avoid; page-break-inside: avoid; }
            th, td { padding: 5px; }
            th { font-size: 7pt; }
            td { font-size: 7.5pt; }
        }
    </style>
</head>
<body>
    <main class="report">
        <div class="report-toolbar">
            <button type="button" onclick="window.print()">Cetak laporan</button>
        </div>

        <header class="report-header">
            <h1>Daftar Pelamar Open Recruitment</h1>
            <p><strong>Periode:</strong> <?= esc($period['title']) ?></p>
            <p><strong>Waktu rekrutmen:</strong> <?= esc($periodRange) ?></p>
            <p><strong>Total pelamar:</strong> <?= count($applications) ?></p>
            <p><strong>Dicetak pada:</strong> <?= esc(date('d/m/Y H:i')) ?></p>
        </header>

        <?php if ($applications === []): ?>
            <div class="empty">Belum ada pelamar pada periode ini.</div>
        <?php else: ?>
            <div class="table-wrap">
                <table>
                    <colgroup>
                        <col style="width:3%">
                        <col style="width:12%">
                        <col style="width:8%">
                        <col style="width:9%">
                        <col style="width:12%">
                        <col style="width:9%">
                        <col style="width:9%">
                        <col style="width:18%">
                        <col style="width:8%">
                        <col style="width:5%">
                        <col style="width:7%">
                    </colgroup>
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nama lengkap</th>
                            <th>NIM</th>
                            <th>Program studi</th>
                            <th>Email</th>
                            <th>Nomor telepon</th>
                            <th>Tanggal mendaftar</th>
                            <th>Motivasi bergabung</th>
                            <th>Status seleksi</th>
                            <th>CV</th>
                            <th>KTM</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($applications as $index => $application): ?>
                            <tr>
                                <td><?= $index + 1 ?></td>
                                <td><?= esc($application['name']) ?></td>
                                <td><?= esc($application['nim']) ?></td>
                                <td><?= esc($application['study_program'] ?: '-') ?></td>
                                <td><?= esc($application['email']) ?></td>
                                <td><?= esc($application['phone']) ?></td>
                                <td><?= ! empty($application['created_at']) ? esc(date('d/m/Y H:i', strtotime($application['created_at']))) : '-' ?></td>
                                <td><?= nl2br(esc($application['motivation'] ?: 'Belum diisi.')) ?></td>
                                <td><?= esc($statusLabels[$application['status']] ?? ucfirst($application['status'])) ?></td>
                                <td><?= ! empty($application['cv']) ? 'Tersedia' : 'Belum tersedia' ?></td>
                                <td><?= ! empty($application['ktm']) ? 'Tersedia' : 'Belum tersedia' ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </main>
</body>
</html>
