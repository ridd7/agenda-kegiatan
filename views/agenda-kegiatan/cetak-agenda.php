<?php

use app\models\AgendaDisposisi;

?>
<style>
	.list-outside {
		list-style-type: decimal;
		margin-left: 30px;
		padding-left: 0;
	}
</style>

<p style="text-align:center; font-weight:bold;font-size:150%;">Agenda Kegiatan Badan Perencanaan Pembangunan Daerah<br>
	Kota Medan</p>
<p style="text-align:left; font-weight:bold;font-size:11px;"><?= $tanggal ?><br>
<div class=" table-responsive">
	<table style="font-size: 12px; border-collapse: collapse; width:100%; table-layout:fixed; overflow-wrap: break-word;" cellspacing="0" cellpadding="2">
		<thead class="thead-light">
			<tr>
				<th style="border:.5pt solid #000;text-align: left;vertical-align: middle;height:60px; background-color:#E86A33">
					No</th>
				<th style="border:.5pt solid #000;text-align: center;vertical-align: middle;background-color:#E86A33;width:32%;">
					Nama Rapat</th>
				<th style="border:.5pt solid #000;text-align: center;vertical-align: middle;background-color:#E86A33;width:6%;">
					Waktu</th>
				<th style="border:.5pt solid #000;text-align: center;vertical-align: middle;background-color:#E86A33">
					Tempat Acara</th>
				<th style="border:.5pt solid #000;text-align: center;vertical-align: middle;background-color:#E86A33">
					Asal Surat</th>
				<th style="border:.5pt solid #000;text-align: center;vertical-align: middle;background-color:#E86A33;">
					Disposisi</th>
				<th style="border:.5pt solid #000;text-align: center;vertical-align: middle;background-color:#E86A33">
					Catatan </th>

			</tr>
			<tr>
				<th style="border:.5pt solid #000;text-align: center;color:#FFFFFF;font-style: italic;background-color:#146C94;">
					1
				</th>
				<th style="border:.5pt solid #000;color:#FFFFFF;text-align: center;font-style: italic;background-color:#146C94;">
					2
				</th>
				<th style="border:.5pt solid #000;color:#FFFFFF;text-align: center;font-style: italic;background-color:#146C94;">
					3
				</th>
				<th style="border:.5pt solid #000;color:#FFFFFF;text-align: center;font-style: italic;background-color:#146C94;">
					4
				</th>
				<th style="border:.5pt solid #000;color:#FFFFFF;text-align: center;font-style: italic;background-color:#146C94;">
					5
				</th>
				<th style="border:.5pt solid #000;color:#FFFFFF;text-align: center;font-style: italic;background-color:#146C94;">
					6
				</th>
				<th style="border:.5pt solid #000;color:#FFFFFF;text-align: center;font-style: italic;background-color:#146C94;">
					7
				</th>

			</tr>
		</thead>
		<tbody>
			<?php
			$no = 1;
			foreach ($data_agenda as $key => $value) {

			?>
				<tr>
					<td style="border:.5pt solid #000;text-align: left;vertical-align: middle;height:60px;">
						<?= $no ?>
					</td>
					<td style="border:.5pt solid #000;text-align: left;vertical-align: middle;">
						<?= $value->nama_rapat ?>
					</td>
					<td style="border:.5pt solid #000;text-align: left;vertical-align: middle;">
						<?= date('H:i', $value->tgl_kegiatan) . ' WIB' ?>
					</td>
					<td style="border:.5pt solid #000;text-align: left;vertical-align: middle;">
						<?= $value->tempat ?>
					</td>
					<td style="border-bottom: 1px solid black;border:.5pt solid #000;text-align: left;vertical-align: middle;">
						<?= $value->asal_surat ?>
					</td>
					<td style="border:.5pt solid #000;text-align: left;vertical-align: middle;">
						<?php
						$no_disposisi = 1;
						$data_disposisi = AgendaDisposisi::find()->where(['id_agenda' => $value->id])->all();
						foreach ($value->disposisi as $disposisi) {

						?>
							<ul class="list-outside">
								<li style="text-indent: -20px;">
									<?= $disposisi->disposisis->nama_disposisi ?>
								</li>
							</ul>

						<?php
							$no_disposisi++;
						}

						?>

					</td>
					<td style="border:.5pt solid #000;text-align: left;vertical-align: middle;">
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