<?php 
$page=""; include "header.php"; 
$total_casual_leaves = $this->db->get_where("leave_types",["id" => 1])->row()->total;
$total_medical_leaves = $this->db->get_where("leave_types",["id" => 2])->row()->total;
$total_compensation_leaves = $this->db->get_where("leave_types",["id" => 3])->row()->total;


$total_casual_leaves_taken = $this->db->query("SELECT sum(no_of_days) as total FROM leaves WHERE uid=$euser->id AND status != 'Rejected' AND leave_type=1")->row()->total + 0;
$total_medical_leaves_taken = $this->db->query("SELECT sum(no_of_days) as total FROM leaves WHERE uid=$euser->id AND status != 'Rejected' AND leave_type=2")->row()->total + 0;
$total_compensation_leaves_taken = $this->db->query("SELECT sum(no_of_days) as total FROM leaves WHERE uid=$euser->id AND status != 'Rejected' AND leave_type=3")->row()->total + 0;



$remaining_casual_leaves = $total_casual_leaves - $total_casual_leaves_taken;
$remaining_medical_leaves = $total_medical_leaves - $total_medical_leaves_taken;
$remaining_compensation_leaves = $total_compensation_leaves - $total_compensation_leaves_taken;

?>



 <!-- Breadcrumb -->
                <div class="d-md-flex d-block align-items-center justify-content-between page-breadcrumb mb-3">
                    <div class="my-auto mb-2">
                        <h2 class="mb-1"><?php echo $euser->name; ?></h2>
                        <nav>
                            <ol class="breadcrumb mb-0">
                                <li class="breadcrumb-item">
                                    <a href="/"><i class="ti ti-smart-home"></i></a>
                                </li>
                                <li class="breadcrumb-item">
                                    Users
                                </li>
                                <li class="breadcrumb-item active" aria-current="page"><?php echo $euser->name; ?></li>
                            </ol>
                        </nav>
                    </div>
                    <div class="d-flex my-xl-auto right-content align-items-center flex-wrap ">
                        <div class="me-2 mb-2">
                            
                        </div>
                      
                        
                    </div>
                </div>
                <!-- /Breadcrumb -->

                <!-- Leaves Info -->
                <div class="row">
                    
                    
                     <div class="col-xl-3 col-md-6">
                        <div class="card">
                            <div class="card-body d-flex flex-column justify-content-center align-items-center">
                               <img src="/build/profile.png" class="w-25">
                               <h6 class="mt-2 mb-2"><?php echo $euser->name; ?></h6>
                               <p class="mb-1 w-100 text-left" style="white-space: nowrap;"><i class="ti ti-mail"></i> : <?php echo $euser->email; ?></p>
                               <p class="mb-1 w-100 text-left" style="white-space: nowrap;"><i class="ti ti-building"></i> : <?php echo $this->db->get_where("departments",["id" => $euser->department])->row()->name; ?></p>
                            </div>
                        </div>
                    </div>
                    
                    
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


<!-- Leaves list -->
                <div class="card">
                   
                    <div class="card-body p-0">
                        <div class="custom-datatable-filter table-responsive">
                            <table class="table datatable">
                                <thead class="thead-light">
                                    <tr>
                                        <th class="no-sort">
                                            <div class="form-check form-check-md">
                                                <input class="form-check-input" type="checkbox" id="select-all">
                                            </div>
                                        </th>
                                        <th>Leave Type</th>
                                        <th>From</th>
                                        <th>To</th>
                                        <th>No of Days</th>
                                        <th>Half / Full Day</th>
                                        <th>Status</th>
                                        <th>Reject Reason</th>
                                     
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach($this->db->order_by("id","DESC")->get_where("leaves",["uid" => $euser->id])->result() as $leave) : ?>
                                    <tr>
                                        <td>
                                            <div class="form-check form-check-md">
                                                <input class="form-check-input" type="checkbox">
                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <p class="fs-14 fw-medium d-flex align-items-center mb-0"><?php 
                                                
                                                if($leave->leave_type == 1)
                                                {
                                                    echo "Casual Leave";
                                                }
                                                
                                                if($leave->leave_type == 2)
                                                {
                                                    echo "Medical Leave";
                                                }
                                                
                                                if($leave->leave_type == 3)
                                                {
                                                    echo "Compensation Leave";
                                                }
                                                
                                                
                                                ?></p>
                                                <a href="#" class="ms-2" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-title="<?php echo $leave->reason; ?>">
                                                    <i class="ti ti-info-circle text-info"></i>
                                                </a>
                                            </div>
                                        </td>
                                        <td>
                                           <?php echo $leave->from_date; ?>
                                        </td>
                                        
                                        <td>
                                            <?php echo $leave->to_date; ?>
                                        </td>
                                        <td>
                                            <?php echo $leave->no_of_days; ?> Days
                                        </td>
                                        
                                         <td>
                                            <?php echo $leave->is_half == 1?"Half Day":"Full Day"; ?>
                                        </td>
                                        <td>
                                            
                                            <?php if($leave->status == "Pending") : ?>
                                              <span class="badge bg-warning">Pending for Approval</span>
                                            <?php elseif($leave->status == "Approved")  : ?>
                                              <span class="badge bg-success">Approved</span>
                                            <?php elseif($leave->status == "Rejected")  : ?>
                                            <span class="badge bg-danger">Rejected</span>
                                            <?php endif; ?>
                                            
                                        </td>
                                        <td>
                                            <?php echo $leave->reject_reason_first." ".$leave->reject_reason_second;?>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <!-- /Leaves list -->
                
                
                
                
                
     
        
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
    $("#noOfDays").val(difference >= 0 ? difference : 0);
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
<?php include "footer.php"; ?> 