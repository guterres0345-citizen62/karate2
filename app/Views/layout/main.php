<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Focus - Admin</title>
    <!-- Favicon icon -->
    <link rel="icon" type="image/png" sizes="16x16" href="<?=base_url()?>public/theme/images/favicon.png">
    <link rel="stylesheet" href="<?=base_url()?>public/theme/vendor/owl-carousel/css/owl.carousel.min.css">
    <link rel="stylesheet" href="<?=base_url()?>public/theme/vendor/owl-carousel/css/owl.theme.default.min.css">
    <link href="<?=base_url()?>public/theme/vendor/jqvmap/css/jqvmap.min.css" rel="stylesheet">
    <link href="<?=base_url()?>public/theme/css/style.css" rel="stylesheet">
    <link href="<?=base_url()?>public/theme/vendor/datatables/css/jquery.dataTables.min.css" rel="stylesheet">
    <link href="<?=base_url()?>public/theme/css/style.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    

</head>

<body>

    <!--*******************
        Preloader start
    ********************-->
    <div id="preloader">
        <div class="sk-three-bounce">
            <div class="sk-child sk-bounce1"></div>
            <div class="sk-child sk-bounce2"></div>
            <div class="sk-child sk-bounce3"></div>
        </div>
    </div>
    <!--*******************
        Preloader end
    ********************-->


    <!--**********************************
        Main wrapper start
    ***********************************-->
    <div id="main-wrapper">

        <!--**********************************
            Nav header start
        ***********************************-->
        <div class="nav-header">
            <a href="index.html" class="brand-logo">
                <img class="logo-abbr" src="<?=base_url()?>public/theme/images/logo.png" alt="">
                <img class="logo-compact" src="<?=base_url()?>public/theme/images/logo-text.png" alt="">
                <img class="brand-title" src="<?=base_url()?>public/theme/images/logo-text.png" alt="">
            </a>

            <div class="nav-control">
                <div class="hamburger">
                    <span class="line"></span><span class="line"></span><span class="line"></span>
                </div>
            </div>
        </div>
        <!--**********************************
            Nav header end
        ***********************************-->

        <!--**********************************
            Header start
        ***********************************-->
         <div class="header">
            <div class="header-content">
                <nav class="navbar navbar-expand">
                    <div class="collapse navbar-collapse justify-content-between">
                        <div class="header-left">
                            <div class="search_bar dropdown">
                                <span class="search_icon p-3 c-pointer" data-toggle="dropdown">
                                    <i class="mdi mdi-magnify"></i>
                                </span>
                                <div class="dropdown-menu p-0 m-0">
                                    <form>
                                        <input class="form-control" type="search" placeholder="Search" aria-label="Search">
                                    </form>
                                </div>
                            </div>
                        </div>

                        <ul class="navbar-nav header-right">
                            <li class="nav-item dropdown notification_dropdown">
                                <a class="nav-link" href="#" role="button" data-toggle="dropdown">
                                    <i class="mdi mdi-bell"></i>
                                    <div class="pulse-css"></div>
                                </a>
                                <div class="dropdown-menu dropdown-menu-right">
                                    <ul class="list-unstyled">
                                        <li class="media dropdown-item">
                                            <span class="success"><i class="ti-user"></i></span>
                                            <div class="media-body">
                                                <a href="#">
                                                    <p><strong>Admin</strong> Acces <strong></strong> Successfully
                                                    </p>
                                                </a>
                                            </div>
                                            <span class="notify-time">3:20 am</span>
                                        </li>
                                    </ul>
                                    <a class="all-notification" href="#">See all notifications <i
                                            class="ti-arrow-right"></i></a>
                                </div>
                            </li>
                            <li class="nav-item dropdown header-profile">
                                <a class="nav-link" href="#" role="button" data-toggle="dropdown">
                                    <i class="mdi mdi-account"></i>
                                </a>
                                <div class="dropdown-menu dropdown-menu-right">
                                    <a href="#" class="dropdown-item">
                                        <i class="icon-user"></i>
                                        <span class="ml-2">Profile </span>
                                    </a>
                                    <a href="#" class="dropdown-item">
                                        <i class="icon-envelope-open"></i>
                                        <span class="ml-2">Inbox </span>
                                    </a>
                                    <a href=<?= base_url('auth/logout') ?> class="dropdown-item">
                                        <i class="icon-key"></i>
                                        <span class="ml-2">Logout </span>
                                    </a>
                                </div>
                            </li>
                        </ul>
                    </div>
                </nav>
            </div>
        </div>

        <!--**********************************
            Header end ti-comment-alt
        ***********************************-->

        <!--**********************************
            Sidebar start
        ***********************************-->

    <!-- Sidebar -->
    <div class="quixnav">
        <div class="quixnav-scroll">
            <ul class="metismenu" id="menu">

                <li class="nav-label first">MAIN MENU</li>

                <li>
                    <a href="<?= base_url('dojo') ?>">
                     <i class="icon icon-book-open-2"></i>
                        <span class="nav-text">Dadus Dojo</span>
                    </a>
                </li>

                <li>
                    <a href="<?= base_url('atleta') ?>">
                        <i class="icon icon-book-open-2"></i>
                        <span class="nav-text">Dadus Atleta</span>
                    </a>
                </li>

                <li>
                    <a href="<?= base_url('treinador') ?>">
                        <i class="icon icon-book-open-2"></i>
                        <span class="nav-text">Dadus Treinador</span>
                    </a>
                </li>

                <li>
                    <a href="<?= base_url('competisaun') ?>">
                        <i class="icon icon-book-open-2"></i>
                        <span class="nav-text">Dadus Competisaun</span>
                    </a>
                </li>

                <li>
                    <a href="<?= base_url('participacao') ?>">
                        <i class="icon icon-book-open-2"></i>
                        <span class="nav-text">Dadus Partisipasaun</span>
                    </a>
                </li>
                 <li>
                    <a href="<?= base_url('ezame_kyu') ?>">
                        <i class="icon icon-book-open-2"></i>
                        <span class="nav-text">Dadus Ezame</span>
                    </a>
                </li>

                <li>
                    <a href="<?= base_url('atletalup') ?>">
                        <i class="icon icon-book-open-2"></i>
                        <span class="nav-text">Dadus Atleta AseaGames</span>
                    </a>
                </li>

            </ul>
        </div>
    </div>

    <!-- Content -->
    <div class="content-body">
        <?= $this->renderSection('content') ?>
    </div>

    <!-- Footer -->
    <div class="footer">
            <div class="copyright">
                <p>Copyright © Designed &amp; Developed by <a href="#" target="_blank">Jovalgio</a> 2026</p>
                <p>Distributed by <a href="https://themewagon.com/" target="_blank">JHSX</a></p> 
            </div>
        </div>

</div>

<!-- Scripts -->
<script src="<?=base_url()?>public/theme/vendor/global/global.min.js"></script>
<script src="<?=base_url()?>public/theme/js/quixnav-init.js"></script>
<script src="<?=base_url()?>public/theme/js/custom.min.js"></script>
<script src="<?=base_url()?>public/theme/vendor/datatables/js/jquery.dataTables.min.js"></script>
<script src="<?=base_url()?>public/theme/js/plugins-init/datatables.init.js"></script>

</body>
</html>
