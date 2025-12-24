<?php $page="settings"; include "header.php";

$settings = $this->db->get("settings")->result();
$set = [];
foreach($settings as $setting)
{
    $set[$setting->name] = $setting->value;
}

$set = json_decode(json_encode($set));

?>

<div class="d-md-flex d-block align-items-center justify-content-between page-breadcrumb mb-3">
                    <div class="my-auto mb-2">
                        <h2 class="mb-1">Settings</h2>
                        <nav>
                            <ol class="breadcrumb mb-0">
                                <li class="breadcrumb-item">
                                    <a href="/"><i class="ti ti-smart-home"></i></a>
                                </li>
                              
                                <li class="breadcrumb-item active" aria-current="page">Settings</li>
                            </ol>
                        </nav>
                    </div>
                    <div class="d-flex my-xl-auto right-content align-items-center flex-wrap ">
                        
                      
                    </div>
                </div>
        
        
        
        <div class="row">
            <div class="col-lg-4">
                <div class="card">
                    <div class="card-header">
                        <label>General Settings</label>
                    </div>
                    <div class="card-body">
                        <form action="/home/save_settings" method="POST">
                            
                            <div class="row">
                                <div class="col-6">
                                      <div class="mb-2">
                                        <label class="form-label">Session Start Month</label>
                                        <select class="form-control" name="session_start_month">
                                            <option value="">Select Month</option>
                                            <option <?php if($set->session_start_month == "1") { echo "selected"; } ?> value="1">January</option>
                                            <option <?php if($set->session_start_month == "2") { echo "selected"; } ?> value="2">February</option>
                                            <option <?php if($set->session_start_month == "3") { echo "selected"; } ?> value="3">March</option>
                                            <option <?php if($set->session_start_month == "4") { echo "selected"; } ?> value="4">April</option>
                                            <option <?php if($set->session_start_month == "5") { echo "selected"; } ?> value="5">May</option>
                                            <option <?php if($set->session_start_month == "6") { echo "selected"; } ?> value="6">June</option>
                                            <option <?php if($set->session_start_month == "7") { echo "selected"; } ?> value="7">July</option>
                                            <option <?php if($set->session_start_month == "8") { echo "selected"; } ?> value="8">August</option>
                                            <option <?php if($set->session_start_month == "9") { echo "selected"; } ?> value="9">September</option>
                                            <option <?php if($set->session_start_month == "10") { echo "selected"; } ?> value="10">October</option>
                                            <option <?php if($set->session_start_month == "11") { echo "selected"; } ?> value="11">November</option>
                                            <option <?php if($set->session_start_month == "12") { echo "selected"; } ?> value="12">December</option>
                                            
                                        </select>
                                    </div>
                                </div>
                                
                                <div class="col-6">
                                     <div class="mb-2">
                                        <label class="form-label">Session End Month</label>
                                        <select class="form-control" name="session_end_month">
                                            <option value=""></option>
                                            
                                             <option <?php if($set->session_end_month == "1") { echo "selected"; } ?> value="1">January</option>
                                            <option <?php if($set->session_end_month == "2") { echo "selected"; } ?> value="2">February</option>
                                            <option <?php if($set->session_end_month == "3") { echo "selected"; } ?> value="3">March</option>
                                            <option <?php if($set->session_end_month == "4") { echo "selected"; } ?> value="4">April</option>
                                            <option <?php if($set->session_end_month == "5") { echo "selected"; } ?> value="5">May</option>
                                            <option <?php if($set->session_end_month == "6") { echo "selected"; } ?> value="6">June</option>
                                            <option <?php if($set->session_end_month == "7") { echo "selected"; } ?> value="7">July</option>
                                            <option <?php if($set->session_end_month == "8") { echo "selected"; } ?> value="8">August</option>
                                            <option <?php if($set->session_end_month == "9") { echo "selected"; } ?> value="9">September</option>
                                            <option <?php if($set->session_end_month == "10") { echo "selected"; } ?> value="10">October</option>
                                            <option <?php if($set->session_end_month == "11") { echo "selected"; } ?> value="11">November</option>
                                            <option <?php if($set->session_end_month == "12") { echo "selected"; } ?> value="12">December</option>
                                            
                                        </select>
                                    </div>
                                </div>
                            </div>
                            
                               <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>" />
                                  
                                  
                                  <button class="btn btn-primary float-end mt-3">Save Changes</button>
                                    
                                   
                            
                        </form>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4">
                <div class="card">
                    <div class="card-header">
                        <label>Leave Settings</label>
                    </div>
                    <div class="card-body">
                        <form action="/home/update_leaves" method="POST">
                            
                            <div class="row">
                                <?php foreach($this->db->get("leave_types")->result() as $leave) : ?>
                                <?php if($leave->id != 3) :  ?> 
                                <div class="col-6">
                                      <div class="mb-2">
                                        <label class="form-label"><?php echo $leave->name; ?></label>
                                        <input class="form-control" name="<?php echo $leave->id; ?>" placeholder="Leave Count" value="<?php echo $leave->total; ?>">
                                    </div>
                                </div>
                                <?php endif; ?>
                                <?php endforeach; ?>
                                
                                
                            </div>
                            
                               <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>" />
                                  
                                  
                                  <button class="btn btn-primary float-end mt-3">Save Changes</button>
                                    
                                   
                            
                        </form>
                    </div>
                </div>
            </div>
        </div>
                
                
            
        
           
                

<?php include "footer.php"; ?>