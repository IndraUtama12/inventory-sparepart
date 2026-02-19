 <?php
	
	include "../../koneksi.php";

	
	
	header("Content-type: application/vnd-ms-excel");
	header("Content-Disposition: attachment; filename=Laporan_Stok_Master_Part(".date('d-m-Y').").xls");
	$thn=date("y");
 	$bln=date("m");
?>	
 
<center>
			<h2>Laporan Master Part</h2>
			<hr>
			<center>

			<h5>Bulan : <?php echo $bln;?> </h5>
			<h5>Tahun : <?php echo $thn;?></h5>

<table border="1">
	  <tr>
	  	<th>No</th>
		<th>Kode Part</th>
		<th>No Rak</th>
		<th>Deskripsi</th>											
		<th>Kategori</th>
		<th>QTY</th>
		<th>Satuan</th>
        <th>Harga</th>
										
                                         
        </tr>
	
 <?php 
									
	$no = 1;
	$sql = $koneksi->query("select * from master_part");
	while ($data = $sql->fetch_assoc()) {
	?>
<tr>
    <td><?php echo $no++; ?></td>
	<td><?php echo $data['kode_part'] ?></td>
	<td><?php echo $data['no_rak'] ?></td>
	<td><?php echo $data['deskripsi'] ?></td>
	<td><?php echo $data['kategori'] ?></td>
	<td><?php echo $data['qty']; ?></td>                   
	<td><?php echo $data['satuan'] ?></td>
    <td><?php echo $data['harga'] ?></td>										
								
</tr>
	<?php }?>

    </table>