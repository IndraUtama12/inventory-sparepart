

<?php
 $id_user = $_GET['id_user'];
 $sql2 = $koneksi->query("select * from users where id_user = '$id_user'");
 $tampil = $sql2->fetch_assoc();
 $level = $tampil['level'];

 
 
 
 ?>
 
  <div class="container-fluid">

          <!-- DataTales Example -->
          <div class="card shadow mb-4">
            <div class="card-header py-3">
              <h6 class="m-0 font-weight-bold text-primary text-center">Ubah Akun</h6>
            </div>
            <div class="card-body">
              <div class="table-responsive">
							
							
							<div class="body">

							<form method="POST" enctype="multipart/form-data">
							<div class="input-group mb-3">
							<div class="input-group-prepend">
								<span class="input-group-text" id="inputGroup-sizing-default">NIK</span>
							</div>
							<input type="number" class="form-control" name="nik" id="nik" value="<?php echo $tampil['nik']; ?>" aria-label="Default" aria-describedby="inputGroup-sizing-default" required >
							</div>
							<div class="input-group mb-3">
							<div class="input-group-prepend">
								<span class="input-group-text" id="inputGroup-sizing-default">Nama</span>
							</div>
							<input type="text" class="form-control" name="nama" id="nama" value="<?php echo $tampil['nama']; ?>" aria-label="Default" aria-describedby="inputGroup-sizing-default" required >
							</div>
							<div class="input-group mb-3">
							<div class="input-group-prepend">
								<span class="input-group-text" id="inputGroup-sizing-default">Telepon</span>
							</div>
							<input type="text" class="form-control" name="telepon" id="telepon" value="<?php echo $tampil['telepon']; ?>" aria-label="Default" aria-describedby="inputGroup-sizing-default" required >
							</div>
							<div class="input-group mb-3">
							<div class="input-group-prepend">
								<span class="input-group-text" id="inputGroup-sizing-default">Alamat</span>
							</div>
							<input type="text" class="form-control" name="alamat" id="alamat" value="<?php echo $tampil['alamat']; ?>" aria-label="Default" aria-describedby="inputGroup-sizing-default" required >
							</div>
							<div class="input-group mb-3">
							<div class="input-group-prepend">
								<span class="input-group-text" id="inputGroup-sizing-default">Username</span>
							</div>
							<input type="text" class="form-control" name="username" id="username" value="<?php echo $tampil['username']; ?>"  aria-label="Default" aria-describedby="inputGroup-sizing-default" required >
							</div>
							<div class="input-group mb-3">
							<div class="input-group-prepend">
								<span class="input-group-text" id="inputGroup-sizing-default">Password</span>
							</div>
							<input type="password" class="form-control" name="password" id="password" aria-label="Default" aria-describedby="inputGroup-sizing-default" placeholder="masukan password baru jika ingin diganti..." >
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
								<span class="input-group-text mr-3" id="inputGroup-sizing-default">Foto</span>
							</div>
							<img src="img/<?php echo $tampil['foto']; ?> "width="40" height="40"  alt="">
							</div>
							<div class="input-group mb-3">
							<div class="input-group-prepend">
								<span class="input-group-text" id="inputGroup-sizing-default">Ganti Foto</span>
							</div>
							<input type="file" class="form-control" name="foto" id="foto" value="<?php echo $tampil['foto']; ?>" aria-label="Default" aria-describedby="inputGroup-sizing-default"  >
							</div>
																
							<input type="submit" name="simpan" value="Simpan" class="btn btn-primary">
							<a href="?page=akun" class="btn btn-primary" >Kembali</a>
							</form>
							
							
							
							<?php
							
							if (isset($_POST['simpan'])) {
								
								$nik= $_POST['nik'];
								$nama= $_POST['nama'];
								$alamat= $_POST['alamat'];
								$telepon= $_POST['telepon'];
								$username= $_POST['username'];
								$pass=$_POST['password'];
								$level= $_POST['level'];
								
								$foto= $_FILES['foto']['name'];
								$lokasi= $_FILES['foto']['tmp_name'];
								$ekstensifoto = explode('.',$foto);
								$ekstensifoto = end($ekstensifoto);
								$namabaru= uniqid();
								$namabaru .= '.';
								$namabaru .= $ekstensifoto;
								
								
								if (!empty($lokasi)) {
								
									$password= password_hash($_POST['password'],PASSWORD_DEFAULT);
									$upload= move_uploaded_file($lokasi, "img/".$namabaru);
								
								$sql = $koneksi->query("update users set nik='$nik', nama='$nama', alamat='$alamat', telepon='$telepon', username='$username',password='$password', level='$level', foto='$namabaru' where id_user='$id_user'"); 
								
								if ($sql) {
									?>
									
										<script type="text/javascript">
										alert("Data Berhasil Diubah");
										window.location.href="?page=akun";
										</script>
										
										<?php
								}
							
								} else {
									
									
								
								$sql = $koneksi->query("update users set nik='$nik', nama='$nama', alamat='$alamat', telepon='$telepon', username='$username', level='$level' where id_user='$id_user'"); 
								
								if ($sql) {
									?>
									
										<script type="text/javascript">
										alert("Data Berhasil Diubah");
										window.location.href="?page=akun";
										</script>
										
										<?php
								}
								}

								
							
							}
							?>
										
										
										
								
								
								
								
								
