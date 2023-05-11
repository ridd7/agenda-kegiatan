<p style="text-align:center; font-weight:bold;font-size:150%;">Agenda Kegiatan Bappeda <br>
<div class="table-responsive">
	<table style="font-size: 10px; border-collapse: collapse; width:100%; table-layout:fixed; overflow-wrap: break-word;" cellspacing="0" cellpadding="2">
		<thead class="thead-light">
			<tr>
				<th style="border:.5pt solid #000;text-align: center;vertical-align: middle;height:70px; background-color:#00FFFF" >No</th>
				<th style="border:.5pt solid #000;text-align: center;vertical-align: middle;background-color:#00FFFF">Nama Rapat</th>
				<th style="border:.5pt solid #000;text-align: center;vertical-align: middle;background-color:#00FFFF" >Waktu</th>
				<th style="border:.5pt solid #000;text-align: center;vertical-align: middle;background-color:#00FFFF">Tempat Acara</th>
				<th style="border:.5pt solid #000;text-align: center;vertical-align: middle;background-color:#00FFFF">Asal Surat</th>
				<th style="border:.5pt solid #000;text-align: center;vertical-align: middle;background-color:#00FFFF">Disposisi</th>
				<th style="border:.5pt solid #000;text-align: center;vertical-align: middle;background-color:#00FFFF">Catatan </th>

			</tr>
			<tr>
				<th style="border:.5pt solid #000;text-align: center;font-style: italic;background-color:#FFFF00;">1</th>
				<th style="border:.5pt solid #000;text-align: center;font-style: italic;background-color:#FFFF00;">2</th>
				<th style="border:.5pt solid #000;text-align: center;font-style: italic;background-color:#FFFF00;">3</th>
				<th style="border:.5pt solid #000;text-align: center;font-style: italic;background-color:#FFFF00;">4</th>
				<th style="border:.5pt solid #000;text-align: center;font-style: italic;background-color:#FFFF00;">5</th>
				<th style="border:.5pt solid #000;text-align: center;font-style: italic;background-color:#FFFF00;">6</th>
				<th style="border:.5pt solid #000;text-align: center;font-style: italic;background-color:#FFFF00;">7</th>

			</tr>
		</thead>
        <tbody>
            <?php
            $no = 1;
            foreach($data_agenda as $key => $value){

                ?>
                <tr>
                    <td style="border:.5pt solid #000;text-align: center;vertical-align: middle;"><?= $no?></td>
                    <td style="border:.5pt solid #000;text-align: center;vertical-align: middle;"><?= $value->nama_rapat?></td>
                    <td style="border:.5pt solid #000;text-align: center;vertical-align: middle;"><?= date('H:i',$value->tgl_kegiatan) ?></td>
                    <td style="border:.5pt solid #000;text-align: center;vertical-align: middle;"><?= $value->tempat?></td>
                    <td style="border:.5pt solid #000;text-align: center;vertical-align: middle;"><?= $value->asal_surat?></td>
                    <td style="border:.5pt solid #000;text-align: center;vertical-align: middle;">Ali</td>
                    <td style="border:.5pt solid #000;text-align: center;vertical-align: middle;"><?= $value->catatan?></td>


                </tr>
                <?php
                $no++;
            }
            ?>



    
        </tbody>
	</table>
</div>
<br>