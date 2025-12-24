<?php 
class Alert{

	public function success($msg,$redirectUrl = "")
	{
        $_SESSION['alert'] = ["type" => "success", "msg" => $msg];
        if($redirectUrl != "")
        {
           echo '<script>location.href = "'.$redirectUrl.'";</script>';
        }else{
           echo '<script>location.href = document.referrer;</script>';
        }
	}

	public function error($msg,$redirectUrl = "")
	{
        $_SESSION['alert'] = ["type" => "error", "msg" => $msg];
        if($redirectUrl != "")
        {
           echo '<script>location.href = "'.$redirectUrl.'";</script>';
        }else{
           echo '<script>location.href = document.referrer;</script>';
        }
	}

	public function warning($msg,$redirectUrl = "")
	{
        $_SESSION['alert'] = ["type" => "warning", "msg" => $msg];
        if($redirectUrl != "")
        {
           echo '<script>location.href = "'.$redirectUrl.'";</script>';
        }else{
           echo '<script>location.href = document.referrer;</script>';
        }
	}



}