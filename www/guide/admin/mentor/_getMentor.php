<?php
ob_start(); 
session_start();

include('../../../_commonA.php');
include('../../../lib/sc.Class.php');

$CallLB = new LbFront; 
//$CallLB->getCookieCheck($getCookieAdUid,3,$returnUrl,1);
$mode = $_POST[mode];
$getCode = $_POST[getCode];
$getIdx = $_POST[getIdx];
$getName = $_POST[getName];
$getProfile = $_POST[getProfile];
$getPass = $_POST[getPass];

$getName = str_replace("'", "&rsquo;",$getName); 
$getProfile = str_replace("'", "&rsquo;",$getProfile);
$getPass = str_replace("'", "&rsquo;",$getPass);
//$regdate = date('Y-m-d H:i:s');
//echo $mode;
//exit;
if($mode == "Regi"){

	$Cn = $CallLB->getAtField("*","sc_mentor","WHERE m_pass = '{$getPass}'");
	if($Cn){
		$CallLB->alt_msg2("중복된 [고유코드] 번호입니다.") ;
	}

	switch ($getCode) {
	case 1: $mCode = "보건의료 서비스"; break;
	case 2: $mCode = "사무회계 서비스"; break;
	case 3: $mCode = "사회복지 서비스"; break;
	case 4: $mCode = "기타서비스(교육/생산)"; break;
	case 5: $mCode = "홍보마케팅 서비스"; break;
	case 6: $mCode = "창업분야"; break;
	}

	$strTable = "sc_mentor";
	$strFields = "m_code, m_name, m_profile, m_tag, m_pass"; 
	$strValues = "{$getCode}, '{$getName}', '{$getProfile}', '{$mCode}', '{$getPass}'";
	$result2 = $CallLB->getAtInsertField($strTable,$strFields,$strValues);
	if($result2){
		$CallLB->alt_msg4("멘토정보가 등록되었습니다.","./");
	}
}
if($mode == "Edit"){

	$Cn = $CallLB->getAtField("*","sc_mentor","WHERE midx <> {$getIdx} AND m_pass = '{$getPass}'");
	if($Cn){
		$CallLB->alt_msg2("중복된 [고유코드] 번호입니다.") ;
	}

	switch ($getCode) {
	case 1: $mCode = "보건의료 서비스"; break;
	case 2: $mCode = "사무회계 서비스"; break;
	case 3: $mCode = "사회복지 서비스"; break;
	case 4: $mCode = "기타서비스(교육/생산)"; break;
	case 5: $mCode = "홍보마케팅 서비스"; break;
	case 6: $mCode = "창업분야"; break;
	}

	$strTable = "sc_mentor";
	$strFields = "m_code={$getCode}, m_name='{$getName}', m_profile='{$getProfile}', m_tag='{$mCode}', m_pass='{$getPass}'";
	$strWhere = "midx = ".$getIdx;
	$result = $CallLB->getAtUpdateField($strFields,$strTable,$strWhere);
	if($result){
		$CallLB->alt_msg4("멘토정보가 수정되었습니다.","./");
	}
}
if($mode == "Dele"){

	$strTable = "sc_mentor";
	$strWhere = "midx = ".$getIdx;
	$result = $CallLB->getAtDeleteField($strTable,$strWhere);
	if($result){
		$CallLB->alt_msg4("멘토정보가 삭제되었습니다.","./");
	}
}
?>