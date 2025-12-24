<?php $page="departments"; include "header.php"; ?>

<div class="d-md-flex d-block align-items-center justify-content-between page-breadcrumb mb-3">
                    <div class="my-auto mb-2">
                        <h2 class="mb-1">Departments</h2>
                        <nav>
                            <ol class="breadcrumb mb-0">
                                <li class="breadcrumb-item">
                                    <a href="/"><i class="ti ti-smart-home"></i></a>
                                </li>
                                <li class="breadcrumb-item">
                                    Departments
                                </li>
                                <li class="breadcrumb-item active" aria-current="page">Department List</li>
                            </ol>
                        </nav>
                    </div>
                    <div class="d-flex my-xl-auto right-content align-items-center flex-wrap ">
                        
                        <div class="mb-2">
                            <a href="#" data-bs-toggle="modal" data-bs-target="#add_leaves" class="btn btn-primary d-flex align-items-center"><i class="ti ti-circle-plus me-2"></i>Add Department</a>
                        </div>
                        
                    </div>
                </div>
        
        
        
        
                
                
                
                <!-- Add Leaves -->
        <div class="modal fade" id="add_leaves">
            <div class="modal-dialog modal-dialog-centered modal-md">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">Add Department</h4>
                        <button type="button" class="btn-close custom-btn-close" data-bs-dismiss="modal" aria-label="Close">
                            <i class="ti ti-x"></i>
                        </button>
                    </div>
                    <form action="/home/add/departments" method="POST">
                        <div class="modal-body pb-0">
                            <div class="row">
                               
                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label class="form-label">Department Name</label>
                                        <input class="form-control" name="name" placeholder="Enter Department Name">
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                           <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>" />
                           
                        <div class="modal-footer">
                            <button type="button" class="btn btn-light me-2" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary">Add Department</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <!-- /Add Leaves -->
        
        
        
        
        
           <!-- edit Leaves -->
        <div class="modal fade" id="edit_department">
            <div class="modal-dialog modal-dialog-centered modal-md">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">Edit Department</h4>
                        <button type="button" class="btn-close custom-btn-close" data-bs-dismiss="modal" aria-label="Close">
                            <i class="ti ti-x"></i>
                        </button>
                    </div>
                    <form action="/home/update/departments/" method="POST" id="updateForm">
                        <div class="modal-body pb-0">
                            <div class="row">
                               
                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label class="form-label">Department Name</label>
                                        <input class="form-control" name="name" id="departmentName" placeholder="Enter Department Name">
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                           <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>" />
                           
                        <div class="modal-footer">
                            <button type="button" class="btn btn-light me-2" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary">Update Department</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <!-- /edit Leaves -->
        
        
        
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
                                        <th>ID</th>
                                        <th>Name</th>
                                        <th>Created On</th>
                                        <th>Updated On</th>
   
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $index = 1; foreach($this->db->get("departments")->result() as $department) : ?>
                                    <tr>
                                        <td>
                                            <div class="form-check form-check-md">
                                                <input class="form-check-input" type="checkbox">
                                            </div>
                                        </td>
                                        <td>
                                            <?php echo $index; ?>
                                        </td>
                                        <td>
                                          <?php echo $department->name; ?>
                                        </td>
                                       
                                        <td>
                                           <?php echo $department->created_at; ?>
                                        </td>
                                        <td>
                                           <?php echo $department->updated_at; ?>
                                        </td>
                                        
                                        <td>
                                            <div class="action-icon d-inline-flex">
                                                <a onclick="editDepartment('<?php echo $department->id; ?>','<?php echo $department->name; ?>')" class="me-2"><i class="ti ti-edit"></i></a>
                                               
                                            </div>
                                        </td>
                                    </tr>
                                    <?php $index++; endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
        
        <script>
            function editDepartment(id,value)
            {
                $("#edit_department").modal('show');
                document.querySelector("#updateForm").action = "/home/update/departments/"+id;
                $("#departmentName").val(value);
            }
        </script>
        
        
        
        <!-- Delete Modal -->
        <!--<div class="modal fade" id="delete_modal">-->
        <!--    <div class="modal-dialog modal-dialog-centered">-->
        <!--        <div class="modal-content">-->
        <!--            <div class="modal-body text-center">-->
        <!--                <span class="avatar avatar-xl bg-transparent-danger text-danger mb-3">-->
        <!--                <i class="ti ti-trash-x fs-36"></i>-->
        <!--            </span>-->
        <!--                <h4 class="mb-1">Confirm Delete</h4>-->
        <!--                <p class="mb-3">You want to delete all the marked items, this cant be undone once you delete.</p>-->
        <!--                <div class="d-flex justify-content-center">-->
        <!--                    <a href="javascript:void(0);" class="btn btn-light me-3" data-bs-dismiss="modal">Cancel</a>-->
        <!--                    <a href="/laravel/template/public/leaves" class="btn btn-danger">Yes, Delete</a>-->
        <!--                </div>-->
        <!--            </div>-->
        <!--        </div>-->
        <!--    </div>-->
        <!--</div>-->
        <!-- /Delete Modal -->
        

                

<?php include "footer.php"; ?>