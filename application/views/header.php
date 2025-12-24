<?php 
$user = $this->db->get_where("users",["id" => $_SESSION['uid']])->row();
?>
<!DOCTYPE html>

<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
    <meta name="description" content="">
    <meta name="keywords" content="">
    <meta name="author" content="">
    <meta name="robots" content="noindex, nofollow">
    <title>NIT Polytechnic - Staff Leave Management</title>


    <!-- Apple Touch Icon -->
    <link rel="apple-touch-icon" sizes="180x180" href="/build/favicon.ico">

    <!-- Favicon -->
    <link rel="shortcut icon" type="image/x-icon" href="/build/favicon.ico">

    

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="/build/css/bootstrap.min.css">


    <!-- Fancybox CSS -->
    <link rel="stylesheet" href="/build/plugins/fancybox/jquery.fancybox.min.css">

    <!-- Feather CSS -->
    <link rel="stylesheet" href="/build/plugins/icons/feather/feather.css">

    <!-- Tabler Icon CSS -->
    <link rel="stylesheet" href="/build/plugins/icons/bootstrap/bootstrap-icons.min.css">

    <!-- Tabler Icon CSS -->
    <link rel="stylesheet" href="/build/plugins/tabler-icons/tabler-icons.css">


    <!-- Select2 CSS -->
    <link rel="stylesheet" href="/build/plugins/select2/css/select2.min.css">



    <!-- Fontawesome CSS -->
    <link rel="stylesheet" href="/build/plugins/fontawesome/css/fontawesome.min.css">
    <link rel="stylesheet" href="/build/plugins/fontawesome/css/all.min.css">

    <!-- Color Picker Css -->
    <link rel="stylesheet" href="/build/plugins/flatpickr/flatpickr.min.css">
    <link rel="stylesheet" href="/build/plugins/@simonwep/pickr/themes/nano.min.css">

    <!-- Daterangepikcer CSS -->
    <link rel="stylesheet" href="/build/plugins/daterangepicker/daterangepicker.css">

    <!-- Owl carousel CSS -->
    <link rel="stylesheet" href="/build/css/owl.carousel.min.css">

    <!-- Datatable CSS -->
    <link rel="stylesheet" href="/build/css/dataTables.bootstrap5.min.css">

    <!-- Player CSS -->
    <link rel="stylesheet" href="/build/css/plyr.css">

    <!-- Owl Carousel -->
    <link rel="stylesheet" href="/build/plugins/owlcarousel/owl.carousel.min.css">

    <!-- Summernote CSS -->
    <link rel="stylesheet" href="/build/plugins/summernote/summernote-lite.min.css">

    <!-- Datetimepicker CSS -->
    <link rel="stylesheet" href="/build/css/bootstrap-datetimepicker.min.css">

    <!-- Select2 CSS -->
    <link rel="stylesheet" href="/build/plugins/select2/css/select2.min.css">

    <!-- Dragula CSS -->
    <link rel="stylesheet" href="/build/plugins/dragula/css/dragula.min.css">

    <!-- ChartC3 CSS -->
    <link rel="stylesheet" href="/build/plugins/c3-chart/c3.min.css">

    <!-- Bootstrap Tagsinput CSS -->
    <link rel="stylesheet" href="/build/plugins/bootstrap-tagsinput/bootstrap-tagsinput.css">

    <!-- Rangeslider CSS -->
    <link rel="stylesheet" href="/build/plugins/ion-rangeslider/css/ion.rangeSlider.min.css">


    <!-- Morris CSS -->
    <link rel="stylesheet" href="/build/plugins/morris/morris.css">

    <!-- Material CSS -->
    <link rel="stylesheet" href="/build/plugins/material/materialdesignicons.css">

    <!-- Pe7 CSS -->
    <link rel="stylesheet" href="/build/plugins/icons/pe7/pe-icon-7.css">



    <link rel="stylesheet" href="/build/plugins/flatpickr/flatpickr.css" />
    <link rel="stylesheet" href="/build/plugins/bootstrap-datepicker/bootstrap-datepicker.css" />
    <link rel="stylesheet" href="/build/plugins/jquery-timepicker/jquery-timepicker.css" />
    <link rel="stylesheet" href="/build/plugins/pickr/pickr-themes.css" />


    <!-- Pe7 CSS -->
    <link rel="stylesheet" href="/build/plugins/icons/typicons/typicons.css">

    <!-- Pe7 CSS -->
    <link rel="stylesheet" href="/build/plugins/icons/flags/flags.css">

    <!-- Pe7 CSS -->
    <link rel="stylesheet" href="/build/plugins/icons/weather/weathericons.css">

    <!-- Main CSS -->
    <link rel="stylesheet" href="/build/css/style.css">
    
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" />
</head>

<body>





<style>
    .user-menu.nav-list i.ti {
    font-size: 25px !important;
}

