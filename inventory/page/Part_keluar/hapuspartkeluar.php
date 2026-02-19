 <?php
 
 $id_transaksi = $_GET['id_transaksi'];
 $sql = $koneksi->query("delete from part_keluar where id_transaksi = '$id_transaksi'");

 if ($sql) {
 
 ?>
 
 
	<script type="text/javascript">
	alert("Data Berhasil Dihapus");
	window.location.href="?page=part_keluar";
	</script>
	
 <?php
 
 }
 
 ?>