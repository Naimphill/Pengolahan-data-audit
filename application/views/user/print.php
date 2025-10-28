<!DOCTYPE html>
<html>
<head>
	<title>Laporan Audit</title>

	<style>
		.border{
			border: 1px solid black;
			border-collapse: collapse;
		}
	</style>
</head>
<body>
	<h1 align="center">Laporan Audit</h1><hr>
	<?php $o=1; 
		foreach ($indikator as $key) {
			if ($o==2) break;
			if ($key->id_aktivitas==$akt) {

			$nmaudit= $key->id_audit;
			$nmdomain = $key->id_domain;
			$nmtahapan = $key->id_tahapan;
			$nmaktivitas = $key->id_aktivitas;
			$o++;
			}
		}

		$p=1;
		foreach ($kat as $key) {
			if ($p==2) break;
			if ($key->id_audit == $nmaudit) {
				$nmaudit = $key->nama_audit;
				$p++;
			}
		}
		$q=1;
		foreach ($domain as $key) {
			if ($q==2) break;
			if ($key->id_domain == $nmdomain) {
				$nmdomain = $key->domain." - ".$key->nama_domain;
				$q++;
			}
		}

		$r=1;
		foreach ($tahapan as $key) {
			if ($r==2) break;
			if ($key->id_tahapan == $nmtahapan) {
				$nmtahapan = $key->tahapan." - ".$key->nama_tahapan;
				$r++;
			}
		}
		$s=1;
		foreach ($aktiv as $key) {
			if ($s==2) break;
			if ($key->id_aktivitas == $nmaktivitas) {
				$nmaktivitas = $key->aktivitas." - ".$key->nama_aktivitas;
				$s++;
			}
		}

	?>

	<table>
		<tr>
			<td>Nama</td>
			<td>:</td>
			<td><?php echo $this->session->userdata('nama_lengkap'); ?></td>
		</tr>
		<tr>
			<td>Audit</td>
			<td>:</td>
			<td><?php echo $nmaudit; ?></td>
		</tr>
		<tr>
			<td>Domain</td>
			<td>:</td>
			<td><?php echo $nmdomain; ?></td>
		</tr>
		<tr>
			<td>Tahapan</td>
			<td>:</td>
			<td><?php echo $nmtahapan; ?></td>
		</tr>
		<tr>
			<td>Aktivitas</td>
			<td>:</td>
			<td><?php echo $nmaktivitas; ?></td>
		</tr>
	</table><hr>

<table class="border">
		<tr class="border">
	        <th class="border">No</th>
	        <th class="border">Indikator</th>
	        <th class="border">Pertanyaan</th>
	        <th class="border">Jawaban</th>
	        <th class="border">Status</th>
	        <th class="border">Keterangan</th>
		</tr>
		<?php
			$no=1; 
			$id_user = $this->session->userdata('id_user');
			foreach ($file as $key) { 
				if ($key->id_user == $id_user) { ?>
		<tr class="border">
			<td class="border"><?php echo $no++; ?></td>
			<td class="border"><?php echo "Indikator-".$key->id_indikator; ?></td>
			<td class="border"><?php echo $key->nama_indikator; ?></td>
			<td class="border"><?php echo $key->jawaban; ?></td>
			<td class="border"><?php echo $key->status; ?></td>
			<td class="border"><?php echo $key->ket; ?></td>
		</tr>
	<?php  } } ?>
</table>
	<script type="text/javascript">
		var css = '@page { size: landscape; }',
	    head = document.head || document.getElementsByTagName('head')[0],
	    style = document.createElement('style');

		style.type = 'text/css';
		style.media = 'print';

		if (style.styleSheet){
		  style.styleSheet.cssText = css;
		} else {
		  style.appendChild(document.createTextNode(css));
		}

		head.appendChild(style);

		window.print();
	</script>
</body></html>