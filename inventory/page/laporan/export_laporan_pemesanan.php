<?php 
include "../../koneksi.php";
if(isset($_POST['submit'])){	
?>
	<?php





	header("Content-type: application/vnd-ms-excel");
	header("Content-Disposition: attachment; filename=Laporan_Pemesanan (" . date('d-m-Y') . ").xls");

	$bln = $_POST['bln'];
	$thn = $_POST['thn'];

	?>

	<body>
		<center>
			<h2>Laporan Pemesanan</h2>
			<hr>
			<center>

			<h5>Bulan : <?php echo $bln;?> </h5>
			<h5>Tahun : <?php echo $thn;?></h5>

		</center>
		<table border="1">
			<tr>
			<th>No</th>
        <th>Id Transaksi</th>
        <th>Nama Pemesan</th>
        <th>Tanggal Masuk</th>
        <th>Kode Part</th>
        <th>Deskripsi</th>
        <th>Harga</th>
        <th>QTY</th>
        <th>Status</th> 

			</tr>


			<?php

			$no = 1;
			$sql = $koneksi->query("select * from pemesanan where MONTH(tanggal_masuk) = '$bln' and YEAR(tanggal_masuk) = '$thn'");
			while ($data = $sql->fetch_assoc()) {

			?>

				<tr>
				<td><?= $no++; ?></td>
            <td><?= $data['id_transaksi'] ?></td>
             <td><?= $data['nama_pemesan'] ?></td>
        <td><?= $data['tanggal_masuk'] ?></td>
            <td><?= $data['kode_part'] ?></td>
            <td><?= $data['deskripsi'] ?></td>
            <td><?= $data['harga'] ?></td>
            <td><?= $data['qty'] ?></td>
            <td><?= $data['status'] ?></td>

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
                <th>Nama Pemesan</th>
                <th>Tanggal Masuk</th>
                <th>Kode Part</th>
                <th>Deskripsi</th>
                <th>Harga</th>
                <th>QTY</th>
                <th>Status</th> 

				</tr>
			</thead>
			<tbody>


				<?php
				$no = 1;
				$sql = $koneksi->query("select * from pemesanan where YEAR(tanggal_masuk) = '$thn'");
				while ($data = $sql->fetch_assoc()) {

				?>


					<tr>
					<td><?= $no++; ?></td>
                                  <td><?= $data['id_transaksi'] ?></td>
                                  <td><?= $data['nama_pemesan'] ?></td>
                                  <td><?= $data['tanggal_masuk'] ?></td>
                                  <td><?= $data['kode_part'] ?></td>
                                  <td><?= $data['deskripsi'] ?></td>
                                  <td><?= $data['harga'] ?></td>
                                  <td><?= $data['qty'] ?></td>
                                  <td><?= $data['status'] ?></td>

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
                <th>Nama Pemesan</th>
                <th>Tanggal Masuk</th>
                <th>Kode Part</th>
                <th>Deskripsi</th>
                <th>Harga</th>
                <th>QTY</th>
                <th>Status</th> 

				</tr>
			</thead>
			<tbody>


				<?php
				$no = 1;
				$sql = $koneksi->query("select * from pemesanan where MONTH(tanggal_masuk) = '$bln' and YEAR(tanggal_masuk) = '$thn'");
				while ($data = $sql->fetch_assoc()) {

				?>

					<tr>
					<td><?= $no++; ?></td>
            <td><?= $data['id_transaksi'] ?></td>
             <td><?= $data['nama_pemesan'] ?></td>
        <td><?= $data['tanggal_masuk'] ?></td>
            <td><?= $data['kode_part'] ?></td>
            <td><?= $data['deskripsi'] ?></td>
            <td><?= $data['harga'] ?></td>
            <td><?= $data['qty'] ?></td>
            <td><?= $data['status'] ?></td>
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