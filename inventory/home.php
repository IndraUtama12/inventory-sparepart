
<br>

       <!-- Begin Page Content -->
        <div class="container-fluid"><br>

          <!-- Page Heading -->
          <!-- <div class="d-sm-flex align-items-center justify-content-between mb-4"> -->
            <!-- <h1 class="h3 mb-0 text-gray-800">Dashboard</h1> -->
           
          <!-- </div> -->

          <!-- Content Row -->
          <div class="row">
            <!-- Earnings (Monthly) Card Example -->
            <style>
              h4{
                text-shadow: 2px 2px #000000;
                font-family: tahoma;
              }
            </style>
            <div class="col-xl-3 col-md-6 mb-4">
              <div class="card border-dark shadow h-100 py-2 bg-gradient-light">
                <div class="card-body">
                  <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                       <div class="text-xs text-danger text-uppercase mb-1 text-center"><h4 class="font-weight-bold">Data Akun</h4></div>                      
                    </div>                   
                  </div>
                </div>
                <div class="col-auto">
                <a  href="?page=akun"> <div class="text-xs font-weight-bold text-primary text-uppercase mb-1"><h6 class="text-center border border-info bg-primary rounded text-white">More Info</h6></div></a>
                    </div>
              </div>
            </div>
			
            <!-- Earnings (Monthly) Card Example -->
            <div class="col-xl-3 col-md-6 mb-4">
              <div class="card border-dark shadow h-100 py-2 bg-gradient-light">
                <div class="card-body">
                  <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                      <div class="text-xs text-danger text-uppercase mb-1 text-center"><h4 class="font-weight-bold">Master Part</h4></div>
                    </div>
                  </div>
                  
                </div>
                <div class="col-auto">
                <a  href="?page=master_part"> <div class="text-xs font-weight-bold text-primary text-uppercase mb-1"><h6 class="text-center border border-info bg-primary rounded text-white">More Info</h6></div></a>
                    </div>
              </div>
            </div>

			
			 <!-- Earnings (Monthly) Card Example -->
            <div class="col-xl-3 col-md-6 mb-4">
              <div class="card border-dark shadow h-100 py-2 bg-gradient-light">
                <div class="card-body">
                  <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                         <div class="text-xs text-danger text-uppercase mb-1 text-center"><h4 class="font-weight-bold">Part Masuk</h4></div>                   
                    </div>
                  </div>
                  
                </div>
                <div class="col-auto">
                <a  href="?page=part_masuk"> <div class="text-xs font-weight-bold text-primary text-uppercase mb-1"><h6 class="text-center border border-info bg-primary rounded text-white">More Info</h6></div></a>
                    </div>
              </div>
            </div>

            <!-- Pending Requests Card Example -->
            <div class="col-xl-3 col-md-6 mb-4">
              <div class="card border-dark shadow h-100 py-2 bg-gradient-light">
                <div class="card-body">
                  <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                      <div class="text-xs text-danger text-uppercase mb-1 text-center"><h4 class="font-weight-bold">Part Keluar</h4></div>
                    </div>
                  </div>
                </div>
                <div class="col-auto">
                <a  href="?page=part_keluar"> <div class="text-xs font-weight-bold text-primary text-uppercase mb-1"><h6 class="text-center border border-info bg-primary rounded text-white">More Info</h6></div></a>
                    </div>
              </div>
            </div>
            <div class="col-xl-3 col-md-6 mb-4">
              <div class="card border-dark shadow h-100 py-2 bg-gradient-light">
                <div class="card-body">
                  <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                      <div class="text-xs text-danger text-uppercase mb-1 text-center"><h4 class="font-weight-bold">Pesanan Barang</h4></div>
                      <?php 
                      
                       include "koneksi.php";
                       $no = mysqli_query($koneksi, "SELECT *FROM pemesanan WHERE status='Proses'");
                        $data = mysqli_num_rows($no);
                      ?>
                      
                    </div>
                    
                  </div>
                  <div class="text-xs text-info text-uppercase mb-1 mt-2 text-center"><h4 class="font-weight-bold"><?php echo $data; ?></h4></div>
                </div>
                <div class="col-auto">
                <a  href="?page=pemesanan"> <div class="text-xs font-weight-bold text-primary text-uppercase mb-1"><h6 class="text-center border border-info bg-primary rounded text-white">More Info</h6></div></a>
                    </div>
              </div>
            </div>
			
		
		
			
			
          </div>