<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Flexy Free Bootstrap Admin Template by WrapPixel</title>
  <link rel="shortcut icon" type="image/png" href="<?= BASEURLKU ?>assets/images/logos/favicon.png" />
  <link rel="stylesheet" href="<?= BASEURLKU ?>assets/css/styles.min.css" />
  <script src="<?= BASEURLKU ?>assets/libs/jquery/dist/jquery.min.js"></script>
  <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">

<!-- DataTables JS -->
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
</head>

<body>
  <!--  Body Wrapper -->
  <div class="page-wrapper" id="main-wrapper" data-layout="vertical" data-navbarbg="skin6" data-sidebartype="full"
    data-sidebar-position="fixed" data-header-position="fixed">
    <!-- Sidebar Start -->
    <aside class="left-sidebar" style="margin-top: -50px" data-sidebarbg="skin6">
      <!-- Sidebar scroll-->
      <div>
        <div class="brand-logo d-flex align-items-center justify-content-between">
          <a href="<?= BASEURLKU ?>dashboard" class="text-nowrap logo-img">
            <img src="<?= BASEURLKU ?>assets/images/logos/logo.svg" alt="" />
          </a>
          <div class="close-btn d-xl-none d-block sidebartoggler cursor-pointer" id="sidebarCollapse">
            <i class="ti ti-x fs-6"></i>
          </div>
        </div>
        <!-- Sidebar navigation-->
        <nav class="sidebar-nav scroll-sidebar" data-simplebar="">
          <ul id="sidebarnav">
            <li class="sidebar-item">
              <a class="sidebar-link" href="<?= BASEURLKU ?>dashboard" aria-expanded="false">
                <i class="ti ti-home"></i>
                <span class="hide-menu">Dashboard</span>
              </a>
            </li>
            <!-- ---------------------------------- -->
            <!-- Dashboard -->
            <!-- ---------------------------------- -->
            <?php if (isset($_SESSION['role_id']) && $_SESSION['role_id'] == 1): ?>
            <li class="sidebar-item">
              <a class="sidebar-link justify-content-between"  
                href="<?= BASEURLKU ?>guru" aria-expanded="false">
                <div class="d-flex align-items-center gap-3">
                  <span class="d-flex">
                    <i class="ti ti-users"></i>
                  </span>
                  <span class="hide-menu">Guru</span>
                </div>
              </a>
            </li>
            <li class="sidebar-item">
              <a class="sidebar-link justify-content-between"  
                href="<?= BASEURLKU ?>siswa" aria-expanded="false">
                <div class="d-flex align-items-center gap-3">
                  <span class="d-flex">
                    <i class="ti ti-school"></i>
                  </span>
                  <span class="hide-menu">Siswa</span>
                </div>
                
              </a>
            </li>
            <li class="sidebar-item">
              <a class="sidebar-link justify-content-between" href="<?= BASEURLKU ?>kelas" aria-expanded="false">
                <div class="d-flex align-items-center gap-3">
                  <span class="d-flex">
                    <i class="ti ti-layout-grid"></i>
                  </span>
                  <span class="hide-menu">Kelas</span>
                </div>
                
              </a>
            </li>
            <li class="sidebar-item">
              <a class="sidebar-link justify-content-between" href="<?= BASEURLKU ?>mapel" aria-expanded="false">
                <div class="d-flex align-items-center gap-3">
                  <span class="d-flex">
                    <i class="ti ti-notebook"></i>
                  </span>
                  <span class="hide-menu">Mata Pelajaran</span>
                </div>
                
              </a>
            </li>
            <li class="sidebar-item">
              <a class="sidebar-link justify-content-between" href="<?= BASEURLKU ?>tahun-ajaran" aria-expanded="false">
                <div class="d-flex align-items-center gap-3">
                  <span class="d-flex">
                    <i class="ti ti-notebook"></i>
                  </span>
                  <span class="hide-menu">Tahun Ajaran</span>
                </div>
                
              </a>
            </li>
            <li class="sidebar-item">
              <a class="sidebar-link justify-content-between" href="<?= BASEURLKU ?>jadwal" aria-expanded="false">
                <div class="d-flex align-items-center gap-3">
                  <span class="d-flex">
                    <i class="ti ti-graph"></i>
                  </span>
                  <span class="hide-menu">Jadwal Pelajaran</span>
                </div>
                
              </a>
            </li>
            <?php endif; ?>
            <?php if (isset($_SESSION['role_id']) && $_SESSION['role_id'] == 2): ?>
              <li class="sidebar-item">
                <a class="sidebar-link justify-content-between" href="<?= BASEURLKU ?>jadwal-saya" aria-expanded="false">
                  <div class="d-flex align-items-center gap-3">
                    <span class="d-flex">
                      <i class="ti ti-layout-grid"></i>
                    </span>
                    <span class="hide-menu">Jadwal Pelajaran</span>
                  </div>
                </a>
              </li>
              <li class="sidebar-item">
                <a class="sidebar-link justify-content-between" href="<?= BASEURLKU ?>kelas-saya" aria-expanded="false">
                  <div class="d-flex align-items-center gap-3">
                    <span class="d-flex">
                      <i class="ti ti-layout-grid"></i>
                    </span>
                    <span class="hide-menu">Kelas</span>
                  </div>
                  
                </a>
              </li>
              <li class="sidebar-item">
                <a class="sidebar-link justify-content-between" href="<?= BASEURLKU ?>nilai-pelajaran" aria-expanded="false">
                  <div class="d-flex align-items-center gap-3">
                    <span class="d-flex">
                      <i class="ti ti-align-box-bottom-center"></i>
                    </span>
                    <span class="hide-menu">Nilai</span>
                  </div>
                  
                </a>
              </li>
            <?php endif; ?>
            <?php if (isset($_SESSION['role_id']) && $_SESSION['role_id'] == 3): ?>
              <li class="sidebar-item">
                <a class="sidebar-link justify-content-between" href="<?=BASEURLKU ?>nilaiku" aria-expanded="false">
                  <div class="d-flex align-items-center gap-3">
                    <span class="d-flex">
                      <i class="ti ti-align-box-bottom-center"></i>
                    </span>
                    <span class="hide-menu">Nilai</span>
                  </div>
                  
                </a>
              </li>
            <?php endif; ?>
          </ul>
        </nav>
        <!-- End Sidebar navigation -->
      </div>
      <!-- End Sidebar scroll-->
    </aside>
    <!--  Sidebar End -->
    <!--  Main wrapper -->
    <div class="body-wrapper">
      <!--  Header Start -->
      <header class="app-header" style="margin-top: -50px">
        <nav class="navbar navbar-expand-lg navbar-light">
          <div class="navbar-collapse justify-content-end px-0" id="navbarNav">
            <ul class="navbar-nav flex-row ms-auto align-items-center justify-content-end">
               
                <li class="nav-item dropdown d-flex align-items-center">
                <span class="me-2 fw-bold">
                    <?= isset($_SESSION['username']) ? htmlspecialchars($_SESSION['username']) : 'User'; ?>
                </span>
                <a class="nav-link" href="javascript:void(0)" id="drop2" data-bs-toggle="dropdown"
                  aria-expanded="false">
                  <img src="./assets/images/profile/user-1.jpg" alt="" width="35" height="35" class="rounded-circle">
                </a>
                <div class="dropdown-menu dropdown-menu-end dropdown-menu-animate-up" aria-labelledby="drop2">
                  <div class="message-body">
                    <a href="javascript:void(0)" class="d-flex align-items-center gap-2 dropdown-item">
                      <i class="ti ti-user fs-6"></i>
                      <p class="mb-0 fs-3">My Profile</p>
                    </a>
                    <a href="javascript:void(0)" class="d-flex align-items-center gap-2 dropdown-item">
                      <i class="ti ti-mail fs-6"></i>
                      <p class="mb-0 fs-3">My Account</p>
                    </a>
                    <a href="javascript:void(0)" class="d-flex align-items-center gap-2 dropdown-item">
                      <i class="ti ti-list-check fs-6"></i>
                      <p class="mb-0 fs-3">My Task</p>
                    </a>
                    <a href="<?= BASEURLKU ?>logout" class="btn btn-outline-primary mx-3 mt-2 d-block">Logout</a>
                  </div>
                </div>
              </li>
            </ul>
          </div>
        </nav>
      </header>
      <!--  Header End -->
      <div class="body-wrapper-inner" style="margin-top: -50px">
        <?= $this->renderSection('content') ?>
      </div>
    </div>
  </div>
  <script src="<?= BASEURLKU ?>assets/libs/jquery/dist/jquery.min.js"></script>
  <script src="<?= BASEURLKU ?>assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
  <script src="<?= BASEURLKU ?>assets/js/sidebarmenu.js"></script>
  <script src="<?= BASEURLKU ?>assets/js/app.min.js"></script>
  <script src="<?= BASEURLKU ?>assets/libs/apexcharts/dist/apexcharts.min.js"></script>
  <script src="<?= BASEURLKU ?>assets/libs/simplebar/dist/simplebar.js"></script>
  <script src="<?= BASEURLKU ?>assets/js/dashboard.js"></script>
  <!-- solar icons -->
  <script src="https://cdn.jsdelivr.net/npm/iconify-icon@1.0.8/dist/iconify-icon.min.js"></script>
</body>

</html>