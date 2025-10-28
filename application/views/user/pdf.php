<!DOCTYPE html>
<html><head>
	<title></title>
</head><body>
	<table>
		<tr>
	        <th>No</th>
	        <th>Indikator</th>
	        <th>Jawaban</th>
	        <th>Tanggal</th>
	        <th>Status</th>
		</tr>
		<?php
			$no=1; 
			foreach ($file as $val) { ?>
		<tr>
			<td><?php echo $no++; ?></td>
			<td><?php echo $val->nama_indikator; ?></td>
			<td><?php echo $val->jawaban; ?></td>
			<td><?php echo $val->tgl_laporan; ?></td>
			<td><?php echo $val->status; ?></td>
		</tr>
	<?php } ?>
	</table>
</body></html>