<?php
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
error_reporting(E_ALL ^ (E_NOTICE | E_WARNING));
session_start();



include "koneksi.php";

if (empty($_SESSION['Staff Sparepart'])) {

  header("location:login.php");
}





?>



<!DOCTYPE html>
<html lang="en">

<head>

  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="description" content="">
  <meta name="author" content="">

  <title>Sistem Inventory Barang</title>
  <link rel="stylesheet" href="css/style.css" type="text/css">

  <!-- Custom fonts for this template-->
  <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
  <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">

  <!-- Custom styles for this template-->
  <link href="css/sb-admin-2.min.css" rel="stylesheet">


  <!-- Custom styles for this page -->
  <link href="vendor/datatables/dataTables.bootstrap4.min.css" rel="stylesheet">


</head>

<body id="page-top">

  <!-- Page Wrapper -->
  <div id="wrapper">

    <!-- Sidebar -->
    <ul class="navbar-nav bg-gradient-info sidebar sidebar-dark accordion" id="accordionSidebar">



      <?php
      if ($_SESSION['Staff Sparepart']) {
        $user = $_SESSION['Staff Sparepart'];
      }
      $sql = $koneksi->query("select * from users where id_user='$user'");
      $data = $sql->fetch_assoc();
      ?>



      <!--sidebar start-->
      <br>
      <li class="d-flex align-items-center justify-content-center">
        <a class="nav-link">
          <img src="img/<?php echo $data['foto'] ?>" class="img-circle rounded-circle" width="90" height="90" alt="User" /></a>
      <li class="d-flex align-items-center justify-content-left">
      </li>
      </li>
      <li class="nav-item ">
        <a class="nav-link">

          <div class="d-flex align-items-center justify-content-center" class="email"><?php echo $data['level']; ?></div>
        </a>
      </li>




      <!-- Nav Item - Dashboard -->
      <li class="nav-item active">
        <a class="nav-link" href="?page=home">
          <i class="fas fa-fw fa-home"></i>
          <span>Dashboard</span></a>
      </li>

      <!-- Divider -->
      <hr class="sidebar-divider">

      <!-- Heading -->
      <!-- <div class="sidebar-heading">
        Menu
      </div> -->

      <!-- Nav Item - Pages Collapse Menu -->


      <li class="nav-item active">
        <a class="nav-link" href="?page=akun">
          <i class="fa fa-id-card" aria-hidden="true"></i>
          <span>Data Akun</span></a>
      </li>


      <li class="nav-item active">
        <a class="nav-link" href="?page=master_part">
          <i class="fa fa-folder-open" aria-hidden="true"></i>
          <span>Master Part</span>
        </a>

      </li>



      <!-- <li class="nav-item active">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapsePages" aria-expanded="true" aria-controls="collapsePages">
          <i class="fas fa-handshake"></i>
          <span>Transaksi</span>
        </a>
        <div id="collapsePages" class="collapse" aria-labelledby="headingPages" data-parent="#accordionSidebar">
          <div class="bg-white py-2 collapse-inner rounded">
            <h6 class="collapse-header">Menu:</h6>
            <a class="collapse-item" href="?page=barangmasuk">Barang Masuk</a>
            <a class="collapse-item" href="?page=barangkeluar">Barang Keluar</a>
           
           
          </div>
        </div>
      </li> -->
      <li class="nav-item active">
        <a class="nav-link" href="?page=part_masuk">
          <i class="fa fa-envelope" aria-hidden="true"></i>
          <span>Part Masuk</span></a>
      </li>
      <li class="nav-item active">
        <a class="nav-link" href="?page=part_keluar">
          <i class="fa fa-envelope-open" aria-hidden="true"></i>
          <span>Part Keluar</span></a>
      </li>
      <li class="nav-item active">
        <a class="nav-link" href="?page=pemesanan">
          <i class="fa fa-cart-arrow-down" aria-hidden="true"></i>
          <span>Data Pemesanan</span></a>
      </li>


      <!-- Heading -->
      <!-- <div class="sidebar-heading">
        Laporan
      </div> -->



      <li class="nav-item active">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseLaporan" aria-expanded="true" aria-controls="collapseLaporan">
          <i class="far fa-file-alt"></i>
          <span>Laporan</span>
        </a>
        <div id="collapseLaporan" class="collapse" aria-labelledby="headingPages" data-parent="#accordionSidebar">
          <div class="bg-white py-2 collapse-inner rounded">
            <h6 class="collapse-header">Menu Laporan:</h6>
            <a class="collapse-item" href="?page=laporan_partmasuk">Laporan Part Masuk</a>
            <a class="collapse-item" href="?page=laporan_masterpart">Laporan Master Part</a>
            <a class="collapse-item" href="?page=laporan_partkeluar">Laporan Part Keluar</a>
            <a class="collapse-item" href="?page=laporan_pemesanan">Laporan Pemesanan</a>
          </div>
        </div>
      </li>




      <!-- Divider -->
      <hr class="sidebar-divider d-none d-md-block">



    </ul>
    <!-- End of Sidebar -->

    <!-- Content Wrapper -->
    <div id="content-wrapper" class="d-flex flex-column">

      <!-- Main Content -->
      <div id="content">

        <!-- Topbar -->
        <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
          <!-- Sidebar Toggler (Sidebar) -->
          <div class="text-center d-none d-md-inline">
            <button class="btn btn-dark " id="sidebarToggle"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" class="bi bi-filter-left" viewBox="0 0 16 16">
                <path d="M2 10.5a.5.5 0 0 1 .5-.5h3a.5.5 0 0 1 0 1h-3a.5.5 0 0 1-.5-.5zm0-3a.5.5 0 0 1 .5-.5h7a.5.5 0 0 1 0 1h-7a.5.5 0 0 1-.5-.5zm0-3a.5.5 0 0 1 .5-.5h11a.5.5 0 0 1 0 1h-11a.5.5 0 0 1-.5-.5z" />
              </svg></button>
          </div>

          <!-- Sidebar Toggle (Topbar) -->
          <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
            <i class="fa fa-bars"></i>
          </button>



          <!-- Topbar Navbar -->
          <ul class="navbar-nav ml-auto">

            <div class="topbar-divider d-none d-sm-block"></div>
            <img src="img/<?php echo $data['foto'] ?>" class="img-circle img-fluid rounded-circle mr-2" width="40" alt="User" /></a>
            <div class="d-flex align-items-center justify-content-center text-white mr-3" class="name"> Hallo, <?php echo  $data['nama']; ?></div>

            <!-- Nav Item - User Information -->
            <li class="nav-item dropdown no-arrow">

              <div class="top-menu">
                <ul class="nav pull-right top-menu">

                  <li>
                    <!-- Button trigger modal -->
                    <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#exampleModal">
                      Logout
                    </button>

                    <!-- Modal -->
                    <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                      <div class="modal-dialog" role="document">
                        <div class="modal-content">
                          <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel"></h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                              <span aria-hidden="true">&times;</span>
                            </button>
                          </div>
                          <div class="modal-body">
                            Apakah Anda Ingin Logout
                          </div>
                          <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Tidak</button>
                            <a href="logout.php"><button type="button" class="btn btn-secondary">Benar</button></a>
                          </div>
                        </div>
                      </div>
                    </div>
                  </li>
                  <!-- <a onclick="return confirm('Apakah anda yakin akan logout?')" class="btn btn-danger" class="logout" href="logout.php"><i class="fas fa-power-off" style="margin-right: 5px;"></i>Logout</a></li> -->
                </ul>
              </div>

            </li>

          </ul>

        </nav>
        <!-- End of Topbar -->

        <!-- Begin Page Content -->
        <div class="container-fluid">

          <section class="content">
            <style>
              h1 {
                text-shadow: 3px 3px #000000;
              }
            </style>
            <center>
              <h1 class="font-weight-bold border-info rounded text-dark">
                <font face="Tahoma"> 
              </h1>
              </font>
            </center>
            <?php
            $page = $_GET['page'];
            $aksi = $_GET['aksi'];


            if ($page == "akun") {
              if ($aksi == "") {
                include "page/akun/pengguna.php";
              }
              if ($aksi == "tambahpengguna") {
                include "page/akun/tambahpengguna.php";
              }
              if ($aksi == "ubahpengguna") {
                include "page/akun/ubahpengguna.php";
              }

              if ($aksi == "hapuspengguna") {
                include "page/akun/hapuspengguna.php";
              }
            }




            if ($page == "kategori") {
              if ($aksi == "tambahkategori") {
                include "page/kategori/tambahkategori.php";
              }
            }

            if ($page == "satuanbarang") {
              if ($aksi == "tambahsatuan") {
                include "page//satuanbarang/tambahsatuan.php";
              }
            }




            if ($page == "part_masuk") {
              if ($aksi == "") {
                include "page/part_masuk/partmasuk.php";
              }
              if ($aksi == "tambahpartmasuk") {
                include "page/part_masuk/tambahpartmasuk.php";
              }
              if ($aksi == "ubahpartmasuk") {
                include "page/part_masuk/ubahpartmasuk.php";
              }

              if ($aksi == "hapuspartmasuk") {
                include "page/part_masuk/hapuspartmasuk.php";
              }
            }


            if ($page == "master_part") {
              if ($aksi == "") {
                include "page/master_part/masterpart.php";
              }
              if ($aksi == "tambahpart") {
                include "page/master_part/tambahpart.php";
              }
              if ($aksi == "ubahpart") {
                include "page/master_part/ubahpart.php";
              }

              if ($aksi == "hapuspart") {
                include "page/master_part/hapuspart.php";
              }
            }


            if ($page == "part_keluar") {
              if ($aksi == "") {
                include "page/part_keluar/partkeluar.php";
              }
              if ($aksi == "tambahkeluar") {
                include "page/part_keluar/tambahkeluar.php";
              }

              if ($aksi == "hapuspartkeluar") {
                include "page/part_keluar/hapuspartkeluar.php";
              }
            }

            if ($page == "laporan_partmasuk") {
              if ($aksi == "") {
                include "page/laporan/laporan_partmasuk.php";
              }
            }

            if ($page == "laporan_masterpart") {
              if ($aksi == "") {
                include "page/laporan/laporan_masterpart.php";
              }
            }
            if ($page == "laporan_partkeluar") {
              if ($aksi == "") {
                include "page/laporan/laporan_partkeluar.php";
              }
            }
            if($page == "laporan_pemesanan"){
              if($aksi == ""){
                include "page/laporan/laporan_pemesanan.php";
              } 
            }

            if ($page == "pemesanan") {
              if ($aksi == "") {
                include "page/pemesanan/pemesanan.php";
              }
              if ($aksi == "hapuspesan") {
                include "page/pemesanan/hapuspesan.php";
              }
            }




            if ($page == "") {
              include "home.php";
            }
            if ($page == "home") {
              include "home.php";
            }
            ?>


          </section>


        </div>
        <!-- End of Main Content -->
        <br><br><br><br><br><br><br><br>
        <!-- Footer -->
        <!-- <footer class="sticky-footer bg-white">
        <div class="container my-auto">
          <div class="copyright text-center my-auto">
            <span>Copyright &copy; 2022 . Sistem Informasi Inventory Barang</span>
          </div>
        </div>
      </footer> -->
        <!-- End of Footer -->

      </div>
      <!-- End of Content Wrapper -->

    </div>
    <!-- End of Page Wrapper -->
  </div>

  <!-- Scroll to Top Button-->
  <a class="scroll-to-top rounded" href="#page-top">
    <i class="fas fa-angle-up"></i>
  </a>

  <!-- Logout Modal-->

  <!-- Bootstrap core JavaScript-->
  <script src="vendor/jquery/jquery.min.js"></script>
  <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

  <!-- Core plugin JavaScript-->
  <script src="vendor/jquery-easing/jquery.easing.min.js"></script>

  <!-- Custom scripts for all pages-->
  <script src="js/sb-admin-2.min.js"></script>

  <!-- Page level plugins -->
  <script src="vendor/datatables/jquery.dataTables.min.js"></script>
  <script src="vendor/datatables/dataTables.bootstrap4.min.js"></script>

  <!-- Page level custom scripts -->
  <script src="js/demo/datatables-demo.js"></script>

  <!--script for this page-->
  <script>
    jQuery(document).ready(function($) {
      $('#cmb_part').change(function() { // Jika Select Box id provinsi dipilih
        var tamp = $(this).val(); // Ciptakan variabel provinsi
        $.ajax({
          type: 'POST', // Metode pengiriman data menggunakan POST
          url: 'page/part_masuk/get_barang.php', // File yang akan memproses data
          data: 'tamp=' + tamp, // Data yang akan dikirim ke file pemroses
          success: function(data) { // Jika berhasil
            $('.tampung').html(data); // Berikan hasil ke id kota
          }


        });
      });
    });
  </script>


  <script>
    jQuery(document).ready(function($) {
      $('#cmb_part').change(function() { // Jika Select Box id provinsi dipilih
        var tamp = $(this).val(); // Ciptakan variabel provinsi
        $.ajax({
          type: 'POST', // Metode pengiriman data menggunakan POST
          url: 'page/part_masuk/get_satuan.php', // File yang akan memproses data
          data: 'tamp=' + tamp, // Data yang akan dikirim ke file pemroses
          success: function(data) { // Jika berhasil
            $('.tampung1').html(data); // Berikan hasil ke id kota
          }


        });
      });
    });
  </script>

  <script type="text/javascript">
    jQuery(document).ready(function($) {
      $(function() {
        $('#Myform1').submit(function() {
          $.ajax({
            type: 'POST',
            url: 'page/laporan/export_laporan_partmasuk_excel.php',
            data: $(this).serialize(),
            success: function(data) {
              $(".tampung1").html(data);
              $('.table').DataTable();

            }
          });

          return false;
          e.preventDefault();
        });
      });
    });
  </script>


  <script type="text/javascript">
    jQuery(document).ready(function($) {
      $(function() {
        $('#Myform2').submit(function() {
          $.ajax({
            type: 'POST',
            url: 'page/laporan/export_laporan_partkeluar_excel.php',
            data: $(this).serialize(),
            success: function(data) {
              $(".tampung2").html(data);
              $('.table').DataTable();

            }
          });

          return false;
          e.preventDefault();
        });
      });
    });
  </script>






</body>

</html>