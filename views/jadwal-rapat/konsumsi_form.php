<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use kartik\select2\Select2;
use yii\helpers\ArrayHelper;
use app\models\PegawaiBidang;

/** @var yii\web\View $this */
/** @var app\models\JadwalRapat $model */
/** @var array $konsumsi */

// --- Setup harga tetap ---
$menuHarga = [
    'Nasi Kotak' => 35000,
    'Kue Kotak'  => 17000,
];

// --- Preload pilihan lama ---
$selected = [
    'Nasi Kotak' => false,
    'Kue Kotak'  => false,
];
$sumberDanaLama = '';

if (!empty($konsumsi)) {
    foreach ($konsumsi as $k) {
        if (isset($selected[$k->nama_makanan])) {
            $selected[$k->nama_makanan] = true;
            // ambil satu aja, karena sumber dana global (seragam)
            $sumberDanaLama = $k->sumber_dana ?: $sumberDanaLama;
        }
    }
}

// jumlah peserta dari model (dipakai untuk hitung total)
$jumlahPeserta = (int)($model->jumlah_peserta ?? 0);

// helper format rupiah server-side
$fmt = fn($n) => number_format($n, 0, ',', '.');

?>

<div class="konsumsi-form">
<?php $form = ActiveForm::begin([
    'id' => 'konsumsi-form',
    'action' => ['jadwal-rapat/konsumsi', 'id' => $model->id],
    'method' => 'post',
]); ?>

    <div class="konsumsi-section" style="background:#fff;border-radius:8px;padding:20px">
        <!-- Sumber Dana -->
        <div class="form-group">
            <label style="font-weight:600;color:#285430;display:flex;align-items:center;gap:8px">
                <i class="fas fa-wallet"></i> Sumber Anggaran
            </label>
            <?= Select2::widget([
                'name' => 'sumber_dana_global',
                'data' => ArrayHelper::map(
                    PegawaiBidang::find()->all(),
                    'nama_bidang',
                    fn($m) => 'Anggaran ' . $m['nama_bidang']
                ),
                'options' => [
                    'placeholder' => 'Pilih Sumber Anggaran',
                    'id' => 'sumber-dana-global',
                    'value' => $sumberDanaLama,
                ],
                'pluginOptions' => ['allowClear' => true],
            ]); ?>
        </div>

        <hr>

        <!-- Pilihan Konsumsi (checkbox) -->
        <label style="font-weight:600;color:#285430;display:flex;align-items:center;gap:8px;margin-bottom:10px">
            <i class="fas fa-utensils"></i> Pilihan Konsumsi
        </label>

        <div class="form-group" id="pilihan-konsumsi" data-peserta="<?= $jumlahPeserta ?>">
            <?php foreach ($menuHarga as $nama => $harga): ?>
                <div class="form-check mb-2" style="background:#f8f9fa;border:1px solid #dee2e6;border-radius:6px;padding:12px">
                    <input
                        type="checkbox"
                        class="form-check-input makanan-checkbox"
                        id="check-<?= md5($nama) ?>"
                        data-nama="<?= Html::encode($nama) ?>"
                        data-harga="<?= (int)$harga ?>"
                        <?= $selected[$nama] ? 'checked' : '' ?>
                    >
                    <label class="form-check-label" for="check-<?= md5($nama) ?>">
                        <?= Html::encode($nama) ?> — <b>Rp <?= $fmt($harga) ?></b>
                    </label>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Payload tersembunyi agar kompatibel dengan actionKonsumsi() lama -->
        <div id="payload-hidden" style="display:none"></div>

        <!-- Total -->
        <div id="total-wrapper" style="display:none;background:linear-gradient(135deg,#557153 0%,#285430 100%);color:#fff;border-radius:8px;padding:14px 18px;margin-top:16px;display:flex;justify-content:space-between;align-items:center">
            <div style="font-size:15px;font-weight:600">
                <i class="fas fa-calculator"></i>
                Total Estimasi Biaya (<span id="lbl-peserta"><?= $jumlahPeserta ?></span> Peserta):
            </div>
            <div id="total-amount" style="font-size:22px;font-weight:700">Rp 0</div>
        </div>
    </div>

<?php ActiveForm::end(); ?>
</div>

<?php
// siapkan data awal untuk JS (preselected + sumber dana lama)
$pre = [
    'selected' => $selected,
    'sumberDana' => $sumberDanaLama,
    'harga' => $menuHarga,
    'peserta' => $jumlahPeserta,
];
$preJson = json_encode($pre);
$js = <<<JS
(function(){
  'use strict';

  const pre = $preJson;

  const \$wrap = $('#pilihan-konsumsi');
  const \$payload = $('#payload-hidden');
  const \$sumber = $('#sumber-dana-global');
  const \$totalWrap = $('#total-wrapper');
  const \$totalAmount = $('#total-amount');

  function rupiah(n){
    const s = (n||0).toString();
    return s.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
  }

  // rebuild payload hidden agar kirim:
  // makanan[]  (string)
  // harga[]    (int)
  // sumber_dana[] (string)
  function rebuildPayload(){
    \$payload.empty();
    const sumber = \$sumber.val() || '';
    // setiap item tercentang -> push trio input
    $('.makanan-checkbox:checked').each(function(){
      const nama  = $(this).data('nama');
      const harga = parseInt($(this).data('harga')) || 0;

      \$payload.append($('<input>', {type:'hidden', name:'makanan[]', value:nama}));
      \$payload.append($('<input>', {type:'hidden', name:'harga[]', value: harga}));
      \$payload.append($('<input>', {type:'hidden', name:'sumber_dana[]', value: sumber}));
    });
  }

  function hitungTotal(){
    const peserta = parseInt(\$wrap.data('peserta')) || 0;
    let subtotal = 0;
    $('.makanan-checkbox:checked').each(function(){
      subtotal += parseInt($(this).data('harga')) || 0;
    });
    const total = subtotal * (peserta > 0 ? peserta : 0);
    if (total > 0){
      \$totalWrap.show();
      \$totalAmount.text('Rp ' + rupiah(total));
    }else{
      \$totalWrap.hide();
    }
  }

  // Event: perubahan checkbox
  $(document).on('change', '.makanan-checkbox', function(){
    rebuildPayload();
    hitungTotal();
  });

  // Event: sumber dana berubah -> update payload
  \$sumber.on('change', function(){
    rebuildPayload();
  });

  // INIT: set kondisi awal (preselected)
  // paksa rebuild + total awal
  rebuildPayload();
  hitungTotal();

})();
JS;
$this->registerJs($js);
?>