.avatar.avatar-sm {
    width: 2rem;
    height: 2rem !important;
    line-height: 3rem;
    font-size: 0.65rem;
}

@media (max-width: 991.98px) {
    .sidebar .sidebar-logo {
        display: none !important;
    }
}

.dt-buttons{
    position: absolute;
    margin-top: 20px;
    margin-left: 20px !important;
    display: none;
}

.pagination{
        position: absolute !important;
    right: 0 !important;
    margin-top: -50px !important;
    margin-right: 20px !important;
}

div.dataTables_wrapper div.dataTables_info{
        padding: 15px 20px;
}

.dataTables_wrapper.dt-bootstrap5.no-footer.table-responsive .dt-buttons{
    display: block !important;
}

#DataTables_Table_0_filter > label > input{
    margin-right: 20px !important;
}
</style>




    <!-- Main Wrapper -->
    <div class="main-wrapper">

        <!-- Header -->
        <div class="header">
            <div class="main-header">

                <div class="header-left">
                    <a href="/" class="logo">
                        <img src="/build/logo.png" alt="Logo" class="w-25">
                    </a>
                    <a href="/" class="dark-logo">
                        <img src="/build/logo.png" alt="Logo" class="w-25">
                    </a>
                </div>

                <a id="mobile_btn" class="mobile_btn" href="#sidebar">
                    <span class="bar-icon">
                <span></span>
                    <span></span>
                    <span></span>
                    </span>
                </a>

                <div class="header-user">
                    <div class="nav user-menu nav-list">

                        <div class="me-auto d-flex align-items-center" id="header-search">
                            <!--<a id="toggle_btn" href="javascript:void(0);" class="btn btn-menubar me-1">-->
                            <!--    <i class="ti ti-arrow-bar-to-left"></i>-->
                            <!--</a>-->
                            
                           
                        </div>


                        <div class="d-flex align-items-center gap-3">
                            <div class="me-1">
                                <a href="#" class="btn btn-menubar btnFullscreen">
                                    <i class="ti ti-maximize"></i>
                                </a>
                            </div>
                            
                            <!--<div class="me-1 notification_item">-->
                            <!--    <a href="#" class="btn btn-menubar position-relative me-1" id="notification_popup" data-bs-toggle="dropdown">-->
                            <!--        <i class="ti ti-bell"></i>-->
                            <!--        <span class="notification-status-dot"></span>-->
                            <!--    </a>-->
                            <!--    <div class="dropdown-menu dropdown-menu-end notification-dropdown p-4">-->
                            <!--        <div class="d-flex align-items-center justify-content-between border-bottom p-0 pb-3 mb-3">-->
                            <!--            <h4 class="notification-title">Notifications (0)</h4>-->
                            <!--            <div class="d-flex align-items-center">-->
                                            
                                            
                            <!--            </div>-->
                            <!--        </div>-->
                            <!--        <div class="noti-content">-->
                            <!--            <div class="d-flex flex-column">-->
                                            <!--<div class="border-bottom mb-3 pb-3">-->
                                            <!--    <a href="/activity">-->
                                            <!--        <div class="d-flex">-->
                                            <!--            <span class="avatar avatar-lg me-2 flex-shrink-0">-->
                                            <!--        <img src="/build/img/profiles/avatar-27.jpg" alt="Profile">-->
                                            <!--    </span>-->
                                            <!--            <div class="flex-grow-1">-->
                                            <!--                <p class="mb-1"><span class="text-dark fw-semibold">Shawn</span> performance in Math is below the threshold.</p>-->
                                            <!--                <span>Just Now</span>-->
                                            <!--            </div>-->
                                            <!--        </div>-->
                                            <!--    </a>-->
                                            <!--</div>-->
                                            
                            <!--                <center><p>No Notifications Found</p></center>-->
                                    
                                            
                            <!--            </div>-->
                            <!--        </div>-->
                                    
                            <!--    </div>-->
                            <!--</div>-->
                            <div class="dropdown profile-dropdown">
                                <a href="javascript:void(0);" class="dropdown-toggle d-flex align-items-center" data-bs-toggle="dropdown">
                                    <span class="avatar avatar-sm online">
                                <img src="/build/profile.png" alt="Img" class="img-fluid rounded-circle">
                            </span>
                                </a>
                                <div class="dropdown-menu shadow-none">
                                    <div class="card mb-0">
                                        <div class="card-header">
                                            <div class="d-flex align-items-center">
                                                <span class="avatar avatar-lg me-2 avatar-rounded">
                                            <img src="/build/profile.png" alt="img">
                                        </span>
                                                <div>
                                                    <h5 class="mb-0"><?php echo $user->name; ?></h5>
                                                    <p class="fs-12 fw-medium mb-0"><a href="mailto:<?php echo $user->email; ?>" ><?php echo $user->email; ?></a></p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="card-body py-1">
                                            <a class="dropdown-item d-inline-flex align-items-center p-0 py-1" href="/home/change_password">
                                                <i class="ti ti-lock me-1" style="font-size: 18px !important;"></i>Change Password
                                            </a>
                                          
                                             <a class="dropdown-item d-inline-flex align-items-center p-0 py-2" href="/home/logout">
                                                <i class="ti ti-login me-2" style="font-size: 18px !important;"></i>Logout
                                            </a>
                                        </div>
                                     
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Mobile Menu -->
                <div class="dropdown mobile-user-menu">
                    <a href="javascript:void(0);" class="nav-link dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false"><i class="fa fa-ellipsis-v"></i></a>
                    <div class="dropdown-menu dropdown-menu-end">
                        <a class="dropdown-item" href="/home/change_password">Change Password</a>
                       
                        <a class="dropdown-item" href="/home/logout">Logout</a>
                    </div>
                </div>
                <!-- /Mobile Menu -->

            </div>

        </div>
        <!-- /Header -->
        <!-- Sidebar -->
        <div class="sidebar" id="sidebar">
            <!-- Logo -->
            <div class="sidebar-logo py-0 d-flex justify-content-center">
                <center>
                <a href="/" class="logo logo-normal">
                    <img src="/build/logo.png" alt="Logo" class="w-50">
                </a>
                <a href="/" class="logo-small">
                    <img src="/build/logo.png" alt="Logo" class="w-50">
                </a>
                <a href="/" class="dark-logo">
                    <img src="/build/logo.png" alt="Logo" class="w-50">
                </a>
                </center>
            </div>
            
            <div class="sidebar-inner slimscroll">
                <div id="sidebar-menu" class="sidebar-menu">
                    <ul>
                        <li class="menu-title"><span>MAIN MENU</span></li>
                        <li>
                            <ul>
                                <li class="menu <?php if($page == "home") { echo "active"; } ?>">
                                    <a href="/" class="">
                                        <i class="ti ti-smart-home"></i>
                                        <span>Dashboard</span>
                                       
                                    
                                    </a>
                                </li>
                                
                                <?php if($user->role == 1 || $user->role == 2) : ?>
                                <li class="menu <?php if($page == "users") { echo "active"; } ?>">
                                    
                                    <a href="/home/users" class="">
                                        <i class="ti ti-users"></i><span>Users</span>
                                    </a>
                                </li>
                              
                                 <li class="menu <?php if($page == "leave_requests") { echo "active"; } ?>">
                                    <a href="/home/leave_requests" class="">
                                        <i class="ti ti-door-exit"></i><span>Leave Requests</span>
                                    </a>
                                </li>
                                
                                 <?php endif; ?>
                                 
                                 
                                 <?php if($user->role == 1) : ?>
                                <li class="menu <?php if($page == "departments") { echo "active"; } ?>">
                                    <a href="/home/departments" class="">
                                        <i class="ti ti-building"></i><span>Departments</span>
                                    </a>
                                    
                                </li>
                                <?php endif; ?>
                                
                                 <?php if($user->role == 2 || $user->role == 3) : ?>
                                
                                 <li class="menu <?php if($page == "leaves") { echo "active"; } ?>">
                                    <a href="/home/leaves" class="">
                                        <i class="ti ti-wallpaper"></i><span>Leaves</span>
                                    </a>
                                </li>
                                
                                <?php endif; ?>
                                
                                
                                 <?php if($user->role == 2 || $user->role == 3) : ?>
                                
                                 <li class="menu <?php if($page == "compensations") { echo "active"; } ?>">
                                    <a href="/home/compensations" class="">
                                        <i class="ti ti-components"></i><span>Compensations</span>
                                    </a>
                                </li>
                                
                                <?php endif; ?>
                                
                                
                                
                                
                                <?php if($user->role == 1 || $user->role == 2) : ?>
                                
                                 <li class="menu <?php if($page == "compensation_requests") { echo "active"; } ?>">
                                    <a href="/home/compensation_requests" class="">
                                        <i class="ti ti-award"></i><span>Compensation Requests</span>
                                    </a>
                                </li>
                                
                                <?php endif; ?>
                                
                                 <?php if($user->role == 1) : ?>
                                <li class="menu <?php if($page == "settings") { echo "active"; } ?>">
                                    <a href="/home/settings" class="">
                                        <i class="ti ti-settings"></i><span>Settings</span>
                                    </a>
                                    
                                </li>
                                <?php endif; ?>
                               
                            </ul>
                        </li>
                        
                        
                    </ul>
                  
                </div>
            </div>
        </div>
        <!-- /Horizontal Menu -->





        <!-- Page Wrapper -->
        <div class="page-wrapper">
            <div class="content">
