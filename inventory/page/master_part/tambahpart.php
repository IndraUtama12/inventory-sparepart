<?php









?>





<div class="container-fluid">

	<!-- DataTales Example -->
	<div class="card shadow mb-4">
		<div class="card-header py-3">
			<h6 class="m-0 font-weight-bold text-primary text-center">Tambah Master Part</h6>
		</div>
		<div class="card-body">
			<div class="table-responsive">


				<div class="body">

					<form method="POST" enctype="multipart/form-data">

						<div class="input-group mb-3">
							<div class="input-group-prepend">
								<span class="input-group-text" id="inputGroup-sizing-default">Kode Part</span>
							</div>
							<input type="text" class="form-control" name="kode_part" id="kode_part" aria-label="Default" aria-describedby="inputGroup-sizing-default" required>
						</div>

						<div class="input-group mb-3">
							<div class="input-group-prepend">
								<span class="input-group-text" id="inputGroup-sizing-default">No Rak</span>
							</div>
							<input type="text" class="form-control" name="no_rak" id="no_rak" aria-label="Default" aria-describedby="inputGroup-sizing-default" required>
						</div>

						<div class="input-group mb-3">
							<div class="input-group-prepend">
								<span class="input-group-text" id="inputGroup-sizing-default">Deskripsi</span>
							</div>
							<input type="text" class="form-control" name="deskripsi" id="deskripsi" aria-label="Default" aria-describedby="inputGroup-sizing-default" required>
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
								<span class="input-group-text" id="inputGroup-sizing-default">QTY</span>
							</div>
							<input type="number" name="qty" id="qty" class="form-control" aria-label="Default" aria-describedby="inputGroup-sizing-default" required>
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
							<input type="number" name="harga" id="harga" class="form-control" aria-label="Default" aria-describedby="inputGroup-sizing-default" required>
						</div>

						<input type="submit" name="simpan" value="Simpan" class="btn btn-primary">
						<a href="?page=master_part	" class="btn btn-primary">Kembali</a>

					</form>



					<?php

					if (isset($_POST['simpan'])) {

						$kode_part = $_POST['kode_part'];
						$deskripsi = $_POST['deskripsi'];
						$no_rak = $_POST['no_rak'];
						$kategori = $_POST['kategori'];
						$pecah_kategori = explode(".", $kategori);
						$id_kategori = $pecah_kategori[0];
						$kategori = $pecah_kategori[1];
						$qty = $_POST['qty'];
						$satuan = $_POST['satuan'];
						$pecah_satuan = explode(".", $satuan);
						$id_satuan = $pecah_satuan[0];
						$satuan = $pecah_satuan[1];
						$harga = $_POST['harga'];

						$sql = $koneksi->query("insert into master_part (kode_part, no_rak, deskripsi, kategori, qty, satuan, harga,id_kategori,id_satuan ) values('$kode_part','$no_rak','$deskripsi','$kategori','$qty','$satuan','$harga','$id_kategori','$id_satuan')");

						if ($sql) {
					?>

							<script>
								alert("Data Berhasil Disimpan");
								window.location.href = "?page=master_part";
							</script>

					<?php
						}
					}


					?>