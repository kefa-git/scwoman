<?php
include ("../_commonA.php");
include ("../lib/sc.Class.php");

$getIdx = $_POST["getIdx"];
$getContent = $_POST["getContent"];
$getContent = str_replace("'", "&rsquo;",$getContent);

if($getContent){
	
	$CallLB = new LbFront; 

	$table  = "sc_counsel";
	$field  = "fk_midx={$getCookieMentor}, a_op2='{$getContent}'";
	$where = "cidx=".$getIdx;
	$result = $CallLB->getAtUpdateField($field,$table,$where);
}

echo $result;

?>