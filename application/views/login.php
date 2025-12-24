<!DOCTYPE html>

	<html lang="en">

<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
	<meta name="description" content="">
	<meta name="keywords" content="">
	<meta name="author" content="">

	<title>NIT Polytechnic  - Staff Leave Management</title>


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
<link rel="stylesheet" href="/build/css/style.css"></head>


    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" />

<body class="bg-white">









<!-- Main Wrapper -->
<div class="main-wrapper">

    
    <div class="container-fuild">
    <div class="w-100 overflow-hidden position-relative flex-wrap d-block vh-100">
        <div class="row">
            <div class="col-lg-6">
                <div class="login-background position-relative d-lg-flex align-items-center justify-content-center d-none flex-wrap vh-100">
                    <div class="bg-overlay-img">
                        <img src="/build/img/bg/bg-01.png" class="bg-1" alt="Img">
                        <img src="/build/img/bg/bg-02.png" class="bg-2" alt="Img">
                        <img src="/build/img/bg/bg-03.png" class="bg-3" alt="Img">
                    </div>
                    <div class="authentication-card w-100">
                        <div class="authen-overlay-item border w-100">
                            <h1 class="text-white ">Simplifying leave management for a hassle-free workplace experience.</h1>
                            <div class="my-4 mx-auto authen-overlay-img">
                                <img src="/build/bg-img.png"  alt="Img">
                            </div>
                            <div>
                                <p class="text-white fs-20 fw-semibold text-center">Track, approve, and manage staff leaves with ease and efficiency.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 col-md-12 col-sm-12">
                <div class="row justify-content-center align-items-center vh-100 overflow-auto flex-wrap">
                    <div class="col-md-7 mx-auto vh-100">
                        <form action="/home/login" method="POST" class="vh-100">
                            <div class="vh-100 d-flex flex-column justify-content-center p-4 pb-0">
                                <div class=" mx-auto mb-3 text-center">
                                    <img src="/build/logo.png"
                                        class="img-fluid" alt="Logo">
                                </div>
                                <div class="">
                                    <div class="text-center mb-3">
                                        <h2 class="mb-2">Staff Leave Management</h2>
                                        <p class="mb-0">Sign in with your account for apply or track leaves</p>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Email Address</label>
                                        <div class="input-group">
                                            <input type="email" required name="email" placeholder="Email" class="form-control border-end-0 p-4">
                                            <span class="input-group-text border-start-0">
                                                <i class="ti ti-mail"></i>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Password</label>
                                        <div class="pass-group">
                                            <input type="password" required name="password" placeholder="Password" class="pass-input form-control p-4">
                                            <span class="ti toggle-password ti-eye-off"></span>
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-center justify-content-between mb-3">
                                        <div class="d-flex align-items-center">
                                            <div class="form-check form-check-md mb-0">
                                                <input class="form-check-input" id="remember_me" type="checkbox">
                                                <label for="remember_me" class="form-check-label mt-0">Remember Me</label>
                                            </div>
                                        </div>
                                        <div class="text-end">
                                            <a href="/home/forget_password" class="link-danger">Forgot Password?</a>
                                        </div>
                                    </div>
                                    
                                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>" />


                                    <div class="mb-3">
                                        <button type="submit" class="btn btn-primary w-100">Sign In</button>
                                    </div>
                                   
                                    
                                </div>
                                <div class="mt-5 pb-4 text-center">
                                    <p class="mb-0 text-gray-9">Copyright &copy; <?php echo date("Y"); ?> - NIT Polytechnic, Nagpur</p>
                                </div>
                            </div>
                        </form>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>


<script>
   window.onload = function()
   {
     
       
    <?php if(isset($_SESSION['alert'])) : ?>
      toastr.<?php echo $_SESSION['alert']['type']; ?>("<?php echo $_SESSION['alert']['msg']; ?>","",{timeOut: 2000, progressBar : true})
    <?php unset($_SESSION['alert']); endif; ?>
    
     
     try{
         
        $('#notice').modal('show');
         
     }catch(e){}
   }

    if(document.querySelector("html").getAttribute("class").includes("dark-style"))
     {
        document.querySelector("#app-logo").src = "/assets/logo-white.png";
     }
     
       
        
     
     function alertt(status,msg)
     {
         if(status == "success")
         {
             toastr.success(msg,"",{timeOut: 2000, progressBar : true})
         }
         
         if(status == "error")
         {
             toastr.error(msg,"",{timeOut: 2000, progressBar : true})
         }
         
     }

 </script>

 <style>
     .toast.toast-success{
         background-color: #28a745 !important;
     }
     
      .toast.toast-error{
         background-color: #dc3545 !important;
     }
     
      .toast.toast-warning{
         background-color: #ffc107 !important;
     }
     </style>



</div>
<!-- /Main Wrapper -->

<!-- jQuery -->
<script src="/build/js/jquery-3.7.1.min.js" type="70ae9f85bb5afb0de444b21d-text/javascript"></script>

<!-- Bootstrap Core JS -->
<script src="/build/js/bootstrap.bundle.min.js" type="70ae9f85bb5afb0de444b21d-text/javascript"></script>

