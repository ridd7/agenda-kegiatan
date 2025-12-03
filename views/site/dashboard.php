<?php

use app\models\AgendaKegiatan;
use app\models\JadwalRapat;
use app\models\JadwalRapatTempat;
use yii\helpers\Html;
use yii\helpers\Url;

/* @var $this yii\web\View */

$this->title = 'Beranda';

// Get current user info
$role = Yii::$app->manajemen->getPenugasan();
$userId = Yii::$app->user->id;
$user = \app\models\User::findOne($userId);
$nip = null;
$namaUser = 'User';
$sub_unit = null;

// Cek apakah user punya pegawai
if ($user && $user->pegawaii) {
    $namaUser = $user->pegawaii->nama_pegawai;
    $sub_unit = $user->pegawaii->id_sub_unit;
    $nip = $user->pegawaii->nip;
} else {
    // Jika tidak punya pegawai, gunakan username
    $namaUser = $user ? $user->username : 'User';
    // Coba ambil sub_unit dari helper jika tersedia
    try {
        $sub_unit = Yii::$app->manajemen->getIDSKPD();
    } catch (\Exception $e) {
        $sub_unit = null;
    }
}

// Tanggal hari ini
$todayStart = strtotime('today 00:00:00');
$todayEnd = strtotime('today 23:59:59');

// Tanggal seminggu ke depan
$weekEnd = strtotime('+7 days 23:59:59');

// Query Agenda Hari Ini
$agendaQuery = AgendaKegiatan::find()
    ->where(['between', 'tgl_kegiatan', $todayStart, $todayEnd])
    ->orderBy(['tgl_kegiatan' => SORT_ASC]);

// Filter by sub_unit jika ada
if ($sub_unit) {
    $agendaQuery->andWhere(['id_sub_unit' => $sub_unit]);
}
$agendaHariIni = $agendaQuery->all();

// Query Agenda Seminggu ke Depan (tidak termasuk hari ini)
$tomorrowStart = strtotime('tomorrow 00:00:00');
$agendaSemingguQuery = AgendaKegiatan::find()
    ->where(['between', 'tgl_kegiatan', $tomorrowStart, $weekEnd])
    ->orderBy(['tgl_kegiatan' => SORT_ASC]);

// Filter by sub_unit jika ada
if ($sub_unit) {
    $agendaSemingguQuery->andWhere(['id_sub_unit' => $sub_unit]);
}
$agendaSeminggu = $agendaSemingguQuery->all();

// Query Status Ruang Rapat Hari Ini
$semuaRuang = JadwalRapatTempat::find()->orderBy(['id' => SORT_ASC])->all();

// Get jadwal rapat hari ini per ruang
$jadwalHariIni = JadwalRapat::find()
    ->where(['between', 'waktu_mulai', $todayStart, $todayEnd])
    ->orWhere(['and',
        ['<=', 'waktu_mulai', $todayEnd],
        ['>=', 'waktu_selesai', $todayStart]
    ])
    ->orderBy(['waktu_mulai' => SORT_ASC])
    ->all();

// Group jadwal by ruang
$jadwalPerRuang = [];
foreach ($jadwalHariIni as $jadwal) {
    $idTempat = $jadwal->id_tempat;
    if (!isset($jadwalPerRuang[$idTempat])) {
        $jadwalPerRuang[$idTempat] = [];
    }
    $jadwalPerRuang[$idTempat][] = $jadwal;
}

// Current time for status check
$now = time();

// Hari dalam bahasa Indonesia
$hariIni = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
$bulan = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];

$tanggalHariIni = $hariIni[date('w')] . ', ' . date('d') . ' ' . $bulan[(int)date('m')] . ' ' . date('Y');
?>

