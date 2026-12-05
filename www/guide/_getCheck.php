<?php
ob_start(); 
session_start();

include('../_commonA.php');
include('../lib/sc.Class.php');

$CallLB = new LbFront; 

$S_KINDS = $_REQUEST["S_KINDS"];
$S_STR = $_REQUEST["S_STR"];
$page = $_REQUEST["page"];;
$getIdx = $_REQUEST["getIdx"];
$getPass = $_REQUEST["getPass"];
$getMentorCode = $_REQUEST["getPass"];

if($getPass){

	$getPass = MD5($getPass);
	$resultMidx = $CallLB->getAtField("midx","sc_mentor","WHERE m_pass = '{$getMentorCode}'");
	if($resultMidx){
			SETCOOKIE ("COOKIE_IDX",    $getIdx,  time()+864000,"/");
			SETCOOKIE ("COOKIE_MENTOR", $resultMidx,  time()+864000,"/");
			$CallLB->alt_msg6("./04_02_view.php?getIdx={$getIdx}&page={$page}&S_KINDS={$S_KINDS}&S_STR={$S_STR}");
	}else{
		$result = $CallLB->getAtField("cidx","sc_counsel","WHERE cidx = {$getIdx} AND m_pass = '{$getPass}'");
		if($result){
			SETCOOKIE ("COOKIE_IDX",    $getIdx,  time()+864000,"/");
			$CallLB->alt_msg6("./04_02_view.php?getIdx={$getIdx}&page={$page}&S_KINDS={$S_KINDS}&S_STR={$S_STR}");
		}else{
			$CallLB->alt_msg2("비밀번호가 일치하지 않습니다");
		}
	}

}
?>
