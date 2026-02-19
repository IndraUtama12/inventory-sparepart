



<!-- Begin Page Content -->
        <div class="container-fluid">

          <!-- DataTales Example -->
          <div class="card shadow mb-4">
            <div class="card-header py-3">
              <h6 class="m-0 font-weight-bold text-primary text-center">Laporan Master Part</h6>
            </div>
            <div class="card-body">
            <a href="page/laporan/export_laporan_masterpart_excel.php"  class="btn btn-primary btn-block" style="margin-top:8 px"><i class="fa fa-print" style="margin-right: 10px;"></i>Export</a><br><br>
              <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                <thead class="bg-dark text-white">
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
										</thead>
										
               
                  <tbody>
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
											
											<td><?php echo $data['qty'] ?></td>
											<td><?php echo $data['satuan'] ?></td>
                      <td><?php echo $data['harga'] ?></td>
								

								

										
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












