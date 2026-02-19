<?php
$kode_part = $_GET['kode_part'];
$sql2 = $koneksi->query("select * from master_part where kode_part = '$kode_part'");
$tampil = $sql2->fetch_assoc();

$level = $tampil['level'];




?>

<div class="container-fluid">

	<!-- DataTales Example -->
	<div class="card shadow mb-4">
		<div class="card-header py-3">
			<h6 class="m-0 font-weight-bold text-primary text-center">Ubah Master Part</h6>
		</div>
		<div class="card-body">
			<div class="table-responsive">


				<div class="body">

					<form method="POST" enctype="multipart/form-data">

						<div class="input-group mb-3">
							<div class="input-group-prepend">
								<span class="input-group-text" id="inputGroup-sizing-default">Kode Part</span>
							</div>
							<input type="text" class="form-control" name="kode_part" id="kode_part" aria-label="Default" aria-describedby="inputGroup-sizing-default" value="<?php echo $tampil['kode_part']; ?>" readonly>
						</div>

						<div class="input-group mb-3">
							<div class="input-group-prepend">
								<span class="input-group-text" id="inputGroup-sizing-default">No Rak</span>
							</div>
							<input type="text" class="form-control" name="no_rak" id="no_rak" aria-label="Default" aria-describedby="inputGroup-sizing-default" value="<?php echo $tampil['no_rak']; ?>" readonly>
						</div>

						<div class="input-group mb-3">
							<div class="input-group-prepend">
								<span class="input-group-text" id="inputGroup-sizing-default">Deskripsi</span>
							</div>
							<input type="text" class="form-control" name="deskripsi" id="deskripsi" aria-label="Default" aria-describedby="inputGroup-sizing-default" value="<?php echo $tampil['deskripsi']; ?>">
						</div>

						<div class="input-group mb-3">
							<div class="input-group-prepend">
								<span class="input-group-text" id="inputGroup-sizing-default">QTY</span>
							</div>
							<input type="number" name="qty" id="qty" class="form-control" value="<?php echo $tampil['qty']; ?>" aria-label="Default" aria-describedby="inputGroup-sizing-default">
						</div>

						<div class="input-group mb-3">
							<div class="input-group-prepend">
								<label class="input-group-text" for="inputGroupSelect01">Kategori</label>
							</div>
							<select class="custom-select" name="kategori" required>
								<option value="">Choose...</option>
								<?php

								$sql = $koneksi->query("select * from kategori order by id_kategori");
								while ($data = $sql->fetch_assoc()) {
									echo "<option value='$data[id_kategori].$data[kategori]'>$data[kategori]</option>";
								}
								?>
							</select>
						</div>



						<div class="input-group mb-3">
							<div class="input-group-prepend">
								<label class="input-group-text" for="inputGroupSelect01">Satuan</label>
							</div>
							<select class="custom-select" name="satuan" required>
								<option value="">Choose...</option>
								<?php

								$sql = $koneksi->query("select * from satuan order by id_satuan");
								while ($data = $sql->fetch_assoc()) {
									echo "<option value='$data[id_satuan].$data[satuan]'>$data[satuan]</option>";
								}
								?>

							</select>
						</div>

						<div class="input-group mb-3">
							<div class="input-group-prepend">
								<span class="input-group-text" id="inputGroup-sizing-default">Harga</span>
							</div>
							<input type="number" name="harga" id="harga" class="form-control" aria-label="Default" aria-describedby="inputGroup-sizing-default" value="<?php echo $tampil['harga'] ?>">
						</div>




						<input type="submit" name="simpan" value="Simpan" class="btn btn-primary">
						<a href="?page=master_part" class="btn btn-primary">Kembali</a>
					</form>



					<?php

					if (isset($_POST['simpan'])) {

						$kode_part = $_POST['kode_part'];
						$no_rak = $_POST['no_rak'];
						$deskripsi = $_POST['deskripsi'];
						$qty = $_POST['qty'];
						$kategori = $_POST['kategori'];
						$pecah_kategori = explode(".", $kategori);
						$id_kategori = $pecah_kategori[0];
						$kategori = $pecah_kategori[1];
						$satuan = $_POST['satuan'];
						$pecah_satuan = explode(".", $satuan);
						$id_satuan = $pecah_satuan[0];
						$satuan = $pecah_satuan[1];
						$harga = $_POST['harga'];

						$sql = $koneksi->query("update master_part set kode_part='$kode_part', no_rak='$no_rak', deskripsi='$deskripsi', qty='$qty', kategori='$kategori', satuan='$satuan', harga='$harga', id_kategori='$id_kategori',id_satuan='$id_satuan' where kode_part='$kode_part'");

						if ($sql) {
					?>

							<script type="text/javascript">
								alert("Data Berhasil Diubah");
								window.location.href = "?page=master_part";
							</script>

					<?php
						}
					}
					?>