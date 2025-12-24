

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
                                <li class="breadcrumb-item active" aria-current="page">Principal Dashboard</li>
                            </ol>
                        </nav>
                    </div>
                    <div class="d-flex my-xl-auto right-content align-items-center flex-wrap ">
                        <div class="me-2 mb-2">
                            
                        </div>
                        <!--<div class="mb-2">-->
                        <!--    <a href="#" data-bs-toggle="modal" data-bs-target="#add_leaves" class="btn btn-primary d-flex align-items-center"><i class="ti ti-circle-plus me-2"></i>Apply Leave</a>-->
                        <!--</div>-->
                        
                    </div>
                </div>
                <!-- /Breadcrumb -->


<div class="row">
                <div class="col-xl-3 col-md-6">
                    <div class="card position-relative" style="cursor: pointer;" onclick="location.href='/home/departments';">
                        <div class="card-body">
                            <div class="d-flex align-items-center mb-3">
                                <div class="avatar avatar-md br-10 icon-rotate bg-primary flex-shrink-0">
                                    <span class="d-flex align-items-center"><i class="ti ti-building text-white fs-16"></i></span>
                                </div>
                                <div class="ms-3">
                                    <p class="fw-medium text-truncate mb-1">Departments</p>
                                    <h5><?php echo $this->db->get("departments")->num_rows(); ?></h5>
                                </div>
                            </div>
                           
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6">
                    <div class="card position-relative" style="cursor: pointer;" onclick="location.href='/home/users';">
                        <div class="card-body">
                            <div class="d-flex align-items-center mb-3">
                                <div class="avatar avatar-md br-10 icon-rotate bg-secondary flex-shrink-0">
                                    <span class="d-flex align-items-center"><i class="ti ti-users text-white fs-16"></i></span>
                                </div>
                                <div class="ms-3">
                                    <p class="fw-medium text-truncate mb-1">Staff</p>
                                    <h5><?php echo $this->db->query("SELECT * FROM users where role != 1")->num_rows(); ?></h5>
                                </div>
                            </div>
                           
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6">
                    <div class="card position-relative" style="cursor: pointer;" onclick="location.href='/home/leaves_history/approved';">
                        <div class="card-body">
                            <div class="d-flex align-items-center mb-3">
                                <div class="avatar avatar-md br-10 icon-rotate bg-success flex-shrink-0">
                                    <span class="d-flex align-items-center"><i class="ti ti-door-exit text-white fs-16"></i></span>
                                </div>
                                <div class="ms-3">
                                    <p class="fw-medium text-truncate mb-1">Leaves Granted</p>
                                    <h5><?php echo $this->db->query("SELECT * FROM leaves where status='Approved'")->num_rows(); ?></h5>
                                </div>
                            </div>
                            
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6">
                    <div class="card position-relative" style="cursor: pointer;" onclick="location.href='/home/leaves_history/rejected';">
                        <div class="card-body">
                            <div class="d-flex align-items-center mb-3">
                                <div class="avatar avatar-md br-10 icon-rotate bg-danger flex-shrink-0">
                                    <span class="d-flex align-items-center"><i class="ti ti-door-exit text-white fs-16"></i></span>
                                </div>
                                <div class="ms-3">
                                    <p class="fw-medium text-truncate mb-1">Leaves Rejected</p>
                                    <h5><?php echo $this->db->query("SELECT * FROM leaves where status='Rejected'")->num_rows(); ?></h5>
                                </div>
                            </div>
                        
                        </div>
                    </div>
                </div>
            </div>