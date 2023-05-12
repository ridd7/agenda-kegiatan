<?php

use app\models\AgendaDisposisi;

?>
<style>
	td {

		padding: 5px;
		text-align: left;
	}
</style>

<p style="text-align:center; font-weight:bold;font-size:150%;">Agenda Kegiatan Badan Perencanaan Pembangunan Daerah<br>
	Kota Medan<br>---------------------------------------------------------------------------------------</p>
<p style="text-align:center; font-weight:bold;font-size:16px;">Tanggal <?= $tanggal ?><br>

<div class=" table-responsive">
	<table class="styled-table" cellspacing="0" cellpadding="2">
		<thead class="thead-light">
			<tr>
				<th style="border:.2pt solid #000;text-align: left;color:#FFFFFF;vertical-align: middle;height:60px; ;color:white;background-color: #009879;">
					No</th>
				<th style="border:.2pt solid #000;text-align: center;color:#FFFFFF;vertical-align: middle;;color:white;;width:32%;background-color: #009879;">
					Nama Rapat</th>
				<th style="border:.2pt solid #000;text-align: center;color:#FFFFFF;vertical-align: middle;;color:white;;width:6%;background-color: #009879;">
					Waktu</th>
				<th style="border:.2pt solid #000;text-align: center;color:#FFFFFF;vertical-align: middle;;color:white;background-color: #009879;">
					Tempat Acara</th>
				<th style="border:.2pt solid #000;text-align: center;color:#FFFFFF;vertical-align: middle;;color:white;background-color: #009879;">
					Asal Surat</th>
				<th style="border:.2pt solid #000;text-align: center;color:#FFFFFF;vertical-align: middle;;color:white;background-color: #009879;">
					Disposisi</th>
				<th style="border:.2pt solid #000;text-align: center;color:#FFFFFF;vertical-align: middle;;color:white;background-color: #009879;">
					Catatan </th>

			</tr>
			<tr>
				<th style="border:.2pt solid #000;text-align: center;color:#FFFFFF;font-style: italic;background-color: #009879;">
					1
				</th>
				<th style="border:.2pt solid #000;color:#FFFFFF;text-align: center;font-style: italic;background-color: #009879;">
					2
				</th>
				<th style="border:.2pt solid #000;color:#FFFFFF;text-align: center;font-style: italic;background-color: #009879;">
					3
				</th>
				<th style="border:.2pt solid #000;color:#FFFFFF;text-align: center;font-style: italic;background-color: #009879;">
					4
				</th>
				<th style="border:.2pt solid #000;color:#FFFFFF;text-align: center;font-style: italic;background-color: #009879;">
					5
				</th>
				<th style="border:.2pt solid #000;color:#FFFFFF;text-align: center;font-style: italic;background-color: #009879;">
					6
				</th>
				<th style="border:.2pt  solid #000;color:#FFFFFF;text-align: center;font-style: italic;background-color: #009879;">
					7
				</th>

			</tr>
		</thead>
		<tbody>
			<?php
			$no = 1;
			foreach ($data_agenda as $key => $value) {
				if (($no % 2) != 0) {
					$color = "background-color:#D8D8D8";
				} else {
					$color = "";
				}
			?>
				<tr>
					<td style="border:.2pt solid #000;text-align: left;vertical-align: middle;height:60px;<?= $color ?>">
						<?= $no ?>
					</td>
					<td style="border:.2pt solid #000;text-align: left;vertical-align: middle;<?= $color ?>">
						<?= $value->nama_rapat ?>
					</td>
					<td style="border:.2pt solid #000;text-align: left;vertical-align: middle;<?= $color ?>">
						<?= date('H:i', $value->tgl_kegiatan) . ' WIB' ?>
					</td>
					<td style="border:.2pt solid #000;text-align: left;vertical-align: middle;<?= $color ?>">
						<?= $value->tempat ?>
					</td>
					<td style="border-bottom: 1px solid black;border:.2pt solid #000;text-align: left;vertical-align: middle;<?= $color ?>">
						<?= $value->asal_surat ?>
					</td>
					<td style="border:.2pt solid #000;text-align: left;vertical-align: middle;<?= $color ?>">
						<?php
						$no_disposisi = 1;
						$data_disposisi = AgendaDisposisi::find()->where(['id_agenda' => $value->id])->all();
						foreach ($value->disposisi as $disposisi) {

						?>

							<span>• </span><span class="list-item" style="margin-left: 10px;"><?= $disposisi->disposisis->nama_disposisi ?></span><br><br>


						<?php
							$no_disposisi++;
						}

						?>
					</td>
					<td style="border:.2pt solid #000;text-align: left;vertical-align: middle;<?= $color ?>">
						<?= $value->catatan ?>
					</td>


				</tr>
			<?php
				$no++;
			}
			?>
		</tbody>
	</table>
</div>
<br>