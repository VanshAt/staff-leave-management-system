<div class="modal-header">
                        <h4 class="modal-title">Edit User</h4>
                        <button type="button" class="btn-close custom-btn-close" data-bs-dismiss="modal" aria-label="Close">
                            <i class="ti ti-x"></i>
                        </button>
                    </div>
                    <form action="/home/update/users/<?php echo $user->id;  ?>" method="POST">
                        <div class="modal-body pb-0">
                            <div class="row">
                                
                                <div class="col-md-6">
                                    <div class="mb-2">
                                        <label class="form-label">User Type</label>
                                        <select class="form-control" name="role">
                                            <option value="">Select User type</option>
                                            <option <?php if($user->role == 2) { echo "selected"; }  ?> value="2">HOD</option>
                                            <option <?php if($user->role == 3) { echo "selected"; }  ?> value="3">Staff</option>
                                        </select>
                                    </div>
                                </div>
                               
                                <div class="col-md-6">
                                    <div class="mb-2">
                                        <label class="form-label mb-1">Name</label>
                                        <input class="form-control" value="<?php echo $user->name;  ?>" name="name" required placeholder="Enter Name">
                                    </div>
                                </div>
                                
                                <div class="col-md-6">
                                    <div class="mb-2">
                                        <label class="form-label mb-1">Email</label>
                                        <input type="email" class="form-control" value="<?php echo $user->email;  ?>" required name="email" placeholder="Enter Email">
                                    </div>
                                </div>
                                
                                <div class="col-md-6">
                                    <div class="mb-2">
                                        <label class="form-label mb-1">Phone</label>
                                        <input type="number" class="form-control" required value="<?php echo $user->phone;  ?>" name="phone" placeholder="Enter Phone">
                                    </div>
                                </div>
                                
                                 <div class="col-md-6">
                                    <div class="mb-2">
                                        <label class="form-label mb-1">Password</label>
                                        <input type="password" class="form-control" required value="<?php echo $user->password;  ?>" name="password" placeholder="Enter Password">
                                    </div>
                                </div>
                                
                                <div class="col-md-6">
                                    <div class="mb-2">
                                        <label class="form-label">Department</label>
                                        <select class="form-control" name="department">
                                            <option value="">Select Department</option>
                                            
                                              <?php foreach($this->db->get("departments")->result() as $department) : ?>
                                              <option <?php if($user->department == $department->id) { echo "selected"; } ?> value="<?php echo $department->id; ?>"><?php echo $department->name; ?></option>
                                              <?php endforeach; ?>
                                          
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