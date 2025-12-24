<?php $page="leave_requests"; include "header.php";


$leaves = [];

if($user->role == 2)
{
    $leaves = $this->db->query("SELECT * FROM leaves WHERE department=$user->department AND first_status='Pending' AND role=3 ORDER BY id DESC")->result();
}

if($user->role == 1)
{
    $leaves = $this->db->query("SELECT * FROM leaves WHERE first_status != 'Pending' AND second_status='Pending' ORDER BY id DESC")->result();
}

?>


<div class="d-md-flex d-block align-items-center justify-content-between page-breadcrumb mb-3">
                    <div class="my-auto mb-2">
                        <h2 class="mb-1">Leaves Requests</h2>
                        <nav>
                            <ol class="breadcrumb mb-0">
                                <li class="breadcrumb-item">
                                    <a href="/"><i class="ti ti-smart-home"></i></a>
                                </li>
                                <li class="breadcrumb-item">
                                    Leave Management
                                </li>
                                <li class="breadcrumb-item active" aria-current="page">Leave Requests</li>
                            </ol>
                        </nav>
                    </div>
                    <div class="d-flex my-xl-auto right-content align-items-center flex-wrap ">
                        <div class="me-2 mb-2">
                            
                        </div>
                        <div class="mb-2">
                            <!--<a href="#" data-bs-toggle="modal" data-bs-target="#add_leaves" class="btn btn-primary d-flex align-items-center"><i class="ti ti-circle-plus me-2"></i>Apply Leave</a>-->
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
                                        <th>Staff</th>
                                        <th>Leave Type</th>
                                        <th>Document</th>
                                        <th>From</th>
                                        <th>To</th>
                                        <th>No of Days</th>
                                        <th>Half / Full Day</th>
                                        <th>Action</th>
                                     
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach($leaves as $leave) : ?>
                                    <tr>
                                        <td>
                                            <div class="form-check form-check-md">
                                                <input class="form-check-input" type="checkbox">
                                            </div>
                                        </td>
                                        <td>
                                            <a href="/home/user/<?php echo $leave->uid; ?>"><?php echo $this->db->get_where("users",["id" => $leave->uid])->row()->name; ?></a>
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
                                            <button class="btn btn-primary btn-sm" onclick="window.open('/uploads/<?php echo $leave->file;?>');"><i class="ti ti-file"></i></button>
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
                                            
                                            <button class="btn btn-sm btn-success" onclick="if(confirm('Are you sure ?')) {this.disabled=true; location.href='/home/approve_leave/<?php echo $leave->id; ?>';}"><i class="ti ti-check"></i></button>
                                            
                                            <button class="btn btn-sm btn-danger" onclick="rejectRequest('<?php echo $leave->id; ?>');"><i class="ti ti-x"></i></button>
                                            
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
                    function rejectRequest(id)
                    {
                        $('#reject_leaves').modal('show');
                        $('#rejectId').val(id);
                    }
                </script>
                
                <!-- Add Leaves -->
        <div class="modal fade" id="reject_leaves">
            <div class="modal-dialog modal-dialog-centered modal-md">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">Are you sure ?</h4>
                        <button type="button" class="btn-close custom-btn-close" data-bs-dismiss="modal" aria-label="Close">
                            <i class="ti ti-x"></i>
                        </button>
                    </div>
                    <form action="/home/reject_leave" method="POST" enctype="multipart/form-data">
                        <div class="modal-body pb-0">
                            <div class="row">
                                
                                
                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label class="form-label">Rejection Reason</label>
                                        <textarea name="reason" class="form-control" rows="3" required></textarea>
                                    </div>
                                </div>
                                
                                
                                <input type="hidden" name="id" id="rejectId" value="">
                               
                                   <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>" />
                                
                                
                                
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-light me-2" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary">Reject Leave</button>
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