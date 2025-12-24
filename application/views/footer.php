
        <!-- Add Leaves -->
        <div class="modal fade" id="add_compensation">
            <div class="modal-dialog modal-dialog-centered modal-md">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">Request Compensation Leaves</h4>
                        <button type="button" class="btn-close custom-btn-close" data-bs-dismiss="modal" aria-label="Close">
                            <i class="ti ti-x"></i>
                        </button>
                    </div>
                    <form action="/home/add/compensations" method="POST" enctype="multipart/form-data">
                        <div class="modal-body pb-0">
                            <div class="row">
                                
                                
                                
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Half / Full days</label>
                                        <select class="select" name="is_half" required>
                                            <option>Select</option>
                                            <option value="1">Half Day</option>
                                            <option value="0">Full Day</option>
                                        </select>
                                    </div>
                                </div>
                                
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Place of Work </label>
                                        <div class="position-relative">
                                            <input name="place" type="text" class="form-control" required placeholder="Where to work">
                                           
                                           
                                        </span>
                                        </div>
                                    </div>
                                </div>
                                
                                
                                
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">From </label>
                                        <div class="position-relative">
                                            <input name="from_date" type="date" class="form-control" id="fromDateC" onchange="updateFromC(this.value);" required placeholder="dd/mm/yyyy">
                                           
                                           
                                        </span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">To </label>
                                        <div class="position-relative">
                                            <input name="to_date" type="date" class="form-control" id="toDateC" onchange="updateToC(this.value);" required placeholder="dd/mm/yyyy">
                                            
                                            
                                        </span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">No of Days</label>
                                        <input name="no_of_days" type="text" class="form-control" required id="noOfDaysC" readonly value="0">
                                    </div>
                                </div>
                                
                                
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Incharge Name </label>
                                        <div class="position-relative">
                                            <input name="incharge" type="text" class="form-control"  required placeholder="Incharge Name">
                                           
                                           
                                        </span>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label class="form-label">Remarks</label>
                                        <textarea name="remarks" class="form-control" rows="3" required></textarea>
                                    </div>
                                </div>
                                
                                
                                   <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>" />
                                
                                
                                
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-light me-2" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary">Add Leaves</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <!-- /Add Leaves -->
        




            </div>
            <div class="footer d-sm-flex align-items-center justify-content-between border-top bg-white p-3">
                <p class="mb-0"><?php echo date("Y"); ?> &copy; NIT Polytechnic.</p>
                
            </div>
        </div>
        <!-- /Page Wrapper -->




  <script>

         function updateFromC(value) {
    let fromDate = new Date(value);
    let toDate = new Date($("#toDateC").val());

    if (!isNaN(fromDate.getTime()) && !isNaN(toDate.getTime())) {
        calculateDays(fromDate, toDate);
    }
}

function updateToC(value) {
    let fromDate = new Date($("#fromDateC").val());
    let toDate = new Date(value);

    if (!isNaN(fromDate.getTime()) && !isNaN(toDate.getTime())) {
        calculateDays(fromDate, toDate);
    }
}

function calculateDays(fromDate, toDate) {
    let difference = (toDate - fromDate) / (1000 * 60 * 60 * 24); // Convert milliseconds to days
    $("#noOfDaysC").val((difference >= 0 ? difference : 0)+1);
}


    
        </script>
        
        
<script>


function requestCompensation()
{
    $("#add_compensation").modal('show');
}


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
    <script src="/build/js/jquery-3.7.1.min.js" type="text/javascript"></script>
    
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>


    <!-- Bootstrap Core JS -->
    <script src="/build/js/bootstrap.bundle.min.js" type="text/javascript"></script>

    <!-- Feather Icon JS -->
    <script src="/build/js/feather.min.js" type="text/javascript"></script>

    <!-- Slimscroll JS -->
    <script src="/build/js/jquery.slimscroll.min.js" type="text/javascript"></script>

    <!-- Summernote JS -->
    <script src="/build/plugins/summernote/summernote-lite.min.js" type="text/javascript"></script>

    <!-- Color Picker JS -->
    <script src="/build/js/plyr-js.js" type="text/javascript"></script>
    <script src="/build/plugins/@simonwep/pickr/pickr.es5.min.js" type="text/javascript"></script>

    <!-- Datatable JS -->
    <script src="/build/js/jquery.dataTables.min.js" type="text/javascript"></script>
    <script src="/build/js/dataTables.bootstrap5.min.js" type="text/javascript"></script>
    
    
    
<!-- DataTables Buttons Extension -->
<script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>

<!-- JSZip (Required for Excel) -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>

<!-- PDFMake (Required for PDF) -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>

<!-- Buttons HTML5 Export -->
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>

    <!-- Bootstrap Tagsinput JS -->
    <script src="/build/plugins/bootstrap-tagsinput/bootstrap-tagsinput.js" type="text/javascript"></script>

    <!-- Owl Carousel -->
    <script src="/build/plugins/owlcarousel/owl.carousel.min.js" type="text/javascript"></script>

    <!-- Daterangepikcer JS -->
    <script src="/build/js/moment.js" type="text/javascript"></script>
    <script src="/build/plugins/daterangepicker/daterangepicker.js" type="text/javascript"></script>


    <!-- Fullcalendar JS -->
    <script src="/build/plugins/fullcalendar/index.global.min.js" type="text/javascript"></script>
    <script src="/build/plugins/fullcalendar/calendar-data.js" type="text/javascript"></script>

    <!-- Datetimepicker JS -->
    <script src="/build/js/bootstrap-datetimepicker.min.js" type="text/javascript"></script>

    <!-- Select2 JS -->
    <script src="/build/plugins/select2/js/select2.min.js" type="text/javascript"></script>

    <!-- Theiastickysidebar JS -->
    <script src="/build/plugins/theia-sticky-sidebar/theia-sticky-sidebar.min.js" type="text/javascript"></script>
    <script src="/build/plugins/theia-sticky-sidebar/ResizeSensor.min.js" type="text/javascript"></script>

    <!-- Owl Carousel JS -->
    <script src="/build/js/owl.carousel.min.js" type="text/javascript"></script>

    <!-- Slimscroll JS -->
    <script src="/build/js/jquery.slimscroll.min.js" type="text/javascript"></script>
    <!-- Sticky Sidebar JS -->
    <script src="/build/plugins/theia-sticky-sidebar/ResizeSensor.js" type="text/javascript"></script>
    <script src="/build/plugins/theia-sticky-sidebar/theia-sticky-sidebar.js" type="text/javascript"></script>
    <!-- Fancybox JS -->
    <script src="/build/plugins/fancybox/jquery.fancybox.min.js" type="text/javascript"></script>

    <!-- Chart JS -->
    <script src="/build/plugins/chartjs/chart.min.js" type="text/javascript"></script>
    <script src="/build/plugins/chartjs/chart-data.js" type="text/javascript"></script>

    <script src="/build/js/email.js" type="text/javascript"></script>
    <script src="/build/js/kanban.js" type="text/javascript"></script>
    <script src="/build/js/invoice.js" type="text/javascript"></script>
    <script src="/build/js/projects.js" type="text/javascript"></script>
    <script src="/build/js/add-comments.js" type="text/javascript"></script>
    <script src="/build/js/file-manager.js" type="text/javascript"></script>


    <!-- Custom JS -->
    <script src="/build/js/todo.js" type="text/javascript"></script>
    <script src="/build/js/theme-colorpicker.js" type="text/javascript"></script>
    <script src="/build/js/script.js?v-6645" type="text/javascript"></script>
</body>

</html>