<?php
ob_start(); 
session_start();

include('../_commonA.php');
include('../lib/sc.Class.php');

$CallLB = new LbFront; 

$mode      = $_POST[mode];
$getId     = $_POST[id];
$getPass   = $_POST[pass];
$returnUrl = $_POST[returnUrl];

if($mode=='login'){
	$resultCn = $CallLB->getAtObjectField("count(*)","sc_admin","WHERE ad_id = '{$getId}'");
	//echo "<br>resultCn : ".$resultCn;
	if($resultCn){
		$getPass = MD5($getPass);
		$resultPass = $CallLB->getAtObjectField("count(*)","sc_admin","WHERE ad_id = '{$getId}' AND ad_pw = '{$getPass}'");
		if($resultPass){
			$getLv = $CallLB->getAtField("ad_lv","sc_admin","WHERE ad_id = '{$getId}'");
			SETCOOKIE ("COOKIE_ADID",    $getId,  time()+864000,"/");	   // 관리자 아이디, 담당자 아이디
			SETCOOKIE ("COOKIE_ADLEVEL", $getLv,  time()+864000,"/");      // 레벨
			SETCOOKIE ("COOKIE_ADNIC",   "순천여성인력개발센터", time()+864000,"/");      // 이름
			if($getLv=='A'){
				if($returnUrl){
					echo "<script>parent.location.href='{$returnUrl}';</script>";exit;
				}else{
					echo "<script>parent.location.href='job_01.php';</script>";exit;
				}
			}
			if($getLv=='B'){
				echo "<script>parent.location.href='/guide/admin/banner/';</script>";exit;
			}
		}else{
			echo "<script>alert('비밀번호를 다시 입력해 주세요');</script>";exit;
		}
	}else{
		echo "<script>alert('아이디를 다시 입력해 주세요');</script>";exit;
	}	
}else{
	SETCOOKIE ("COOKIE_ADID", "", 0, "/");   
	SETCOOKIE ("COOKIE_ADLEVEL", "", 0, "/"); 	
	SETCOOKIE ("COOKIE_ADNIC", "", 0, "/"); 

	echo "<script>parent.location.href='/';</script>";exit;
}


?>
