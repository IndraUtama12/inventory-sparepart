<!-- Begin Page Content -->
<div class="container-fluid">

  <!-- DataTales Example -->
  <div class="card shadow mb-4">
    <div class="card-header py-3">
      <center>
        <h6 class="m-0 font-weight-bold text-primary">Data Pemesanan</h6>
      </center>
    </div>
    <div class="card-body">
      <div class="table-responsive">
        <table class="table table-bordered rounded" id="dataTable" width="100%" cellspacing="0">
          <thead class="bg-dark text-white">
            <tr>
              <th>No</th>
              <th>Id Transaksi</th>
              <th>Nama Pemesan</th>
              <th>Tanggal Masuk</th>
              <th>Kode Part</th>
              <th>Deskripsi</th>
              <th>Harga</th>
              <th>QTY</th>
              <th>Status</th>
              <th>Aksi</th>

            </tr>
          </thead>


          <tbody>
            <?php

            $no = 1;
            $sql = $koneksi->query("SELECT *FROM pemesanan");
            if ($_SESSION['role'] == "Staff Sparepart") {
              while ($data = $sql->fetch_assoc()) {

            ?>

                <tr>
                  <td><?= $no++; ?></td>
                  <td><?= $data['id_transaksi'] ?></td>
                  <td><?= $data['nama_pemesan'] ?></td>
                  <td><?= $data['tanggal_masuk'] ?></td>
                  <td><?= $data['kode_part'] ?></td>
                  <td><?= $data['deskripsi'] ?></td>
                  <td><?= $data['harga'] ?></td>
                  <td><?= $data['qty'] ?></td>
                  <td><?= $data['status'] ?></td>

                  <td>
                    <div class="btn-group" role="group" aria-label="Basic example">
                      <a href="?page=part_keluar&aksi=tambahkeluar&id_transaksi=<?php echo $data['id_transaksi'] ?>" class="btn btn-primary">Kirim</a>

                      <a onclick="return confirm('Apakah anda yakin akan menghapus data ini?')" href="?page=pemesanan&aksi=hapuspesan&id_transaksi=<?php echo $data['id_transaksi'] ?>" class="btn btn-danger">Hapus</a>
                    </div>

                  </td>
                </tr>




              <?php } ?>

              <?php
            } else if ($_SESSION['role'] == "Staff Teknisi") {
              while ($data = $sql->fetch_assoc()) {

              ?>

                <tr>
                  <td><?php echo $no++; ?></td>
                  <td><?= $data['id_transaksi'] ?></td>
                  <td><?= $data['nama_pemesan'] ?></td>
                  <td><?= $data['tanggal_masuk'] ?></td>
                  <td><?= $data['kode_part'] ?></td>
                  <td><?= $data['deskripsi'] ?></td>
                  <td><?= $data['harga'] ?></td>
                  <td><?= $data['qty'] ?></td>
                  <td><?= $data['status'] ?></td>
                  <td>
                    <a href="?page=pemesanan&aksi=ubahpemesanan&id_transaksi=<?php echo $data['id_transaksi'] ?>" class="btn btn-primary">Selesai</a>
                  </td>
                </tr>
              <?php } ?>
              <a href="?page=pemesanan&aksi=tambahpemesanan" class="btn btn-primary btn-block">Tambah</a><br><br>
            <?php
            } ?>

          </tbody>
        </table>

        </tbody>
        </table>
      </div>
    </div>
  </div>
</div>