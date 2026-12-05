
<?php

include ("../lib/class.db.php");
include ("../lib/sc.Class.php");

$mode       = $_POST["mode"];
$getIdx       = $_POST["getIdx"];
$jobNo      = $_POST["jobNo"]; // 구인넘버
$company    = $_POST["company"]; // 사업장명
$charge     = $_POST["charge"]; //  담당상담원
$category   = $_POST["category"]; //  업종 및 사업내용
$insurance  = $_POST["insurance"]; //  가입보험
$jobType    = $_POST["jobType"]; //  모집직종
$jobPerson  = $_POST["jobPerson"]; //  모집인원
$jobDetail  = $_POST["jobDetail"]; //  직무내용
$education  = $_POST["education"]; //  학력
$age        = $_POST["age"]; //  연령
$zone       = $_POST["zone"]; //  근무예정지
$license    = $_POST["license"]; //  자격면허
$government = $_POST["government"]; //  고용형태
$career     = $_POST["career"]; //  경력조건
$jobPay     = $_POST["jobPay"]; //  급여조건
$timeService = $_POST["timeService"]; //  근무시간
$holiday    = $_POST["holiday"]; //  휴일
$accept     = $_POST["accept"]; //  접수방법
$papers     = $_POST["papers"]; //  제출서류
$startDay   = $_POST["startDay"];
$endDay     = $_POST["endDay"];
$DayCk     = $_POST["DayCk"];
$state     = $_POST["state"];
if(!$endDay){$endDay="채용시까지";}
if(!$jobPerson){$jobPerson = 0;}
//echo $mode;
//exit;
/*
counts 조회수
support 지원자수
regdate 등록일
state 1모집중, 모집완료

$company    = "(주)아라움";

$charge     = "순천인력개발센터";
$category   = "제조업체";
$insurance  = "4대보험";
$jobType    = "사무직";
$jobPerson  = "2";
$jobDetail  = "제품 선별 및 포장";
$education  = "무관";
$age        = "무관";
$zone       = "망양로 506-16";
$license    = "무관";
$government = "고용형태";
$career     = "경력조건";
$jobPay     = "급여조건";
$timeService = "근무시간";
$holiday    = "휴일";
$accept     = "접수방법";
$papers     = "제출서류";
$startDay   = "2020-03-05";
$endDay     = "2020-10-15";
*/

$CallLB = new LbFront; 

if($mode=='Regi'){
	$regdate = date('Y-m-d H:i:s');
	$table  = "sc_jobs";
	$field  = "jobNo,company,charge,category,insurance,jobType,jobPerson,jobDetail,education,age,zone,license,government,";
	$field .= "career,jobPay,timeService,holiday,accept,papers,counts,support,regdate,state,startDay,endDay,DayCk";
	$values = "'{$jobNo}','{$company}','{$charge}','{$category}','{$insurance}','{$jobType}',{$jobPerson},'{$jobDetail}','{$education}','{$age}','{$zone}','{$license}','{$government}',";
	$values.= "'{$career}','{$jobPay}','{$timeService}','{$holiday}','{$accept}','{$papers}',0,0,'{$regdate}',{$state},'{$startDay}','{$endDay}',{$DayCk}";

	$result = $CallLB->getAtInsertField($table,$field,$values);
}
if($mode=='Edit'){
	$table  = "sc_jobs";
	$field  = "jobNo='{$jobNo}',company='{$company}',charge='{$charge}',category='{$category}',insurance='{$insurance}',jobType='{$jobType}',";
	$field .= "jobPerson={$jobPerson},jobDetail='{$jobDetail}',education='{$education}',age='{$age}',zone='{$zone}',license='{$license}',";
	$field .= "government='{$government}',career='{$career}',jobPay='{$jobPay}',timeService='{$timeService}',holiday='{$holiday}',accept='{$accept}',";
	$field .= "papers='{$papers}',state={$state},startDay='{$startDay}',endDay='{$endDay}',DayCk={$DayCk}";
	$where = "jdx=".$getIdx;
	$result = $CallLB->getAtUpdateField($field,$table,$where);
}
echo $result;



?>