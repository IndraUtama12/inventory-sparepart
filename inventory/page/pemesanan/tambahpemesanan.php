<script>
 function sum() {
	 var stok = document.getElementById('stok').value;
	 var qty = document.getElementById('qty').value;
	 var result = parseInt(stok) - parseInt(qty);
	 if (!isNaN(result)) {
		 document.getElementById('total').value = result;
	 }
 }
 </script>
 <?php 
  
  
include "../../koneksi.php";
$no = mysqli_query($koneksi, "select id_transaksi from pemesanan order by id_transaksi desc");
$idtran = mysqli_fetch_array($no);
$nomer = $idtran['id_transaksi'];

if ($nomer) {
	
	$diurutkan = mb_substr($nomer, 17, 1);
  }
  

$jumlah = (int) $diurutkan + 1;
$bulan = date("m");
$tahun = date("y");
$hari = date("d");
if(strlen($jumlah) == 1){
	$format = "PSN-".$hari."-".$bulan."-".$tahun."-000-".$jumlah;
} else if(strlen($jumlah) == 2){
	$format = "PSN-".$hari."-".$bulan."-".$tahun."-00-".$jumlah;
	
} else{
	$format = "PSN-".$hari.$bulan.$tahun.$jumlah;

}

  

$tanggal_masuk = date("Y-m-d");


?>
  
  <div class="container-fluid">

          <!-- DataTales Example -->
          <div class="card shadow mb-4">
            <div class="card-header py-3">
              <h6 class="m-0 font-weight-bold text-primary text-center">Tambah Pemesanan</h6>
            </div>
            <div class="card-body">
              <div class="table-responsive">
							
							
							<div class="body">
							
							<form method="POST" enctype="multipart/form-data">
							<div class="input-group mb-3">
							<div class="input-group-prepend">
								<span class="input-group-text" id="inputGroup-sizing-default">Id Transaksi</span>
							</div>
							<input type="text" class="form-control" name="id_transaksi" id="id_transaksi" value="<?php echo $format; ?>" aria-label="Default" aria-describedby="inputGroup-sizing-default" readonly >
							</div>

							<div class="input-group mb-3">
							<div class="input-group-prepend">
								<span class="input-group-text" id="inputGroup-sizing-default">Nama Pemesan</span>
							</div>
							<?php 
							if($_SESSION['Staff Teknisi']){
							$user=$_SESSION['Staff Teknisi'];
							$sql = $koneksi -> query("select * from users where id_user='$user'");
							$muncul=$sql->fetch_assoc();
							
							$id_user = $muncul['id_user'];
							
						}
							?>
							<input type="text" name="nama_pemesan" id="nama_pemesan" class="form-control" value="<?= $muncul['nama']; ?>" aria-label="Default" aria-describedby="inputGroup-sizing-default" readonly>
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
								
								$sql = $koneksi -> query("select * from master_part order by kode_part");
								while ($data=$sql->fetch_assoc()) {
									echo "<option value='$data[kode_part].$data[deskripsi].$data[harga]'>$data[kode_part] | $data[deskripsi] | Rp. $data[harga]</option>";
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
                               <input  name="total" id="total" type="number" class="form-control" aria-label="Default" aria-describedby="inputGroup-sizing-default" readonly>
							</div>
                            <div class="tampung1"></div>
							
							<input type="submit" name="simpan" value="Simpan" class="btn btn-primary">
							<a href="?page=pemesanan" class="btn btn-primary" >Kembali</a>
							
							</form>
							
							
							
							<?php
							
								if (isset($_POST['simpan'])) {
								$id_transaksi= $_POST['id_transaksi'];
								$id_user= $id_user;
								$nama_pemesan=$_POST['nama_pemesan'];
								$tanggal_masuk= $_POST['tanggal_masuk'];

								$part= $_POST['part'];
								$pecah_part = explode(".", $part);
								$kode_part = $pecah_part[0];
								$deskripsi = $pecah_part[1];
                                $harga = $pecah_part[2];
								$qty= $_POST['qty'];
								
								
								$status= "Proses";
								$total = $_POST['total'];
								$sisa = $total;
								if ($sisa < 0) {
									?>
									
										<script type="text/javascript">
										alert("Stok Habis, Transaksi Tidak Dapat Dilakukan");
										window.location.href="?page=pemesanan&aksi=tambahpemesanan";
										</script>
										
											<?php
								}else {
								$sql = $koneksi->query("insert into pemesanan (id_transaksi,id_user, nama_pemesan, tanggal_masuk, kode_part, deskripsi, harga, qty, status) values('$id_transaksi','$id_user','$nama_pemesan','$tanggal_masuk','$kode_part','$deskripsi','$harga','$qty','$status')");
								?>
									<script type="text/javascript">
										alert("Simpan Data Berhasil");
										window.location.href="?page=pemesanan";
										
										</script>
										<?php
								}
							}
							
							
							?>
								
								
								
								
								
