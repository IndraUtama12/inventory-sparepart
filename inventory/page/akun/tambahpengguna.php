  <div class="container-fluid">

  	<!-- DataTales Example -->
  	<div class="card shadow mb-4">
  		<div class="card-header py-3">
  			<h6 class="m-0 font-weight-bold text-primary text-center">Tambah Data Akun</h6>
  		</div>
  		<div class="card-body">
  			<div class="table-responsive">


  				<div class="body">

  					<form method="POST" enctype="multipart/form-data">
  						<div class="input-group mb-3">
  							<div class="input-group-prepend">
  								<span class="input-group-text" id="inputGroup-sizing-default">NIK</span>
  							</div>
  							<input type="number" class="form-control" name="nik" id="nik" aria-label="Default" aria-describedby="inputGroup-sizing-default" required>
  						</div>
  						<div class="input-group mb-3">
  							<div class="input-group-prepend">
  								<span class="input-group-text" id="inputGroup-sizing-default">Nama</span>
  							</div>
  							<input type="text" class="form-control" name="nama" id="nama" aria-label="Default" aria-describedby="inputGroup-sizing-default" required>
  						</div>
  						<div class="input-group mb-3">
  							<div class="input-group-prepend">
  								<span class="input-group-text" id="inputGroup-sizing-default">Telepon</span>
  							</div>
  							<input type="text" class="form-control" name="telepon" id="telepon" aria-label="Default" aria-describedby="inputGroup-sizing-default" required>
  						</div>
  						<div class="input-group mb-3">
  							<div class="input-group-prepend">
  								<span class="input-group-text" id="inputGroup-sizing-default">Alamat</span>
  							</div>
  							<input type="text" class="form-control" name="alamat" id="alamat" aria-label="Default" aria-describedby="inputGroup-sizing-default" required>
  						</div>
  						<div class="input-group mb-3">
  							<div class="input-group-prepend">
  								<span class="input-group-text" id="inputGroup-sizing-default">Username</span>
  							</div>
  							<input type="text" class="form-control" name="username" id="username" aria-label="Default" aria-describedby="inputGroup-sizing-default" required>
  						</div>
  						<div class="input-group mb-3">
  							<div class="input-group-prepend">
  								<span class="input-group-text" id="inputGroup-sizing-default">Password</span>
  							</div>
  							<input type="password" class="form-control" name="password" id="password" aria-label="Default" aria-describedby="inputGroup-sizing-default" required>
  						</div>
  						<div class="input-group mb-3">
  							<div class="input-group-prepend">
  								<label class="input-group-text" for="inputGroupSelect01">Level</label>
  							</div>
  							<select class="custom-select" name="level" required>
  								<option value="">Choose...</option>
  								<option value="Staff Sparepart">Staff Sparepart</option>
  								<option value="Staff Teknisi">Staff Teknisi</option>
  							</select>
  						</div>
  						<div class="input-group mb-3">
  							<div class="input-group-prepend">
  								<span class="input-group-text" id="inputGroup-sizing-default">Foto</span>
  							</div>
  							<input type="file" class="form-control" name="foto" id="foto" aria-label="Default" aria-describedby="inputGroup-sizing-default" required>
  						</div>



  						<input type="submit" name="simpan" value="Simpan" class="btn btn-primary">
  						<a href="?page=akun" class="btn btn-primary">Kembali</a>
  					</form>



  					<?php

						if (isset($_POST['simpan'])) {
							$nik = $_POST['nik'];
							$nama = $_POST['nama'];
							$alamat = $_POST['alamat'];
							$telepon = $_POST['telepon'];
							$username = $_POST['username'];
							$password = password_hash($_POST['password'], PASSWORD_DEFAULT);
							$level = $_POST['level'];

							$foto = $_FILES['foto']['name'];
							$lokasi = $_FILES['foto']['tmp_name'];

							$ekstensifoto = explode('.', $foto);
							$ekstensifoto = end($ekstensifoto);
							$namabaru = uniqid();
							$namabaru .= '.';
							$namabaru .= $ekstensifoto;
							$upload = move_uploaded_file($lokasi, "img/" . $namabaru);

							if ($upload) {

								$sql = $koneksi->query("insert into users (nik, nama, alamat, telepon, username, password, level, foto) values('$nik','$nama','$alamat','$telepon','$username','$password','$level','$namabaru')");

								if ($sql) {
						?>

  								<script type="text/javascript">
  									alert("Data Berhasil Disimpan");
  									window.location.href = "?page=akun";
  								</script>

  					<?php
								}
							}
						}
						?>