<!-- Feather Icon JS -->
<script src="/build/js/feather.min.js" type="70ae9f85bb5afb0de444b21d-text/javascript"></script>

<!-- Slimscroll JS -->
<script src="/build/js/jquery.slimscroll.min.js" type="70ae9f85bb5afb0de444b21d-text/javascript"></script>

<!-- Summernote JS -->
<script src="/build/plugins/summernote/summernote-lite.min.js" type="70ae9f85bb5afb0de444b21d-text/javascript"></script>

<!-- Color Picker JS -->
<script src="/build/js/plyr-js.js" type="70ae9f85bb5afb0de444b21d-text/javascript"></script>
<script src="/build/plugins/@simonwep/pickr/pickr.es5.min.js" type="70ae9f85bb5afb0de444b21d-text/javascript"></script>

<!-- Datatable JS -->
<script src="/build/js/jquery.dataTables.min.js" type="70ae9f85bb5afb0de444b21d-text/javascript"></script>
<script src="/build/js/dataTables.bootstrap5.min.js" type="70ae9f85bb5afb0de444b21d-text/javascript"></script>	

<!-- Bootstrap Tagsinput JS -->
<script src="/build/plugins/bootstrap-tagsinput/bootstrap-tagsinput.js" type="70ae9f85bb5afb0de444b21d-text/javascript"></script>

<!-- Owl Carousel -->
<script src="/build/plugins/owlcarousel/owl.carousel.min.js" type="70ae9f85bb5afb0de444b21d-text/javascript"></script>

<!-- Daterangepikcer JS -->
<script src="/build/js/moment.js" type="70ae9f85bb5afb0de444b21d-text/javascript"></script>
<script src="/build/plugins/daterangepicker/daterangepicker.js" type="70ae9f85bb5afb0de444b21d-text/javascript"></script>


<!-- Fullcalendar JS -->
<script src="/build/plugins/fullcalendar/index.global.min.js" type="70ae9f85bb5afb0de444b21d-text/javascript"></script>
<script src="/build/plugins/fullcalendar/calendar-data.js" type="70ae9f85bb5afb0de444b21d-text/javascript"></script>

<!-- Datetimepicker JS -->
<script src="/build/js/bootstrap-datetimepicker.min.js" type="70ae9f85bb5afb0de444b21d-text/javascript"></script>

<!-- Select2 JS -->
<script src="/build/plugins/select2/js/select2.min.js" type="70ae9f85bb5afb0de444b21d-text/javascript"></script>

<!-- Theiastickysidebar JS -->
<script src="/build/plugins/theia-sticky-sidebar/theia-sticky-sidebar.min.js" type="70ae9f85bb5afb0de444b21d-text/javascript"></script>
<script src="/build/plugins/theia-sticky-sidebar/ResizeSensor.min.js" type="70ae9f85bb5afb0de444b21d-text/javascript"></script>

<!-- Owl Carousel JS -->
<script src="/build/js/owl.carousel.min.js" type="70ae9f85bb5afb0de444b21d-text/javascript"></script>














<!-- Slimscroll JS -->
<script src="/build/js/jquery.slimscroll.min.js" type="70ae9f85bb5afb0de444b21d-text/javascript"></script>







<!-- Sticky Sidebar JS -->
<script src="/build/plugins/theia-sticky-sidebar/ResizeSensor.js" type="70ae9f85bb5afb0de444b21d-text/javascript"></script>
<script src="/build/plugins/theia-sticky-sidebar/theia-sticky-sidebar.js" type="70ae9f85bb5afb0de444b21d-text/javascript"></script>







<!-- Fancybox JS -->
<script src="/build/plugins/fancybox/jquery.fancybox.min.js" type="70ae9f85bb5afb0de444b21d-text/javascript"></script>

<!-- Chart JS -->
<script src="/build/plugins/chartjs/chart.min.js" type="70ae9f85bb5afb0de444b21d-text/javascript"></script>
<script src="/build/plugins/chartjs/chart-data.js" type="70ae9f85bb5afb0de444b21d-text/javascript"></script>





<script src="/build/js/email.js" type="70ae9f85bb5afb0de444b21d-text/javascript"></script>
<script src="/build/js/kanban.js" type="70ae9f85bb5afb0de444b21d-text/javascript"></script>
<script src="/build/js/invoice.js" type="70ae9f85bb5afb0de444b21d-text/javascript"></script>
<script src="/build/js/projects.js" type="70ae9f85bb5afb0de444b21d-text/javascript"></script>
<script src="/build/js/add-comments.js" type="70ae9f85bb5afb0de444b21d-text/javascript"></script>
<script src="/build/js/file-manager.js" type="70ae9f85bb5afb0de444b21d-text/javascript"></script>


<!-- Custom JS -->
<script src="/build/js/todo.js" type="70ae9f85bb5afb0de444b21d-text/javascript"></script>
<script src="/build/js/theme-colorpicker.js" type="70ae9f85bb5afb0de444b21d-text/javascript"></script>


<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>


</html>
