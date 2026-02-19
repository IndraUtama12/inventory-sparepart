




 <!-- Begin Page Content -->
        <div class="container-fluid">

          <!-- DataTales Example -->
          <div class="card shadow mb-4">
            <div class="card-header py-3">
              <center><h6 class="m-0 font-weight-bold text-primary">Data Akun</h6></center>
            </div>
            <div class="card-body">
            <a href="?page=akun&aksi=tambahpengguna" class="btn btn-primary btn-block" >Tambah</a><br><br>
              <div class="table-responsive">
                <table class="table table-bordered rounded" id="dataTable" width="100%" cellspacing="0">
                <thead class="bg-dark text-white">
                                        <tr>
											<th>No</th>
											<th>NIK</th>
											<th>Nama</th>
											<th>Alamat</th>
											<th>Telepon</th>
											<th>Username</th>
                                            <!-- <th>Password</th> -->
                      <th>Level</th>
                      <th>Foto</th>
											<th>Aksi</th>
											
                                        </tr>
										</thead>
										
               
                  <tbody>
                    <?php 
									
									$no = 1;
									$sql = $koneksi->query("select * from users");
									while ($data = $sql->fetch_assoc()) {
										
									?>
									
                      <tr>
                      <td><?php echo $no++; ?></td>
											<td><?php echo $data['nik'] ?></td>
											<td><?php echo $data['nama'] ?></td>
											<td><?php echo $data['alamat'] ?></td>
											<td><?php echo $data['telepon'] ?></td>
                                            <td><?php echo $data['username'] ?></td>
								
											<!-- <td><?php echo $data['password'] ?></td> -->
											<td><?php echo $data['level'] ?></td>
											<td><img src="img/<?php echo $data['foto'] ?>"width="70" height="70" alt=""> </td>
										
											<td>
                      <div class="btn-group" role="group" aria-label="Basic example">
                      <a href="?page=akun&aksi=ubahpengguna&id_user=<?php echo $data['id_user'] ?>" class="btn btn-success" >Ubah</a>
											<a onclick="return confirm('Apakah anda yakin akan menghapus data ini?')" href="?page=akun&aksi=hapuspengguna&id_user=<?php echo $data['id_user'] ?>" class="btn btn-danger" >Hapus</a>
                      </div>
											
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












