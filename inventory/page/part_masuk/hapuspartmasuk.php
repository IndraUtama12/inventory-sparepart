 <?php
 
 $id_transaksi = $_GET['id_transaksi'];
 $sql = $koneksi->query("delete from part_masuk where id_transaksi = '$id_transaksi'");

 if ($sql) {
 
 ?>
 
 
	<script type="text/javascript">
	alert("Data Berhasil Dihapus");
	window.location.href="?page=part_masuk";
	</script>
	
 <?php
 
 }
 
 ?>