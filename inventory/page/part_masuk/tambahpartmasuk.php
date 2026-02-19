  <script>
  	function sum() {
  		var stok = document.getElementById('stok').value;
  		var qty = document.getElementById('qty').value;
  		var result = parseInt(stok) + parseInt(qty);
  		if (!isNaN(result)) {
  			document.getElementById('jumlah').value = result;
  		}
  	}
  </script>

  <?php

	include "../../koneksi.php";
	$no = mysqli_query($koneksi, "select id_transaksi from part_masuk order by id_transaksi desc");
	$idtran = mysqli_fetch_assoc($no);
	$nomer = $idtran['id_transaksi'];

	if ($nomer) {

		$diurutkan = mb_substr($nomer, 17, 1);
	}


	$jumlah = (int) $diurutkan + 1;
	$bulan = date("m");
	$tahun = date("y");
	$hari = date("d");
	if (strlen($jumlah) == 1) {
		$format = "MSK-" . $hari . "-" . $bulan . "-" . $tahun . "-000-" . $jumlah;
	} else if (strlen($jumlah) == 2) {
		$format = "MSK-" . $hari . "-" . $bulan . "-" . $tahun . "-00-" . $jumlah;
	} else {
		$format = "MSK-" . $hari . $bulan . $tahun . $jumlah;
	}



	$tanggal_masuk = date("Y-m-d");


	?>

  <div class="container-fluid">

  	<!-- DataTales Example -->
  	<div class="card shadow mb-4">
  		<div class="card-header py-3">
  			<h6 class="m-0 font-weight-bold text-primary text-center">Tambah Part Masuk</h6>
  		</div>
  		<div class="card-body">
  			<div class="table-responsive">
  				<div class="body">
  					<form method="POST" enctype="multipart/form-data">
  						<div class="input-group mb-3">
  							<div class="input-group-prepend">
  								<span class="input-group-text" id="inputGroup-sizing-default">Id Transaksi</span>
  							</div>
  							<input type="text" class="form-control" name="id_transaksi" id="id_transaksi" value="<?php echo $format; ?>" aria-label="Default" aria-describedby="inputGroup-sizing-default" readonly>
  						</div>

  				</div>
  				<div class="input-group mb-3">
  					<div class="input-group-prepend">
  						<span class="input-group-text" id="inputGroup-sizing-default">Tanggal Masuk</span>
  					</div>
  					<input type="date" name="tanggal_masuk" id="tanggal_masuk" class="form-control" value="<?php echo $tanggal_masuk; ?>" aria-label="Default" aria-describedby="inputGroup-sizing-default" required>
  				</div>




  				<div class="input-group mb-3">
  					<div class="input-group-prepend">
  						<label class="input-group-text" for="inputGroupSelect01">Part</label>
  					</div>
  					<select class="custom-select" name="part" id="cmb_part" required>
  						<option value="">Choose...</option>
  						<?php

							$sql = $koneksi->query("select * from master_part order by kode_part");
							while ($data = $sql->fetch_assoc()) {
								echo "<option value='$data[kode_part].$data[deskripsi].$data[harga].$data[satuan]'>$data[kode_part] | $data[deskripsi] | Rp. $data[harga]</option>";
							}
							?>
  					</select>
  				</div>

  				<div class="tampung"></div>

  				<div class="input-group mb-3">
  					<div class="input-group-prepend">
  						<span class="input-group-text" id="inputGroup-sizing-default">QTY</span>
  					</div>
  					<input type="text" name="qty" id="qty" onkeyup="sum()" class="form-control" aria-label="Default" aria-describedby="inputGroup-sizing-default" required>
  				</div>


  				<div class="input-group mb-3">
  					<div class="input-group-prepend">
  						<span class="input-group-text" id="inputGroup-sizing-default">Total Stock</span>
  					</div>
  					<input type="number" name="jumlah" id="jumlah" class="form-control" aria-label="Default" aria-describedby="inputGroup-sizing-default" readonly>
  				</div>

  				<div class="tampung1"></div>


  				<input type="submit" name="simpan" value="Simpan" class="btn btn-primary">
  				<a href="?page=part_masuk" class="btn btn-primary">Kembali</a>
  				</form>



  				<?php

					if (isset($_POST['simpan'])) {
						$id_transaksi = $_POST['id_transaksi'];
						$tanggal_masuk = $_POST['tanggal_masuk'];

						$part = $_POST['part'];
						$pecah_part = explode(".", $part);
						$kode_part = $pecah_part[0];
						$deskripsi = $pecah_part[1];
						$harga = $pecah_part[2];

						$jumlah = $_POST['qty'];

						$sql = $koneksi->query("insert into part_masuk (id_transaksi, tanggal_masuk, kode_part, deskripsi, harga, qty) values('$id_transaksi','$tanggal_masuk','$kode_part','$deskripsi','$harga','$jumlah')");

						if ($sql) {
					?>
  						<script type="text/javascript">
  							alert("Simpan Data Berhasil");
  							window.location.href = "?page=part_masuk";
  						</script>
  				<?php
						}
					}


					?>