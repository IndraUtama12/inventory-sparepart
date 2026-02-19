<?php
 
 
 $id_transaksi = $_GET['id_transaksi'];
 $sql = $koneksi->query("update pemesanan set status='selesai' where id_transaksi = '$id_transaksi'");

 if ($sql) {
 
 ?>
 
 
	<script type="text/javascript">
	alert("Barang Sudah Diterima");
	window.location.href="?page=pemesanan";
	</script>
	
 <?php
 
 }
 
 ?>