<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Home extends CI_Controller {


	public function index()
	{
	    if(isset($_SESSION['uid']))
	    {
	       $this->load->view('dashboard');
	    }else{
	       $this->load->view('login');
	    }
	}
	
	public function login()
	{
	   $email = $this->input->post("email");
	   $password = $this->input->post("password");
	   $result = $this->db->get_where("users",["email" => $email]);
	   if($result->num_rows() != 0)
	   {
	       $user = $result->row();
	       if($user->password == $password)
	       {
	           $_SESSION['uid'] = $user->id;
	           $this->alert->success("Login Successful.");
	           
	       }else{
	            $this->alert->error("Wrong Password");
	       }
	   }else{
	       $this->alert->error("User not found.");
	   }
	}
	
	public function users()
	{
	    if(isset($_SESSION['uid']))
	    {
	        $user = $this->db->get_where("users",["id" => $_SESSION['uid']])->row();
	        if($user->role == 1 || $user->role == 2)
	        {
	            $this->load->view('users');
	        }else{
	            $this->alert->error("You are not authorized");
	        }
	       
	    }else{
	       $this->alert->error("you are not logged in","/");
	    }
	}
	
	public function departments()
	{
	     if(isset($_SESSION['uid']))
	    {
	       $user = $this->db->get_where("users",["id" => $_SESSION['uid']])->row();
	        if($user->role == 1)
	        {
	            $this->load->view('departments');
	        }else{
	            $this->alert->error("You are not authorized");
	        }
	    }else{
	       $this->alert->error("you are not logged in","/");
	    }
	}
	
	public function add($table)
	{
	     if(isset($_SESSION['uid']))
	    {
	        if($table == "users")
	        {
	            $email = $this->input->post("email");
	            $phone = substr(trim(str_replace(" ","",$_POST["phone"])),-10);
	            $rows = $this->db->query("SELECT * FROM users WHERE email='$email' || phone='$phone'")->num_rows();
	            if($rows == 0)
	            {
	                $idata = $_POST;
	                $idata["phone"] = substr(trim(str_replace(" ","",$idata["phone"])),-10);
	                
	                $this->db->insert($table,$idata);
	                $this->alert->success("User Added Successfully");
	            }else{
	                 $this->alert->error("Email / Phone is already exists");
	            }
	            
	        }elseif($table == "compensations") {
	             $idata = $_POST;
	             $user = $this->db->get_where("users",["id" => $_SESSION['uid']])->row();
	             $idata['uid'] = $user->id;
	             $idata['role'] = $user->role;
	             $idata['department'] = $user->department;
	             $this->db->insert($table,$idata);
	             $this->alert->success("Data Added Successfully");
	             
	        }else{
	             $this->db->insert($table,$_POST);
	             $this->alert->success("Data Added Successfully");
	        }
	        
	     
	      
	    }else{
	       $this->alert->error("you are not logged in","/");
	    }
	}
	
	public function update($table,$id)
	{
	     if(isset($_SESSION['uid']))
	    {
	      $this->db->update($table,$_POST,["id" => $id]);
	      $this->alert->success("Data Updated Successfully");
	      
	    }else{
	       $this->alert->error("you are not logged in","/");
	    }
	}
	
	public function remove($table,$id)
	{
	    if(isset($_SESSION['uid']))
	    {
	      $this->db->delete($table,["id" => $id]);
	      $this->alert->success("Data Deleted Successfully");
	      
	    }else{
	       $this->alert->error("you are not logged in","/");
	    }
	}
	
	public function get_user_edit()
	{
	    if(isset($_SESSION['uid']))
	    {
	      $this->load->view("partial/editUser",["user" => $this->db->get_where("users",["id" => $_GET['id']])->row()]);
	      
	    }else{
	       $this->alert->error("you are not logged in","/");
	    }
	}
	
	public function leaves()
	{
	    if(isset($_SESSION['uid']))
	    {
	      $this->load->view("leaves");
	      
	    }else{
	       $this->alert->error("you are not logged in","/");
	    }
	}
	
	public function compensations()
	{
	    if(isset($_SESSION['uid']))
	    {
	      $this->load->view("compensations");
	      
	    }else{
	       $this->alert->error("you are not logged in","/");
	    }
	}
	
	public function leaves_history($status)
	{
	    if(isset($_SESSION['uid']))
	    {
	        $user = $this->db->get_where("users",["id" => $_SESSION['uid']])->row();
	        if($user->role == 1)
	        {
	             $this->load->view("leaves_history",["leaves" => $this->db->get_where("leaves",["status" => $status=="approved"?"Approved":"Rejected"])->result()]);
	        }else{
	            $this->alert->error("Your are not authorized");
	        }
	      
	    }else{
	       $this->alert->error("you are not logged in","/");
	    }
	}
	
	public function settings()
	{
	    if(isset($_SESSION['uid']))
	    {
	        $user = $this->db->get_where("users",["id" => $_SESSION['uid']])->row();
	        if($user->role == 1)
	        {
	            $this->load->view('settings');
	        }else{
	            $this->alert->error("You are not authorized");
	        }
	      
	    }else{
	       $this->alert->error("you are not logged in","/");
	    }
	}
	
	public function save_settings()
	{
	     if(isset($_SESSION['uid']))
	    {
	        
	        $user = $this->db->get_where("users",["id" => $_SESSION['uid']])->row();
	        if($user->role == 1)
	        {
	        foreach($_POST as $name => $value)
	        {
	            $this->db->update("settings",["value" => $value],["name" => $name]);
	        }
	       $this->alert->success("Settings Updated Successfully");
	       
	        }else{
	             $this->alert->error("You are not authorized");
	        }
	      
	    }else{
	       $this->alert->error("you are not logged in","/");
	    }
	}
	
	public function update_leaves()
	{
	     if(isset($_SESSION['uid']))
	    {
	        
	         $user = $this->db->get_where("users",["id" => $_SESSION['uid']])->row();
	        if($user->role == 1)
	        {
	            
	        foreach($_POST as $name => $value)
	        {
	            $this->db->update("leave_types",["total" => $value],["id" => $name]);
	        }
	       $this->alert->success("Settings Updated Successfully");
	       
	        }else{
	             $this->alert->error("You are not authorized");
	        }
	      
	      
	    }else{
	       $this->alert->error("you are not logged in","/");
	    }
	}
	
	public function get_available_leaves()
	{
	    if(isset($_SESSION['uid']))
	    {
	        $user = $this->db->get_where("users",["id" => $_SESSION['uid']])->row();
	        $total_casual_leaves = $this->db->get_where("leave_types",["id" => 1])->row()->total;
            $total_medical_leaves = $this->db->get_where("leave_types",["id" => 2])->row()->total;
            
            $total_casual_leaves_taken = $this->db->query("SELECT * FROM leaves WHERE uid=$user->id AND status != 'Rejected' AND leave_type=1")->num_rows();
            $total_medical_leaves_taken = $this->db->query("SELECT * FROM leaves WHERE uid=$user->id AND status != 'Rejected' AND leave_type=2")->num_rows();
            $total_compensation_leaves_taken = $this->db->query("SELECT * FROM leaves WHERE uid=$user->id AND status != 'Rejected' AND leave_type=3")->num_rows();
            
            $remaining_casual_leaves = $total_casual_leaves - $total_casual_leaves_taken;
            $remaining_medical_leaves = $total_medical_leaves - $total_medical_leaves_taken;
            $remaining_compensation_leaves = $user->available_compensation;
            
            if($_GET['id'] == 1)
            {
                echo $remaining_casual_leaves;
            }
            
            if($_GET['id'] == 2)
            {
                echo $remaining_medical_leaves;
            }
            
            if($_GET['id'] == 3)
            {
                echo $remaining_compensation_leaves;
            }
	      
	    }else{
	       $this->alert->error("you are not logged in","/");
	    }
	}
	
	public function apply_leave()
	{
	    if(isset($_SESSION['uid']))
	    {
	        $user = $this->db->get_where("users",["id" => $_SESSION['uid']])->row();
	        echo "<pre>";
	        $idata = $_POST;
	        $idata['uid'] = $user->id;
	        $idata['role'] = $user->role;
	        $idata['department'] = $user->department;
	        $idata['status'] = "Pending";
	        if($user->role == 2)
	        {
	            $idata['first_status'] = "Approved";
	        }else{
	            $idata['first_status'] = "Pending";
	        }
	        
	        $idata['second_status'] = "Pending";
	        
	        if (isset($_FILES['file']) && $_FILES['file']['error'] === UPLOAD_ERR_OK) {
    $allowedExtensions = ['jpg', 'jpeg', 'png', 'pdf'];
    
    // Get file details
    $fileTmpPath = $_FILES['file']['tmp_name'];
    $fileOriginalName = $_FILES['file']['name'];
    $fileSize = $_FILES['file']['size'];
    $fileExt = strtolower(pathinfo($fileOriginalName, PATHINFO_EXTENSION));

    // Validate file extension
    if (in_array($fileExt, $allowedExtensions)) {
        // Generate a random file name
        $randomFileName = uniqid() . '.' . $fileExt;

        // Upload directory
        $uploadDir = './uploads/';
        
        // Ensure upload directory exists
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        // Upload file
        $destinationPath = $uploadDir . $randomFileName;
        if (move_uploaded_file($fileTmpPath, $destinationPath)) {
            $idata['file'] =  $randomFileName;
        } else {
            $this->alert->error("Error moving the uploaded file.");
        }
    } else {
        $this->alert->error("Invalid file type. Only JPG, JPEG, PNG, and PDF are allowed.");
    }
} else {
    $this->alert->error("No file uploaded or an error occurred.");
}
	        
	        $this->db->insert("leaves",$idata); 
	        $this->alert->success("Leave Submitted Successfully");
	        
	        
	      
	    }else{
	       $this->alert->error("you are not logged in","/");
	    }
	}
	
	public function logout()
	{
	    session_destroy();
	    redirect("/");
	}
	
	public function change_password()
	{
	    if(isset($_SESSION['uid']))
	    {
	        
	            $this->load->view('change_password');
	       
	      
	    }else{
	       $this->alert->error("you are not logged in","/");
	    }
	}
	
	public function change_password_post()
	{
	    if(isset($_SESSION['uid']))
	    {
	         $user = $this->db->get_where("users",["id" => $_SESSION['uid']])->row();
	         $current_password = $this->input->post("current_password");
	         $new_password = $this->input->post("new_password");
	         $confirm_password = $this->input->post("confirm_password");
	         
	         if($current_password == $user->password)
	         {
	             if($new_password == $confirm_password)
	             {
	                 $this->db->update("users",["password" => $new_password],["id" => $user->id]);
	                 
	                 $this->alert->success("Password Changed Successfully");
	             }else{
	                  $this->alert->error("new password & confirm password not matched");
	             }
	         }else{
	             $this->alert->error("Current password not matched");
	         }
	       
	      
	    }else{
	       $this->alert->error("you are not logged in","/");
	    }
	}
	
	public function leave_requests()
	{
	    if(isset($_SESSION['uid']))
	    {
	       $user = $this->db->get_where("users",["id" => $_SESSION['uid']])->row();
	        if($user->role == 1 || $user->role == 2)
	        {
	            $this->load->view('leave_requests');
	        }else{
	            $this->alert->error("You are not authorized");
	        }
	    }else{
	       $this->alert->error("you are not logged in","/");
	    }
	}
	
	public function compensation_requests()
	{
	    if(isset($_SESSION['uid']))
	    {
	        $user = $this->db->get_where("users",["id" => $_SESSION['uid']])->row();
	        if($user->role == 1 || $user->role == 2)
	        {
	            $this->load->view('compensation_requests');
	        }else{
	            $this->alert->error("You are not authorized");
	        }
	    }else{
	       $this->alert->error("you are not logged in","/");
	    }
	}
	
	public function approve_leave($id)
	{
	    if(isset($_SESSION['uid']))
	    {
	       $user = $this->db->get_where("users",["id" => $_SESSION['uid']])->row();
	       $leave = $this->db->get_where("leaves",["id" => $id])->row();
	       if($user->role == 2)
	       {
	           if($leave->role == 3)
	           {
	               if($leave->first_status == "Pending")
	               {
	                   //update to approved by HOD
	                   $this->db->update("leaves",["first_status" => "Approved"],["id" => $leave->id]);
	                   $this->sendAproovedEmail($leave,$user);
	               }
	           }
	           
	       }
	       
	       
	       if($user->role == 1)
	       {
	           
	           if($leave->second_status == "Pending")
	           {
	               //update to approved by Principal
	               $this->db->update("leaves",["second_status" => "Approved","status" => "Approved"],["id" => $leave->id]);
	               $this->sendAproovedEmail($leave,$user);
	           }
	       }
	       
	       $this->alert->success("Leave Approved Successfully");
	       
	    }else{
	       $this->alert->error("you are not logged in","/");
	    }
	}
	
	
	public function reject_leave()
	{
	    if(isset($_SESSION['uid']))
	    {
	       $user = $this->db->get_where("users",["id" => $_SESSION['uid']])->row();
	       $leave = $this->db->get_where("leaves",["id" => $_POST['id']])->row();
	       $reason = $this->input->post("reason");
	       
	       if($user->role == 2)
	       {
	           if($leave->role == 3)
	           {
	               if($leave->first_status == "Pending")
	               {
	                   //update to approved by HOD
	                   $this->db->update("leaves",["first_status" => "Rejected","second_status" => "Rejected","status" => "Rejected","reject_reason_first" => $reason],["id" => $leave->id]);
	                   $this->sendRejectedEmail($leave,$user);
	               }
	           }
	           
	       }
	       
	       
	       if($user->role == 1)
	       {
	           
	           if($leave->second_status == "Pending")
	           {
	               //update to approved by Principal
	               $this->db->update("leaves",["second_status" => "Rejected","status" => "Rejected", "reject_reason_second" => $reason],["id" => $leave->id]);
	               $this->sendRejectedEmail($leave,$user);
	           }
	       }
	       
	       $this->alert->success("Leave Rejected Successfully");
	       
	    }else{
	       $this->alert->error("you are not logged in","/");
	    }
	}
	
	public function user($id)
	{
	    if(isset($_SESSION['uid']))
	    {
	        $user = $this->db->get_where("users",["id" => $_SESSION['uid']])->row();
	        if($user->role == 1 || $user->role == 2)
	        {
	            $this->load->view('user',["euser" => $this->db->get_where("users",["id" => $id])->row()]);
	        }else{
	            $this->alert->error("You are not authorized");
	        }
	      
	    }else{
	       $this->alert->error("you are not logged in","/");
	    }
	}
	
	private function sendAproovedEmail($leave,$user)
	{
	    $leaveUser = $this->db->get_where("users",["id" => $leave->uid])->row();
	    if($user->role == 2)
	    {
	        $this->sendEmail($leaveUser->email,"Leave Request Approved by HOD","Dear $leaveUser->name,<br> Your leave request from $leave->from_date to $leave->from_date has been reviewed and approved by the Head of Department (HOD). Please ensure proper handover of tasks before your leave.<br> For any further assistance, feel free to reach out.<br>Best regards");
	    }
	    
	    if($user->role == 1)
	    {
	        $this->sendEmail($leaveUser->email,"Leave Request Approved by Principal","Dear $leaveUser->name, <br>We are pleased to inform you that your leave request from $leave->from_date to $leave->from_date has been approved by the Principal. Kindly coordinate with your team before proceeding on leave.<br>Wishing you a pleasant time off.<br>Best regards,");
	    }
	}
	
	private function sendRejectedEmail($leave,$user)
	{
	    $leaveUser = $this->db->get_where("users",["id" => $leave->uid])->row();
	    if($user->role == 2)
	    {
	        $this->sendEmail($leaveUser->email,"Leave Request Rejected by HOD","Dear $leaveUser->name,<br>Unfortunately, your leave request from $leave->from_date to $leave->from_date has been reviewed and rejected by the Head of Department (HOD).<br>Reason for Rejection: $leave->reject_reason_first <br>If you need further clarification or wish to resubmit the request with modifications, please get in touch.<br>Best regards");
	    }
	    
	    if($user->role == 1)
	    {
	        $this->sendEmail($leaveUser->email,"Leave Request Rejected by Principal","Dear $leaveUser->name,<br>We regret to inform you that your leave request from $leave->from_date to $leave->from_date has been rejected by the Principal.<br>Reason for Rejection: $leave->reject_reason_second <br>For further discussion or any alternative arrangements, please reach out.<br>Best regards,");
	        
	        $departmentHead = $this->db->get_where("users",["department" => $leaveUser->department,"role" => 2])->row();
	        
	        $this->sendEmail($departmentHead->email,"Leave Request Rejected by Principal","Dear $departmentHead->name,<br> leave request from $leave->from_date to $leave->from_date has been rejected by the Principal of $leaveUser->name.<br>Reason for Rejection: $leave->reject_reason_second <br>For further discussion or any alternative arrangements, please reach out.<br>Best regards,");
	        
	        
	    }
	}
	
	public function sendEmail($email, $subject,$message)
	{
	    // Email configuration
    $config = array(
        'protocol'  => 'smtp',
        'smtp_host' => 'smtp.gmail.com', // Replace with your SMTP host
        'smtp_port' => 587, // Common ports: 25, 465 (SSL), 587 (TLS)
        'smtp_user' => 'nagpur.nitpoly@gmail.com', // SMTP Username
        'smtp_pass' => 'gszi nawo wfgv rwfr', // SMTP Password
        'smtp_crypto' => 'tls',
        'mailtype'  => 'html',
        'charset'   => 'utf-8',
        'newline'   => "\r\n",
        'wordwrap'  => TRUE
    );

    $this->email->initialize($config);

    // Set email details
    $this->email->from('nagpur.nitpoly@gmail.com', 'NIT Polytechnic');
    $this->email->to($email);
    $this->email->subject($subject);

    $template = file_get_contents("./template.html");
    $template = str_replace("{{subject}}",$subject,$template);
    $template = str_replace("{{message}}",$message,$template);

    // HTML email content
    $message = $template;

    $this->email->message($message);

    // Send email and handle the result
    $this->email->send();
    
    
	}
	
	
	
	
	
	
	public function approve_compensation($id)
	{
	
	    if(isset($_SESSION['uid']))
	    {
	       $user = $this->db->get_where("users",["id" => $_SESSION['uid']])->row();
	       $leave = $this->db->get_where("compensations",["id" => $id])->row();
	        $cuser = $this->db->get_where("users",["id" => $leave->uid])->row();
	       if($user->role == 2)
	       {
	           if($leave->role == 3)
	           {
	               if($leave->first_status == "Pending")
	               {
	                   //update to approved by HOD
	                   $this->db->update("compensations",["first_status" => "Approved"],["id" => $leave->id]);
	                   //$this->sendAproovedEmail($leave,$user);
	               }
	           }
	           
	       }
	       
	       if($user->role == 1)
	       {
	           
	           if($leave->second_status == "Pending")
	           {
	               //update to approved by Principal
	               $this->db->update("compensations",["second_status" => "Approved","status" => "Approved"],["id" => $leave->id]);
	               $this->db->update("users",["available_compensation" => ($cuser->available_compensation + $leave->no_of_days)],["id" => $cuser->id]);
	               //$this->sendCAproovedEmail($leave,$user);
	           }
	       }
	       
	       $this->alert->success("Compensation Approved Successfully");
	       
	    }else{
	       $this->alert->error("you are not logged in","/");
	    }
	}
	
	
	public function reject_compensation()
	{
	    if(isset($_SESSION['uid']))
	    {
	       $user = $this->db->get_where("users",["id" => $_SESSION['uid']])->row();
	       $leave = $this->db->get_where("compensations",["id" => $_POST['id']])->row();
	      
	       $reason = $this->input->post("reason");
	       
	       if($user->role == 2)
	       {
	           if($leave->role == 3)
	           {
	               if($leave->first_status == "Pending")
	               {
	                   //update to approved by HOD
	                   $this->db->update("compensations",["first_status" => "Rejected","second_status" => "Rejected","status" => "Rejected","rejection_reason" => $reason],["id" => $leave->id]);
	                   //$this->sendRejectedEmail($leave,$user);
	               }
	           }
	           
	       }
	       
	       
	       if($user->role == 1)
	       {
	           
	           if($leave->second_status == "Pending")
	           {
	               //update to approved by Principal
	               $this->db->update("compensations",["second_status" => "Rejected","status" => "Rejected", "rejection_reason" => $reason],["id" => $leave->id]);
	               //$this->sendRejectedEmail($leave,$user);
	           }
	       }
	       
	       $this->alert->success("Compensation Rejected Successfully");
	       
	    }else{
	       $this->alert->error("you are not logged in","/");
	    }
	}
	
	
	
	
}
