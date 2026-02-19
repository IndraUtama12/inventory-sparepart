  <div class="container-fluid">

          <!-- DataTales Example -->
          <div class="card shadow mb-4">
            <div class="card-header py-3">
              <h6 class="m-0 font-weight-bold text-primary text-center">Tambah Kategori</h6>
            </div>
            <div class="card-body">
              <div class="table-responsive">
							
							
							<div class="body">
							
							<form method="POST" enctype="multipart/form-data">
							<div class="input-group mb-3">
							<div class="input-group-prepend">
								<span class="input-group-text" id="inputGroup-sizing-default">Kategori Barang</span>
							</div>
							<input type="text" class="form-control" name="kategori" id="kategori" aria-label="Default" aria-describedby="inputGroup-sizing-default" required >
							</div>
					
							
						
								<input type="submit" name="simpan" value="Simpan" class="btn btn-primary">
								<a href="?page=master_part" class="btn btn-primary" >Kembali</a>
							</form>
						
							
							
							
							<?php
							
							if (isset($_POST['simpan'])) {
								$kategori= $_POST['kategori'];
								
								
					
			
								
								$sql = $koneksi->query("insert into kategori (kategori) values('$kategori')");
								
								if ($sql) {
									?>
									
										<script type="text/javascript">
										alert("Data Berhasil Disimpan");
										window.location.href="?page=master_part";
										</script>
										
										<?php
								}
								}
							
							
							?>
										
										
										
								
								
								
								
								
