<?php
/** sc_banner

*/
include('../../../_commonA.php');
include('../../../lib/sc.Class.php');

$CallLB = new LbFront; 

$mode      = $_POST[mode];
$getIdx    = $_POST[getIdx]; 
$getArea   = $_POST[getArea];
$getLink   = $_POST[getLink];
$getTarget = $_POST[getTarget];

if($mode=="Regi"){
	if($_FILES['image']['name']==""){
		$CallLB->alt_msg2("이미지 파일을 선택해 주세요.");
	}
}

if($_FILES['image']['name']<>""){

	$tmp_file  = $_FILES['image']['tmp_name'];
	$filesize  = $_FILES['image']['size'];
	$filename  = $_FILES['image']['name'];
	$file_type = explode(".", $filename);
	// 아래의 문자열이 들어간 파일은 -x 를 붙여서 웹경로를 알더라도 실행을 하지 못하도록 함
    $pc_name = preg_replace("/\.(php|phtm|htm|cgi|pl|exe|jsp|asp|inc)/i", "$0-x", $filename);
	$req_date = date("YmdHis");
	$pc_name_tmp = "1_".$req_date.".".$file_type[count($file_type)-1];

	$savepath_pc = "/nData/banner/";
	$filepath_pc = $_SERVER["DOCUMENT_ROOT"]."/nData/banner/".$pc_name_tmp;
	if($pc_name)
	{
		if ( file_exists($filepath_pc) ) 
		{	
			$error_code = move_uploaded_file($tmp_file, $filepath_pc) or die($_FILES['image']['error'][$i]);
		}
		else
		{
			$error_code = move_uploaded_file($tmp_file, $filepath_pc) or die($_FILES['image']['error'][$i]);
		}
	}
	else
	{
		//echo "파일없음";
	}
}else{
	if($mode == 'Regi'){
		$CallLB->alt_msg2('PC 이미지를 선택해 주세요!');
	}
}

if($_FILES['image2']['name']<>""){

	$tmp_file2  = $_FILES['image2']['tmp_name'];
	$filesize2  = $_FILES['image2']['size'];
	$filename2  = $_FILES['image2']['name'];
	$file_type2 = explode(".", $filename2);
	// 아래의 문자열이 들어간 파일은 -x 를 붙여서 웹경로를 알더라도 실행을 하지 못하도록 함
    $pc_name2 = preg_replace("/\.(php|phtm|htm|cgi|pl|exe|jsp|asp|inc)/i", "$0-x", $filename2);
	$req_date = date("YmdHis");
	$pc_name_tmp2 = "2_".$req_date.".".$file_type2[count($file_type2)-1];

	$savepath_pc2 = "/nData/doc/";
	$filepath_pc2 = $_SERVER["DOCUMENT_ROOT"]."/nData/doc/".$pc_name_tmp2;
	if($pc_name2)
	{
		if ( file_exists($filepath_pc2) ) 
		{	
			$error_code = move_uploaded_file($tmp_file2, $filepath_pc2) or die($_FILES['image2']['error'][$i]);
		}
		else
		{
			$error_code = move_uploaded_file($tmp_file2, $filepath_pc2) or die($_FILES['image2']['error'][$i]);
		}
	}
	else
	{
		//echo "파일없음";
	}
}

if($mode=="Regi"){
	$regdate  = date('Y-m-d H:i:s');
	$strTable = " sc_banner";
	$strField = " bArea, bDir, bFile, bDir2, bFile2, bLink, bTarget, regdate";
	$strValue = "'{$getArea}', '{$savepath_pc}', '{$pc_name_tmp}', '{$savepath_pc2}', '{$pc_name_tmp2}', '{$getLink}', '{$getTarget}', '{$regdate}'";
	$results  = $CallLB->getAtInsertField($strTable,$strField,$strValue);
}


if($mode=="Edit"){

	if($_FILES['image']['name']<>""){
		$strTable = " sc_banner ";
		$strField = " bDir, bFile";
		$strWhere = " WHERE idx = ".$getIdx;
		$result = $CallLB->getAtFieldSelect($strField,$strTable,$strWhere);
		if($result){
			$row = $result->fetch_object(); 
			if($_FILES['image']['name']<>""){
				$pcFolders = $row->bDir;
				$pchNames  = $row->bFile;
				if($pchNames){
					$del_pc = $_SERVER[DOCUMENT_ROOT].$pcFolders.$pchNames;
					@unlink($del_pc);
				}
			}
		}
	}

	if($_FILES['image2']['name']<>""){
		$strTable = " sc_banner ";
		$strField = " bDir2, bFile2";
		$strWhere = " WHERE idx = ".$getIdx;
		$result = $CallLB->getAtFieldSelect($strField,$strTable,$strWhere);
		if($result){
			$row = $result->fetch_object(); 
			if($_FILES['image2']['name']<>""){
				$pcFolders2 = $row->bDir2;
				$pchNames2  = $row->bFile2;
				if($pchNames2){
					$del_pc2 = $_SERVER[DOCUMENT_ROOT].$pcFolders2.$pchNames2;
					@unlink($del_pc2);
				}
			}
		}
	}

	$strTables = " sc_banner ";
	$strFields = " bArea = '{$getArea}'";
	if($_FILES['image']['name']){
		$strFields.= ",bDir='{$savepath_pc}', bFile='{$pc_name_tmp}'";
	}else{
		$strFields.= "";
	}
	if($_FILES['image2']['name']){
		$strFields.= ",bDir2='{$savepath_pc2}', bFile2='{$pc_name_tmp2}'";
	}else{
		$strFields.= "";
	}
	$strFields.= ",bLink='{$getLink}', bTarget='{$getTarget}'";
	$strWheres = " idx = ".$getIdx;
	$results = $CallLB->getAtUpdateField($strFields,$strTables,$strWheres);
}

if($mode=="Dele"){

	$strTable = " sc_banner";
	$strField = " bDir, bFile, ";
	$strField = " bDir2, bFile2";
	$strWhere = " WHERE idx = ".$getIdx;
	$result = $CallLB->getAtFieldSelect($strField,$strTable,$strWhere);
	if($result){
		$row = $result->fetch_object(); 
		$pcFolders = $row->bDir;
		$pchNames  = $row->bFile;
		if($pchNames){
			$del_pc = $_SERVER[DOCUMENT_ROOT].$pcFolders.$pchNames;
			@unlink($del_pc);
		}
		$pcFolders2 = $row->bDir2;
		$pchNames2  = $row->bFile2;
		if($pchNames2){
			$del_pc2 = $_SERVER[DOCUMENT_ROOT].$pcFolders2.$pchNames2;
			@unlink($del_pc2);
		}
	}

	$results = $CallLB->getAtDeleteField($strTable,"idx=".$getIdx);
	
}

if($results){
	$CallLB->alt_msg6("./");
}


?>