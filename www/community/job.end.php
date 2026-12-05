<?php
ob_start(); 
session_start();

include ("../lib/class.db.php");
include ("../lib/sc.Class.php");
include $_SERVER["DOCUMENT_ROOT"]."/community/com.php"; 

$jdx = $_POST["jdx"]; 
$CallLB = new LbFront; 
$result = $CallLB->getAtDeleteField("sc_jobs","jdx = ".$jdx);
if($result){
	$CallLB->getAtDeleteField("sc_support","fk_jdx = ".$jdx);
}
echo $result;
?>