<?php 
include "../../koneksi.php";
if(isset($_POST['submit'])){	
?>
	<?php





	header("Content-type: application/vnd-ms-excel");
	header("Content-Disposition: attachment; filename=Laporan_Part_Keluar (" . date('d-m-Y') . ").xls");

	$bln = $_POST['bln'];
	$thn = $_POST['thn'];

	?>

	<body>
		<center>
			<h2>Laporan Part Keluar</h2>
			<hr>
			<center>

			<h5>Bulan : <?php echo $bln;?> </h5>
			<h5>Tahun : <?php echo $thn;?></h5>

		</center>
		<table border="1">
			<tr>
				<th>No</th>
				<th>Id Transaksi</th>
				<th>Nama Pengirim</th>
				<th>Tanggal Keluar</th>
				<th>Kode Part</th>
				<th>Deskripsi</th>
				<th>QTY</th>

			</tr>


			<?php

			$no = 1;
			$sql = $koneksi->query("select * from part_keluar where MONTH(tanggal_keluar) = '$bln' and YEAR(tanggal_keluar) = '$thn'");
			while ($data = $sql->fetch_assoc()) {

			?>

				<tr>
					<td><?php echo $no++; ?></td>
					<td><?php echo $data['id_transaksi'] ?></td>
					<td><?php echo $data['nama_pengirim'] ?></td>
					<td><?php echo $data['tanggal_keluar'] ?></td>
					<td><?php echo $data['kode_part'] ?></td>
					<td><?php echo $data['deskripsi'] ?></td>
					<td><?php echo $data['qty'] ?></td>

				</tr>
			<?php } ?>
		</table>
	</body>

<?php
}
?>

<?php




$bln = $_POST['bln'];
$thn = $_POST['thn'];
?>

<?php
if ($bln == 'all') {
?>
	<div class="table-responsive">

		<table class="display table table-bordered" id="transaksi">

			<thead>
				<tr>
					<th>No</th>
					<th>Id Transaksi</th>
					<th>Nama Pengirim</th>
					<th>Tanggal Keluar</th>
					<th>Kode Part</th>
					<th>Deskripsi</th>
					<th>QTY</th>

				</tr>
			</thead>
			<tbody>


				<?php
				$no = 1;
				$sql = $koneksi->query("select * from part_keluar where YEAR(tanggal_keluar) = '$thn'");
				while ($data = $sql->fetch_assoc()) {

				?>


					<tr>
						<td><?php echo $no++; ?></td>
						<td><?php echo $data['id_transaksi'] ?></td>
						<td><?php echo $data['nama_pengirim'] ?></td>
						<td><?php echo $data['tanggal_keluar'] ?></td>
						<td><?php echo $data['kode_part'] ?></td>
						<td><?php echo $data['deskripsi'] ?></td>
						<td><?php echo $data['qty'] ?></td>

					</tr>
				<?php
				}
				?>

			</tbody>
		</table>
	</div>


<?php
} else { ?>
	<div class="table-responsive">

		<table class="display table table-bordered" id="transaksi">

			<thead>
				<tr>
					<th>No</th>
					<th>Id Transaksi</th>
					<th>Nama Pengirim</th>
					<th>Tanggal Keluar</th>
					<th>Kode Part</th>
					<th>Deskripsi</th>
					<th>QTY</th>

				</tr>
			</thead>
			<tbody>


				<?php
				$no = 1;
				$sql = $koneksi->query("select * from part_keluar where MONTH(tanggal_keluar) = '$bln' and YEAR(tanggal_keluar) = '$thn'");
				while ($data = $sql->fetch_assoc()) {

				?>

					<tr>
						<td><?php echo $no++; ?></td>
						<td><?php echo $data['id_transaksi'] ?></td>
						<td><?php echo $data['nama_pengirim'] ?></td>
						<td><?php echo $data['tanggal_keluar'] ?></td>
						<td><?php echo $data['kode_part'] ?></td>
						<td><?php echo $data['deskripsi'] ?></td>
						<td><?php echo $data['qty'] ?></td>

					</tr>
				<?php
				}
				?>
			</tbody>
		</table>
	</div>

<?php

}

?>