<style>
    /* Welcome Header */
    .welcome-header {
        background: linear-gradient(135deg, #285430 0%, #557153 100%);
        color: white;
        padding: 20px 25px;
        border-radius: 10px;
        margin-bottom: 20px;
        box-shadow: 0 4px 15px rgba(40, 84, 48, 0.3);
    }
    
    .welcome-header h4 {
        margin: 0 0 5px 0;
        font-weight: 600;
    }
    
    .welcome-header p {
        margin: 0;
        opacity: 0.9;
        font-size: 13px;
    }
    
    .welcome-header .tanggal {
        text-align: right;
        font-size: 14px;
    }
    
    /* Card Styling */
    .dashboard-card {
        border-radius: 10px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.08);
        border: none;
        margin-bottom: 20px;
    }
    
    .dashboard-card .card-header {
        background: linear-gradient(135deg, #285430 0%, #557153 100%);
        color: white;
        font-weight: 600;
        border-radius: 10px 10px 0 0 !important;
        padding: 12px 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    
    .dashboard-card .card-header i {
        margin-right: 10px;
    }
    
    .dashboard-card .card-body {
        padding: 15px 20px;
        max-height: 400px;
        overflow-y: auto;
    }
    
    /* Agenda Item */
    .agenda-item {
        display: flex;
        align-items: flex-start;
        padding: 12px;
        background: #f8f9fa;
        border-radius: 8px;
        margin-bottom: 10px;
        border-left: 4px solid #285430;
        transition: all 0.2s ease;
    }
    
    .agenda-item:hover {
        transform: translateX(3px);
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }
    
    .agenda-item:last-child {
        margin-bottom: 0;
    }
    
    .agenda-time {
        min-width: 60px;
        text-align: center;
        padding-right: 12px;
        border-right: 1px dashed #ccc;
        margin-right: 12px;
    }
    
    .agenda-time .jam {
        font-size: 16px;
        font-weight: 700;
        color: #285430;
    }
    
    .agenda-time .wib {
        font-size: 10px;
        color: #888;
    }
    
    .agenda-content {
        flex: 1;
    }
    
    .agenda-content .nama-kegiatan {
        font-size: 14px;
        font-weight: 600;
        color: #2c3e50;
        margin-bottom: 6px;
        line-height: 1.3;
    }
    
    .agenda-content .info-row {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        font-size: 12px;
    }
    
    .agenda-badge {
        display: inline-block;
        padding: 2px 8px;
        border-radius: 12px;
        font-size: 11px;
        font-weight: 500;
    }
    
    .badge-ruang {
        background: #10A19D;
        color: white;
    }
    
    .badge-disposisi {
        background: #f39c12;
        color: white;
    }
    
    /* Date Header */
    .agenda-date-header {
        font-size: 13px;
        font-weight: 600;
        color: #557153;
        margin: 15px 0 10px 0;
        padding: 6px 10px;
        background: #e8f5e9;
        border-radius: 5px;
        display: inline-block;
    }
    
    .agenda-date-header:first-child {
        margin-top: 0;
    }
    
    /* Ruang Rapat Card */
    .ruang-card {
        background: white;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        margin-bottom: 15px;
        border: 1px solid #e9ecef;
    }
    
    .ruang-card:last-child {
        margin-bottom: 0;
    }
    
    .ruang-header {
        padding: 12px 15px;
        color: white;
        display: flex;
        align-items: center;
        justify-content: space-between;
        font-size: 14px;
    }
    
    .ruang-header.tersedia {
        background: linear-gradient(135deg, #27ae60 0%, #2ecc71 100%);
    }
    
    .ruang-header.terpakai {
        background: linear-gradient(135deg, #e74c3c 0%, #c0392b 100%);
    }
    
    .ruang-header.akan-dipakai {
        background: linear-gradient(135deg, #f39c12 0%, #e67e22 100%);
    }
    
    .ruang-header .nama-ruang {
        font-weight: 600;
    }
    
    .ruang-header .status-badge {
        padding: 3px 10px;
        border-radius: 15px;
        font-size: 11px;
        background: rgba(255,255,255,0.2);
    }
    
    .ruang-body {
        padding: 12px 15px;
    }
    
    .ruang-jadwal-item {
        padding: 8px 10px;
        background: #f8f9fa;
        border-radius: 6px;
        margin-bottom: 6px;
        border-left: 3px solid #285430;
        font-size: 12px;
    }
    
    .ruang-jadwal-item:last-child {
        margin-bottom: 0;
    }
    
    .ruang-jadwal-item .waktu {
        font-weight: 600;
        color: #285430;
        margin-bottom: 2px;
    }
    
    .ruang-jadwal-item .nama {
        color: #495057;
    }
    
    .ruang-jadwal-item.sedang-berlangsung {
        background: #fff3cd;
        border-left-color: #f39c12;
    }
    
    .ruang-empty {
        text-align: center;
        padding: 15px;
        color: #999;
        font-size: 13px;
    }
    
    .ruang-empty i {
        font-size: 24px;
        display: block;
        margin-bottom: 8px;
        opacity: 0.4;
    }
    
    /* Empty State */
    .empty-state {
        text-align: center;
        padding: 30px 15px;
        color: #999;
    }
    
    .empty-state i {
        font-size: 40px;
        margin-bottom: 10px;
        opacity: 0.3;
    }
    
    .empty-state p {
        margin: 0;
        font-size: 14px;
    }
</style>

<div class="container-fluid">
    
    <!-- Welcome Header -->
    <div class="welcome-header">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h4><i class="fas fa-home"></i> Selamat Datang, <?= Html::encode($namaUser) ?></h4>
                <p>
                    <?php if ($nip): ?>
                        <i class="fas fa-id-card"></i> NIP: <?= Html::encode($nip) ?>
                    <?php else: ?>
                        <i class="fas fa-user-shield"></i> <?= Html::encode(ucfirst(str_replace('_', ' ', $role))) ?>
                    <?php endif; ?>
                </p>
            </div>
            <div class="col-md-4">
                <div class="tanggal">
                    <i class="fas fa-calendar-alt"></i> <?= $tanggalHariIni ?>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row">
        
        <!-- Kolom Kiri: Agenda Hari Ini & Seminggu -->
        <div class="col-lg-7">
            
            <!-- Agenda Kegiatan Hari Ini -->
            <div class="card dashboard-card">
                <div class="card-header">
                    <span><i class="fas fa-calendar-day"></i> Agenda Kegiatan Hari Ini</span>
                    <span class="badge badge-light"><?= count($agendaHariIni) ?> Kegiatan</span>
                </div>
                <div class="card-body">
                    <?php if (empty($agendaHariIni)): ?>
                        <div class="empty-state">
                            <i class="fas fa-coffee"></i>
                            <p>Tidak ada agenda kegiatan hari ini</p>
                        </div>
                    <?php else: ?>
                        <?php foreach ($agendaHariIni as $agenda): ?>
                            <?php 
                                $jadwalRapat = JadwalRapat::findOne(['id_kegiatan' => $agenda->id]);
                                $disposisi = \app\models\AgendaDisposisi::findAll(['id_agenda' => $agenda->id]);
                            ?>
                            <div class="agenda-item">
                                <div class="agenda-time">
                                    <div class="jam"><?= date('H:i', $agenda->tgl_kegiatan) ?></div>
                                    <div class="wib">WIB</div>
                                </div>
                                <div class="agenda-content">
                                    <div class="nama-kegiatan"><?= Html::encode($agenda->nama_rapat) ?></div>
                                    <div class="info-row">
                                        <?php if ($jadwalRapat && $jadwalRapat->tempat): ?>
                                            <span class="agenda-badge badge-ruang">
                                                <i class="fas fa-door-open"></i> <?= Html::encode($jadwalRapat->tempat->nama_tempat) ?>
                                            </span>
                                        <?php elseif ($agenda->tempat): ?>
                                            <span class="agenda-badge" style="background: #6c757d; color: white;">
                                                <i class="fas fa-map-marker-alt"></i> <?= Html::encode($agenda->tempat) ?>
                                            </span>
                                        <?php endif; ?>
                                        
                                        <?php if ($disposisi): ?>
                                            <?php foreach ($disposisi as $d): ?>
                                                <span class="agenda-badge badge-disposisi">
                                                    <?= Html::encode($d->disposisis->nama_disposisi) ?>
                                                </span>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Agenda Kegiatan Seminggu ke Depan -->
            <div class="card dashboard-card">
                <div class="card-header">
                    <span><i class="fas fa-calendar-week"></i> Agenda 7 Hari ke Depan</span>
                    <span class="badge badge-light"><?= count($agendaSeminggu) ?> Kegiatan</span>
                </div>
                <div class="card-body">
                    <?php if (empty($agendaSeminggu)): ?>
                        <div class="empty-state">
                            <i class="fas fa-calendar-check"></i>
                            <p>Tidak ada agenda dalam 7 hari ke depan</p>
                        </div>
                    <?php else: ?>
                        <?php 
                            // Group by date
                            $groupedAgenda = [];
                            foreach ($agendaSeminggu as $agenda) {
                                $dateKey = date('Y-m-d', $agenda->tgl_kegiatan);
                                if (!isset($groupedAgenda[$dateKey])) {
                                    $groupedAgenda[$dateKey] = [];
                                }
                                $groupedAgenda[$dateKey][] = $agenda;
                            }
                        ?>
                        
                        <?php foreach ($groupedAgenda as $date => $agendas): ?>
                            <?php 
                                $dayName = $hariIni[date('w', strtotime($date))];
                                $dayNum = date('d', strtotime($date));
                                $monthName = $bulan[(int)date('m', strtotime($date))];
                            ?>
                            <div class="agenda-date-header">
                                <i class="fas fa-calendar"></i> <?= $dayName ?>, <?= $dayNum ?> <?= $monthName ?>
                            </div>
                            
                            <?php foreach ($agendas as $agenda): ?>
                                <?php 
                                    $jadwalRapat = JadwalRapat::findOne(['id_kegiatan' => $agenda->id]);
                                    $disposisi = \app\models\AgendaDisposisi::findAll(['id_agenda' => $agenda->id]);
                                ?>
                                <div class="agenda-item">
                                    <div class="agenda-time">
                                        <div class="jam"><?= date('H:i', $agenda->tgl_kegiatan) ?></div>
                                        <div class="wib">WIB</div>
                                    </div>
                                    <div class="agenda-content">
                                        <div class="nama-kegiatan"><?= Html::encode($agenda->nama_rapat) ?></div>
                                        <div class="info-row">
                                            <?php if ($jadwalRapat && $jadwalRapat->tempat): ?>
                                                <span class="agenda-badge badge-ruang">
                                                    <i class="fas fa-door-open"></i> <?= Html::encode($jadwalRapat->tempat->nama_tempat) ?>
                                                </span>
                                            <?php elseif ($agenda->tempat): ?>
                                                <span class="agenda-badge" style="background: #6c757d; color: white;">
                                                    <i class="fas fa-map-marker-alt"></i> <?= Html::encode($agenda->tempat) ?>
                                                </span>
                                            <?php endif; ?>
                                            
                                            <?php if ($disposisi): ?>
                                                <?php foreach ($disposisi as $d): ?>
                                                    <span class="agenda-badge badge-disposisi">
                                                        <?= Html::encode($d->disposisis->nama_disposisi) ?>
                                                    </span>
                                                <?php endforeach; ?>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
            
        </div>
        
        <!-- Kolom Kanan: Status Ruang Rapat -->
        <div class="col-lg-5">
            <div class="card dashboard-card">
                <div class="card-header">
                    <span><i class="fas fa-door-open"></i> Status Ruang Rapat Hari Ini</span>
                </div>
                <div class="card-body">
                    <?php foreach ($semuaRuang as $ruang): ?>
                        <?php 
                            $jadwalRuang = $jadwalPerRuang[$ruang->id] ?? [];
                            
                            // Determine status
                            $status = 'tersedia';
                            $statusText = 'Tersedia';
                            
                            foreach ($jadwalRuang as $j) {
                                if ($j->waktu_mulai <= $now && $j->waktu_selesai >= $now) {
                                    $status = 'terpakai';
                                    $statusText = 'Sedang Digunakan';
                                    break;
                                } elseif ($j->waktu_mulai > $now && $j->waktu_mulai <= ($now + 3600)) {
                                    if ($status != 'terpakai') {
                                        $status = 'akan-dipakai';
                                        $statusText = 'Akan Digunakan';
                                    }
                                }
                            }
                        ?>
                        <div class="ruang-card">
                            <div class="ruang-header <?= $status ?>">
                                <span class="nama-ruang">
                                    <i class="fas fa-door-open"></i> <?= Html::encode($ruang->nama_tempat) ?>
                                </span>
                                <span class="status-badge">
                                    <?php if ($status == 'tersedia'): ?>
                                        <i class="fas fa-check-circle"></i>
                                    <?php elseif ($status == 'terpakai'): ?>
                                        <i class="fas fa-times-circle"></i>
                                    <?php else: ?>
                                        <i class="fas fa-clock"></i>
                                    <?php endif; ?>
                                    <?= $statusText ?>
                                </span>
                            </div>
                            <div class="ruang-body">
                                <?php if (empty($jadwalRuang)): ?>
                                    <div class="ruang-empty">
                                        <i class="fas fa-calendar-check"></i>
                                        Tidak ada jadwal hari ini
                                    </div>
                                <?php else: ?>
                                    <?php foreach ($jadwalRuang as $j): ?>
                                        <?php 
                                            $isCurrent = ($j->waktu_mulai <= $now && $j->waktu_selesai >= $now);
                                        ?>
                                        <div class="ruang-jadwal-item <?= $isCurrent ? 'sedang-berlangsung' : '' ?>">
                                            <div class="waktu">
                                                <i class="far fa-clock"></i>
                                                <?= date('H:i', $j->waktu_mulai) ?> - <?= date('H:i', $j->waktu_selesai) ?> WIB
                                                <?php if ($isCurrent): ?>
                                                    <span class="badge badge-warning" style="font-size: 9px;">BERLANGSUNG</span>
                                                <?php endif; ?>
                                            </div>
                                            <div class="nama"><?= Html::encode($j->nama_rapat) ?></div>
                                        </div>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
        
    </div>
    
</div>