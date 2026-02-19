  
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
  
$id_transaksi =$_GET['id_transaksi'];
$koneksi = new mysqli("localhost","root","","inventory");
$no = mysqli_query($koneksi, "select *from pemesanan where id_transaksi = '$id_transaksi' ");
$data = mysqli_fetch_array($no);


  

$tanggal_keluar = date("Y-m-d");


?>
  
  <div class="container-fluid">

          <!-- DataTales Example -->
          <div class="card shadow mb-4">
            <div class="card-header py-3">
              <h6 class="m-0 font-weight-bold text-primary text-center">Kirim Pesanan</h6>
            </div>
            <div class="card-body">
              <div class="table-responsive">
							
							
							<div class="body">
							
							<form method="POST" enctype="multipart/form-data">
							
							<div class="input-group mb-3">
							<div class="input-group-prepend">
								<span class="input-group-text" id="inputGroup-sizing-default">Id Transaksi</span>
							</div>
							<input type="text" class="form-control" name="id_transaksi" id="id_transaksi" value="<?= $id_transaksi ?>" aria-label="Default" aria-describedby="inputGroup-sizing-default" readonly >
							</div>

							<div class="input-group mb-3">
							<div class="input-group-prepend">
								<span class="input-group-text" id="inputGroup-sizing-default">Nama Pengirim</span>
							</div>
							<?php 
							if($_SESSION['Staff Sparepart']){
							$user=$_SESSION['Staff Sparepart'];
							$sql = $koneksi -> query("select * from users where id_user='$user'");
							$muncul=$sql->fetch_assoc();
							
							$id_user = $muncul['id_user'];
							$nama_pengirim=$muncul['nama'];
							}
							?>
							<input type="text" name="nama_pengirim" id="nama_pengirim" class="form-control" value="<?= $nama_pengirim ?>" aria-label="Default" aria-describedby="inputGroup-sizing-default" readonly>
							</div>
							
							
						
							
							<div class="input-group mb-3">
							<div class="input-group-prepend">
								<span class="input-group-text" id="inputGroup-sizing-default">Tanggal Keluar</span>
							</div>
							<input type="date" name="tanggal_keluar" id="tanggal_keluar" class="form-control" value="<?php echo $tanggal_keluar; ?>" aria-label="Default" aria-describedby="inputGroup-sizing-default" >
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
$id_user=$id_user;
$nama_pengirim=$_POST['nama_pengirim'];
$tanggal_keluar= $_POST['tanggal_keluar'];
$part= $_POST['part'];
$pecah_part = explode(".", $part);
$kode_part = $pecah_part[0];
$deskripsi = $pecah_part[1];
$harga=$pecah_part[2];
$qty= $_POST['qty'];
$total= $_POST['total'];
$sisa2 = $total;
			if ($sisa2 < 0) {
			?>
									
			<script type="text/javascript">
			alert("Stok part Habis, Transaksi Tidak Dapat Dilakukan");
			window.location.href="?page=part_keluar&aksi=tambahkeluar&id_transaksi=<?= $id_transaksi ?>";
			</script>
										
			<?php
			}else {
							
			$sql = $koneksi->query("insert into part_keluar (id_transaksi,id_user,nama_pengirim, tanggal_keluar, kode_part, deskripsi, qty) values('$id_transaksi','$id_user','$nama_pengirim','$tanggal_keluar','$kode_part','$deskripsi','$qty')");
			$sql2 = $koneksi-> query("update master_part set qty=(qty) where kode_part='$kode_part'");
            $sql3 = $koneksi-> query("update pemesanan set status='Dikirim' where id_transaksi='$id_transaksi'");
			?>
								
			<script type="text/javascript">
			alert("Simpan Data Berhasil");
			window.location.href="?page=part_keluar";
										
			</script>
			<?php
			}
			}
							
							
			?>
								
								
								
								
								
