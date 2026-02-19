




 <!-- Begin Page Content -->
        <div class="container-fluid">

          <!-- DataTales Example -->
          <div class="card shadow mb-4">
            <div class="card-header py-3">
              <center><h6 class="m-0 font-weight-bold text-primary">Part Keluar</h6></center>
            </div>
            <div class="card-body">
              <div class="table-responsive">
                <table class="table table-bordered rounded" id="dataTable" width="100%" cellspacing="0">
                <thead class="bg-dark text-white">
                                        <tr>
											<th>No</th>
											<th>Id Transaksi</th>
                      <th>Nama Pengirim</th>
											<th>Tanggal Keluar</th>
											<th>Kode Part</th>
											<th>Deskripsi</th>
											<th>QTY</th>
											<th>Aksi</th>
                                         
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
											<td>
											
											<a onclick="return confirm('Apakah anda yakin akan menghapus data ini?')" href="?page=part_keluar&aksi=hapuspartkeluar&id_transaksi=<?php echo $data['id_transaksi'] ?>" class="btn btn-danger" >Hapus</a>
											</td>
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












