<?php
ob_start(); 
session_start();

include('../_commonA.php');
include('../lib/sc.Class.php');

$CallLB = new LbFront; 
//$CallLB->getCookieCheck($getCookieAdUid,3,$returnUrl,1);
$mode = $_POST[mode];
$getCode = $_POST[getCode];
$getIdx = $_POST[getIdx];
$getAnswer = $_POST[getAnswer];
$getName = $_POST[getName];
$getPass = $_POST[getPass];
$getEmail = $_POST[getEmail];
$getHp = $_POST[getHp];
$getTitle = $_POST[getTitle];
$getContent = $_POST[getContent];
$getY = $_POST[getY];
$getM = $_POST[getM];
$getD = $_POST[getD];

$getIp = $_SERVER["REMOTE_ADDR"];
$regdate = date('Y-m-d H:i:s');

$S_KINDS = $_REQUEST["S_KINDS"];
$S_STR = $_REQUEST["S_STR"];
$getIdx = $_REQUEST["getIdx"];
$page = $_REQUEST["page"];

//echo $mode;
//exit;
if($getPass){
	$getPassMD5 = MD5($getPass);
}
switch ($getCode) {
	case 1: $mCode = "보건의료 서비스"; break;
	case 2: $mCode = "사무회계 서비스"; break;
	case 3: $mCode = "사회 서비스"; break;
	case 4: $mCode = "기타서비스(교육/생산)"; break;
	case 5: $mCode = "홍보마케팅 서비스"; break;
	case 6: $mCode = "창업분야"; break;
}

if($mode == "Regi"){

	$getState = "접수";

	$strTable = "sc_counsel";
	$strField = "m_code, m_answer, m_title, m_name, m_pass, m_email, m_hp, m_y, m_m, m_d, m_content, regdate, state, ip, m_tag";
	$strValue = "{$getCode}, '{$getAnswer}', '{$getTitle}', '{$getName}', '{$getPassMD5}', '{$getEmail}', '{$getHp}', {$getY}, {$getM}, {$getD}, '{$getContent}', '{$regdate}', '{$getState}', '{$getIp}', '{$mCode}'";
	$result = $CallLB->getAtInsertField($strTable,$strField,$strValue);
	if($result){
		$CallLB->alt_msg4("상담정보가 등록되었습니다.","./04_02.php?page=".$page."&S_KINDS=".$S_KINDS."&S_STR=".$S_STR);
	}
}

if($mode == "Edit"){

	$strTable = "sc_counsel";
	$resultPw = $CallLB->getAtField("m_pass",$strTable,"WHERE cidx = ".$getIdx);
	if($resultPw == $getPassMD5){
		$strField = "m_code={$getCode}, m_answer='{$getAnswer}', m_title='{$getTitle}', m_name='{$getName}', ";
		$strField.= "m_pass='{$getPassMD5}', m_email='{$getEmail}', m_hp='{$getHp}', m_y = {$getY}, m_m = {$getM}, m_d = {$getD}, m_content='{$getContent}', ip='{$getIp}', m_tag='{$mCode}'";
		$strWhere = "cidx = ".$getIdx;
		$result = $CallLB->getAtUpdateField($strField,$strTable,$strWhere);
		if($result){
			$CallLB->alt_msg4("상담정보가 업데이트되었습니다.","./04_02.php?page=".$page."&S_KINDS=".$S_KINDS."&S_STR=".$S_STR);
		}
	}else{
		$CallLB->alt_msg2("비밀번호가 일치하지 않습니다");
	}
}
if($mode == "Dele"){

	$strTable = "sc_counsel";
	$strWhere = "cidx = ".$getIdx;
	$result = $CallLB->getAtDeleteField($strTable,$strWhere);
	if($result){
		$CallLB->alt_msg4("상담정보가 삭제되었습니다.","./04_02.php");
	}
}
?>