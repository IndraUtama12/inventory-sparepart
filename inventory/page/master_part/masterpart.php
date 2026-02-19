




 <!-- Begin Page Content -->
        <div class="container-fluid">

          <!-- DataTales Example -->
          <div class="card shadow mb-4">
            <div class="card-header py-3">
              <h6 class="m-0 font-weight-bold text-primary"><center>Master Part</center></h6>
            </div>
            <div class="card-body">
           <center> 
           <div class="btn-group" role="group" aria-label="Basic example"> 
           <a href="?page=master_part&aksi=tambahpart" class="btn btn-primary" >Tambah Data Part</a>
            <a href="?page=kategori&aksi=tambahkategori" class="btn btn-primary" >Tambah Kategori</a>
            <a href="?page=satuanbarang&aksi=tambahsatuan" class="btn btn-primary" >Tambah satuan</a>
            </div>
          </center>
            <br>
              <div class="table-responsive">
              <form method="POST" enctype="multipart/form-data">  
              <table class="table table-bordered rounded" id="dataTable" width="100%" cellspacing="0">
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
											<th>Aksi</th>
                                         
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
								

											<td>
                      <div class="btn-group" role="group" aria-label="Basic example">
                      <a href="?page=master_part&aksi=ubahpart&kode_part=<?php echo $data['kode_part'] ?>" class="btn btn-success" >Ubah</a>
											<a onclick="return confirm('Apakah anda yakin akan menghapus data ini?')" href="?page=master_part&aksi=hapuspart&kode_part=<?php echo $data['kode_part'] ?>" class="btn btn-danger">Hapus</a>
                      </div>
											
											</td>
                                        </tr>
									<?php }?>

										   </tbody>
                                </table>
								
                  </tbody>
                </table>
                  </form>
              </div>
              </div>
            </div>
          </div>

        











