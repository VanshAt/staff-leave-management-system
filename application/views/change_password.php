<?php $page=""; include "header.php";



?>

<div class="d-md-flex d-block align-items-center justify-content-between page-breadcrumb mb-3">
                    <div class="my-auto mb-2">
                        <h2 class="mb-1">Change Password</h2>
                        <nav>
                            <ol class="breadcrumb mb-0">
                                <li class="breadcrumb-item">
                                    <a href="/"><i class="ti ti-smart-home"></i></a>
                                </li>
                              
                                <li class="breadcrumb-item active" aria-current="page">Change Password</li>
                            </ol>
                        </nav>
                    </div>
                    <div class="d-flex my-xl-auto right-content align-items-center flex-wrap ">
                        
                      
                    </div>
                </div>
        
        
        
        <div class="row">
            <div class="col-lg-4">
                <div class="card">
                   
                    <div class="card-body">
                        <form action="/home/change_password_post" method="POST">
                            
                                <div class="col-12">
                                      <div class="mb-2">
                                        <label class="form-label">Current Password</label>
                                        <input type="password"  required class="form-control" name="current_password" placeholder="Current Password" >
                                    </div>
                                </div>
                                
                                
                                <div class="col-12">
                                      <div class="mb-2">
                                        <label class="form-label">New Password</label>
                                        <input type="password" required minlength="8" class="form-control" name="new_password" placeholder="New Password" >
                                    </div>
                                </div>
                                
                                <div class="col-12">
                                      <div class="mb-2">
                                        <label class="form-label">Confirm Password</label>
                                        <input type="password" required minlength="8" class="form-control" name="confirm_password" placeholder="Confirm Password" >
                                    </div>
                                </div>
                            
                            
                               <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>" />
                            
                            <button class="btn btn-primary float-end mt-3">Change Password</button>
                        </form>
                    </div>
                </div>
            </div>
            
            
        </div>
                
                
            
        
           
                

<?php include "footer.php"; ?>