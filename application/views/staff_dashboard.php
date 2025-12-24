<?php 

$user = $this->db->get_where("users",["id" => $_SESSION['uid']])->row();

$total_casual_leaves = $this->db->get_where("leave_types",["id" => 1])->row()->total;
$total_medical_leaves = $this->db->get_where("leave_types",["id" => 2])->row()->total;



$total_casual_leaves_taken = $this->db->query("SELECT sum(no_of_days) as total FROM leaves WHERE uid=$user->id AND status != 'Rejected' AND leave_type=1")->row()->total + 0;
$total_medical_leaves_taken = $this->db->query("SELECT sum(no_of_days) as total FROM leaves WHERE uid=$user->id AND status != 'Rejected' AND leave_type=2")->row()->total + 0;
$total_compensation_leaves_taken = $this->db->query("SELECT sum(no_of_days) as total FROM leaves WHERE uid=$user->id AND status != 'Rejected' AND leave_type=3")->row()->total + 0;



$remaining_casual_leaves = $total_casual_leaves - $total_casual_leaves_taken;
$remaining_medical_leaves = $total_medical_leaves - $total_medical_leaves_taken;
$remaining_compensation_leaves = $user->available_compensation;

?>



 <!-- Breadcrumb -->
                <div class="d-md-flex d-block align-items-center justify-content-between page-breadcrumb mb-3">
                    <div class="my-auto mb-2">
                        <h2 class="mb-1">Dashboard</h2>
                        <nav>
                            <ol class="breadcrumb mb-0">
                                <li class="breadcrumb-item">
                                    <a href="/"><i class="ti ti-smart-home"></i></a>
                                </li>
                                <li class="breadcrumb-item">
                                    Dashboard
                                </li>
                                <li class="breadcrumb-item active" aria-current="page">Staff Dashboard</li>
                            </ol>
                        </nav>
                    </div>
                    <div class="d-flex my-xl-auto right-content gap-2 align-items-center flex-wrap ">
                        <div class="me-2 mb-2">
                            
                        </div>
                        <div class="mb-2">
                            <a href="#" data-bs-toggle="modal" data-bs-target="#add_leaves" class="btn btn-primary d-flex align-items-center"><i class="ti ti-circle-plus me-2"></i>Apply Leave</a>
                            
                            
                        </div>
                        
                        <div class="mb-2">
                            <a onclick="requestCompensation();"  class="btn btn-primary d-flex align-items-center"><i class="ti ti-circle-plus me-2"></i>Request Compensation</a>
                        </div>
                        
                    </div>
                </div>
                <!-- /Breadcrumb -->

                <!-- Leaves Info -->
                <div class="row">
                    
                    
                    
                    <div class="col-xl-3 col-md-6">
                        <div class="card bg-purple-le">
                            <div class="card-body">
                                <div class="d-flex align-items-center justify-content-between">
                                    <div class="text-start">
                                        <p class="mb-1">Casual Leaves</p>
                                        <h4><?php echo $total_casual_leaves_taken; ?></h4>
                                    </div>
                                    <div class="d-flex">
                                        <div class="flex-shrink-0 me-2">
                                            <span class="avatar avatar-md d-flex">
                                            <i class="ti ti-hexagon-letter-c fs-32"></i>
                                        </span>
                                        </div>
                                    </div>
                                </div>
                                <span class="badge bg-transparent-purple">Remaining Leaves : <?php echo $remaining_casual_leaves; ?></span>
                            </div>
                        </div>
                    </div>
                    
                    
                    <div class="col-xl-3 col-md-6">
                        <div class="card bg-blue-le">
                            <div class="card-body">
                                <div class="d-flex align-items-center justify-content-between">
                                    <div class="text-start">
                                        <p class="mb-1">Medical Leaves</p>
                                        <h4><?php echo $total_medical_leaves_taken; ?></h4>
                                    </div>
                                    <div class="d-flex">
                                        <div class="flex-shrink-0 me-2">
                                            <span class="avatar avatar-md d-flex">
                                            <i class="ti ti-vaccine fs-32"></i>
                                        </span>
                                        </div>
                                    </div>
                                </div>
                                <span class="badge bg-info-transparent">Remaining Leaves : <?php echo $remaining_medical_leaves; ?></span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-xl-3 col-md-6">
                        <div class="card bg-black-le">
                            <div class="card-body">
                                <div class="d-flex align-items-center justify-content-between">
                                    <div class="text-start">
                                        <p class="mb-1">Compensation Leave</p>
                                        <h4><?php echo $total_compensation_leaves_taken; ?></h4>
                                    </div>
                                    <div class="d-flex">
                                        <div class="flex-shrink-0 me-2">
                                            <span class="avatar avatar-md d-flex">
                                            <i class="ti ti-calendar-event fs-32"></i>
                                        </span>
                                        </div>
                                    </div>
                                </div>
                                <span class="badge bg-secondary-transparent">Remaining Leaves : <?php echo $remaining_compensation_leaves; ?></span>
                            </div>
                        </div>
                    </div>
                    
                    
                    
                </div>
                <!-- /Leaves Info -->

                
                
                
                
                <!-- Add Leaves -->
        <div class="modal fade" id="add_leaves">
            <div class="modal-dialog modal-dialog-centered modal-md">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">Apply Leave</h4>
                        <button type="button" class="btn-close custom-btn-close" data-bs-dismiss="modal" aria-label="Close">
                            <i class="ti ti-x"></i>
                        </button>
                    </div>
                    <form action="/home/apply_leave" method="POST" enctype="multipart/form-data">
                        <div class="modal-body pb-0">
                            <div class="row">
                                
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Leave Type</label>
                                        <select class="select" name="leave_type" required onchange="get_available_leaves(this.value)">
                                            <option>Select</option>
                                            <option value="2">Medical Leave</option>
                                            <option value="1">Casual Leave</option>
                                            <option value="3">Compensation Leave</option>
                                        </select>
                                    </div>
                                </div>
                                
                                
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
                                        <label class="form-label">From </label>
                                        <div class="position-relative">
                                            <input name="from_date" type="date" class="form-control" id="fromDate" onchange="updateFrom(this.value);" required placeholder="dd/mm/yyyy">
                                           
                                           
                                        </span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">To </label>
                                        <div class="position-relative">
                                            <input name="to_date" type="date" class="form-control" id="toDate" onchange="updateTo(this.value);" required placeholder="dd/mm/yyyy">
                                            
                                            
                                        </span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">No of Days</label>
                                        <input name="no_of_days" type="text" class="form-control" required id="noOfDays" readonly value="0">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Remaining Days</label>
                                        <input type="text" class="form-control" required readonly id="remainingDays" value="0">
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label class="form-label">Reason</label>
                                        <textarea name="reason" class="form-control" rows="3" required></textarea>
                                    </div>
                                </div>
                                
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">File</label>
                                        <input class="form-control" name="file" type="file" accept=".jpg,.jpeg,.pdf,.png" required>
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
        
        <script>
            function get_available_leaves(id)
            {
                $.get("/home/get_available_leaves",{ id : id },(data) => {
                    $("#remainingDays").val(data);
                });
            }
            
         function updateFrom(value) {
    let fromDate = new Date(value);
    let toDate = new Date($("#toDate").val());

    if (!isNaN(fromDate.getTime()) && !isNaN(toDate.getTime())) {
        calculateDays(fromDate, toDate);
    }
}

function updateTo(value) {
    let fromDate = new Date($("#fromDate").val());
    let toDate = new Date(value);

    if (!isNaN(fromDate.getTime()) && !isNaN(toDate.getTime())) {
        calculateDays(fromDate, toDate);
    }
}

function calculateDays(fromDate, toDate) {
    let difference = (toDate - fromDate) / (1000 * 60 * 60 * 24); // Convert milliseconds to days
    $("#noOfDays").val((difference >= 0 ? difference : 0)+1);
}


    
        </script>
        
        <style>
            input[readonly] {
  background-color: #f3f3f3; /* Light gray background */
  color: #666; /* Dark gray text */
  border: 1px solid #ccc; /* Light border */
  cursor: not-allowed; /* Show disabled cursor */
  opacity: 0.7; /* Slightly faded look */
}
        </style>
