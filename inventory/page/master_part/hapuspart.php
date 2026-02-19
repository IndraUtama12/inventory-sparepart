 <?php
 
 $kode_part = $_GET['kode_part'];
 $sql = $koneksi->query("delete from master_part where kode_part = '$kode_part'");

 if ($sql) {
 
 ?>
 
 
	<script type="text/javascript">
	alert("Data Berhasil Dihapus");
	window.location.href="?page=master_part";
	</script>
	
 <?php
 
 } else {  ?>
	<script type="text/javascript">
	alert("Hapus history data terlebih dahulu!!");
	window.location.href="?page=master_part";
	</script>
	<?php
 }
 
 ?>