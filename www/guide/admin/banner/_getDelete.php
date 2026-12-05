<?php
/** sc_banner

*/
include('../../../_commonA.php');
include('../../../lib/sc.Class.php');

$CallLB = new LbFront; 

$getIdx    = $_POST[getIdx]; 
if($getIdx){

	$strTable = " sc_banner ";
	$strField = " bDir2, bFile2";
	$strWhere = " WHERE idx = ".$getIdx;
	$result = $CallLB->getAtFieldSelect($strField,$strTable,$strWhere);
	if($result){
		$row = $result->fetch_object(); 
		$pcFolders2 = $row->bDir2;
		$pchNames2  = $row->bFile2;
		if($pchNames2){
			$del_pc2 = $_SERVER[DOCUMENT_ROOT].$pcFolders2.$pchNames2;
			@unlink($del_pc2);
		}

	}
	
	$strTables = " sc_banner ";
	$strFields.= " bDir2='', bFile2=''";
	$strWheres = " idx = ".$getIdx;
	$results = $CallLB->getAtUpdateField($strFields,$strTables,$strWheres);

}else{
	$results = false;
}

$json = array();

$array1 = array("result" => $results); 

array_push($json, $array1);

echo urldecode(json_encode($json));	

?>