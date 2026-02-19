



 
 <!-- Begin Page Content -->
        <div class="container-fluid">

          <!-- DataTales Example -->
          <div class="card shadow mb-4">
            <div class="card-header py-3">
              <h6 class="m-0 font-weight-bold text-primary text-center">Laporan Part Keluar</h6>
            </div>
            <div class="card-body">
			
			 
	 	 	<table >
       
        <tr>
            <td width="50%">
<form action="page/laporan/export_laporan_partkeluar_excel.php" method="post">
	<div class="row form-group">

		<div class="col-md-5">
		<select class="form-control " name="bln">
							
             
    						<option value="1" selected="">January</option>
    						<option value="2">February</option>
    						<option value="3">March</option>
    						<option value="4">April</option>
    						<option value="5">May</option>
    						<option value="6">June</option>
    						<option value="7">July</option>
    						<option value="8">August</option>
    						<option value="9">September</option>
    						<option value="10">October</option>
    						<option value="11">November</option>
    						<option value="12">December</option>
        			</select>
        		</div>
        		<div class="col-md-3">
        		<?php
$now=date('Y');
echo "<select name='thn' class='form-control'>";
for ($a=2018;$a<=$now;$a++)
{
     echo "<option value='$a'>$a</option>";
}
echo "</select>";
?>
</div>
        
	<input type="submit" class="btn btn-success" name="submit" value="Export">
	</div>
	</form>
	
	
	
	<div>
			
			
              <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                <thead class="bg-dark text-white">
                                        <tr>
											<th>No</th>
											<th>Id Transaksi</th>
                      <th>Nama Pengirim</th>
											<th>Tanggal Keluar</th>
											<th>Kode Part</th>
											<th>Deskripsi</th>
											<th>QTY</th>
											
                                         
                                        </tr>
										</thead>
										
               
                  <tbody>
                    <?php 
									
									$no = 1;
									$sql = $koneksi->query("select * from part_keluar");
									while ($data = $sql->fetch_assoc()) {
										
									?>
									
                      <tr>
                      <td><?php echo $no++; ?></td>
											<td><?php echo $data['id_transaksi'] ?></td>
                      <td><?php echo $data['nama_pengirim'] ?></td>
											<td><?php echo $data['tanggal_keluar'] ?></td>
											<td><?php echo $data['kode_part'] ?></td>
											<td><?php echo $data['deskripsi'] ?></td>
											<td><?php echo $data['qty'] ?></td>

                                        </tr>
									<?php }?>

										   </tbody>
                                </table>
							
                  </tbody>
                </table>
              </div>
            </div>
          </div>

        </div>












