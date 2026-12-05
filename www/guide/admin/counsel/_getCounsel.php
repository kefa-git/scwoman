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
$getAnswer = $_POST[getAnswer];
$getState = $_POST[getState];
$getMidx = $_POST[getMidx];
$getY = $_POST[getY];
$getM = $_POST[getM];
$getD = $_POST[getD];

$S_KINDS = $_POST[S_KINDS];
$S_STR = $_POST[S_STR];
$S_REGDATE = $_POST[S_REGDATE];

//$regdate = date('Y-m-d H:i:s');
//echo $mode;
//exit;
if($mode == "Edit"){

	switch ($getCode) {
	case 1: $mCode = "보건의료 서비스"; break;
	case 2: $mCode = "사무회계 서비스"; break;
	case 3: $mCode = "사회복지 서비스"; break;
	case 4: $mCode = "이미용 서비스/청소/제조생산"; break;
	case 5: $mCode = "마케팅 보분야(영업판매)"; break;
	case 6: $mCode = "창업분야"; break;
	}

	$strTable = "sc_counsel";
	$strFields = "m_code={$getCode}, m_answer='{$getAnswer}', m_y={$getY}, m_m={$getM}, m_d={$getD}, state='{$getState}', m_tag='{$mCode}', fk_midx={$getMidx}";
	$strWhere = "cidx = ".$getIdx;
	$result = $CallLB->getAtUpdateField($strFields,$strTable,$strWhere);
	if($result){
		$CallLB->alt_msg4("상담정보가 업데이트되었습니다.","./?S_KINDS={$S_KINDS}&S_STR={$S_STR}&S_REGDATE={$S_REGDATE}");
	}
}
if($mode == "Dele"){

	$strTable = "sc_counsel";
	$strWhere = "cidx = ".$getIdx;
	$result = $CallLB->getAtDeleteField($strTable,$strWhere);
	if($result){
		$CallLB->alt_msg4("상담정보가 삭제되었습니다.","./?S_KINDS={$S_KINDS}&S_STR={$S_STR}&S_REGDATE={$S_REGDATE}");
	}
}
?>

