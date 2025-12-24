<?php $page="leaves"; include "header.php"; ?>


<div class="d-md-flex d-block align-items-center justify-content-between page-breadcrumb mb-3">
                    <div class="my-auto mb-2">
                        <h2 class="mb-1">Leaves</h2>
                        <nav>
                            <ol class="breadcrumb mb-0">
                                <li class="breadcrumb-item">
                                    <a href="/"><i class="ti ti-smart-home"></i></a>
                                </li>
                                <li class="breadcrumb-item">
                                    Employee
                                </li>
                                <li class="breadcrumb-item active" aria-current="page">Leaves</li>
                            </ol>
                        </nav>
                    </div>
                    <div class="d-flex my-xl-auto gap-2 right-content align-items-center flex-wrap ">
                        <div class="me-2 mb-2">
                            
                        </div>
                        <div class="mb-2">
                            <a href="#" data-bs-toggle="modal" data-bs-target="#add_leaves" class="btn btn-primary d-flex align-items-center"><i class="ti ti-circle-plus me-2"></i>Apply Leave</a>
                            
                            
                        </div>
                        
                        
                    </div>
                </div>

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
                                    <?php foreach($this->db->order_by("id","DESC")->get_where("leaves",["uid" => $user->id])->result() as $leave) : ?>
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


<?php include "footer.php"; ?>