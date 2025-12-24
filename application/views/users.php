<?php $page="users"; include "header.php"; ?>

<div class="d-md-flex d-block align-items-center justify-content-between page-breadcrumb mb-3">
                    <div class="my-auto mb-2">
                        <h2 class="mb-1">Users</h2>
                        <nav>
                            <ol class="breadcrumb mb-0">
                                <li class="breadcrumb-item">
                                    <a href="/"><i class="ti ti-smart-home"></i></a>
                                </li>
                                <li class="breadcrumb-item">
                                    Users
                                </li>
                                <li class="breadcrumb-item active" aria-current="page">Users List</li>
                            </ol>
                        </nav>
                    </div>
                    <div class="d-flex my-xl-auto right-content align-items-center flex-wrap ">
                        
                        <div class="mb-2">
                            <a href="#" data-bs-toggle="modal" data-bs-target="#add_leaves" class="btn btn-primary d-flex align-items-center"><i class="ti ti-circle-plus me-2"></i>Add User</a>
                        </div>
                        
                    </div>
                </div>
        
        
        
        
                
                
                
                <!-- Add Leaves -->
        <div class="modal fade" id="add_leaves">
            <div class="modal-dialog modal-dialog-centered modal-md">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">Add User</h4>
                        <button type="button" class="btn-close custom-btn-close" data-bs-dismiss="modal" aria-label="Close">
                            <i class="ti ti-x"></i>
                        </button>
                    </div>
                    <form action="/home/add/users" method="POST">
                        <div class="modal-body pb-0">
                            <div class="row">
                                
                                <div class="col-md-6">
                                    <div class="mb-2">
                                        <label class="form-label">User Type</label>
                                        <select class="form-control" name="role">
                                            <option value="">Select User type</option>
                                            <?php if($user->role == 1) : ?>
                                            <option value="2">HOD</option>
                                            <?php endif; ?>
                                            <option value="3">Staff</option>
                                        </select>
                                    </div>
                                </div>
                               
                                <div class="col-md-6">
                                    <div class="mb-2">
                                        <label class="form-label mb-1">Name</label>
                                        <input class="form-control" name="name" required placeholder="Enter Name">
                                    </div>
                                </div>
                                
                                <div class="col-md-6">
                                    <div class="mb-2">
                                        <label class="form-label mb-1">Email</label>
                                        <input type="email" class="form-control" required name="email" placeholder="Enter Email">
                                    </div>
                                </div>
                                
                                <div class="col-md-6">
                                    <div class="mb-2">
                                        <label class="form-label mb-1">Phone</label>
                                        <input type="number" class="form-control" required name="phone" placeholder="Enter Phone">
                                    </div>
                                </div>
                                
                                 <div class="col-md-6">
                                    <div class="mb-2">
                                        <label class="form-label mb-1">Password</label>
                                        <input type="password" class="form-control" required name="password" placeholder="Enter Password">
                                    </div>
                                </div>
                                
                                <div class="col-md-6">
                                    <div class="mb-2">
                                        <label class="form-label">Department</label>
                                        <select class="form-control" name="department">
                                            <option value="">Select Department</option>
                                            <?php if($user->role == 2) : ?>
                                            <option value="<?php echo $user->department; ?>"><?php echo $this->db->get_where("departments",["id" => $user->department])->row()->name; ?></option>
                                            <?php else :  ?>
                                              <?php foreach($this->db->get("departments")->result() as $user) : ?>
                                              <option value="<?php echo $user->id; ?>"><?php echo $user->name; ?></option>
                                              <?php endforeach; ?>
                                            <?php endif; ?>
                                        </select>
                                    </div>
                                </div>
                                
                                
                            </div>
                        </div>
                        
                           <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>" />
                           
                        <div class="modal-footer">
                            <button type="button" class="btn btn-light me-2" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary">Add User</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <!-- /Add Leaves -->
        
        
        
        
        
           <!-- edit Leaves -->
        <div class="modal fade" id="edit_user">
            <div class="modal-dialog modal-dialog-centered modal-md">
                <div class="modal-content">
                    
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
                                        <th>Email</th>
                                        <th>Phone</th>
                                        <th>Type</th>
                                        <th>Department</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $index = 1;
                                    $where = "role != 1";
                                    $user = $this->db->get_where("users",["id" => $_SESSION['uid']])->row();
                                    if($user->role == 2 )
                                    {
                                      $where = "role=3 AND department=".$user->department;
                                    }
                                    
                                    foreach($this->db->query("SELECT * FROM users WHERE ".$where)->result() as $user) : ?>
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
                                          <a href="/home/user/<?php echo $user->id; ?>"><?php echo $user->name; ?></a>
                                        </td>
                                       
                                        <td>
                                           <?php echo $user->email; ?>
                                        </td>
                                        <td>
                                           <?php echo $user->phone; ?>
                                        </td>
                                        
                                        <td>
                                           <?php echo $user->role == 2?"HOD":"Staff"; ?>
                                        </td>
                                        
                                        <td>
                                           <?php echo $this->db->get_where("departments",["id" => $user->department])->row()->name; ; ?>
                                        </td>
                                        
                                        <td>
                                            <div class="action-icon d-inline-flex">
                                                <a onclick="editUser('<?php echo $user->id; ?>')" class="me-2"><i class="ti ti-edit"></i></a>
                                                
                                                
                                                 <a onclick="deleteUser('<?php echo $user->id; ?>')" class="me-2"><i class="ti ti-trash"></i></a>
                                               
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
            function editUser(id)
            {
                $("#edit_user").modal('show');
                $("#edit_user .modal-content").html('Loading .. ');
                $.get("/home/get_user_edit",{ id : id },(data) => {
                    $("#edit_user .modal-content").html(data);
                });
               
            }
            window.deleteid = "";
            
            function deleteUser(id)
            {
                window.deleteid = id;
                $("#delete_modal").modal('show');
            }
            
            
            function deleteUserConfirm()
            {
                location.href = '/home/remove/users/'+ window.deleteid;
            }
            
        </script>
        
        
        
        <!-- Delete Modal -->
        <div class="modal fade" id="delete_modal">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-body text-center">
                        <span class="avatar avatar-xl bg-transparent-danger text-danger mb-3">
                        <i class="ti ti-trash-x fs-36"></i>
                    </span>
                        <h4 class="mb-1">Confirm Delete</h4>
                        <p class="mb-3">You want to delete user.</p>
                        <div class="d-flex justify-content-center">
                            <a href="javascript:void(0);" class="btn btn-light me-3" data-bs-dismiss="modal">Cancel</a>
                            <a onclick="deleteUserConfirm();" class="btn btn-danger">Yes, Delete</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- /Delete Modal -->
        

                

<?php include "footer.php"; ?>