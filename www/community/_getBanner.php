<?php
/** sc_banner

*/
include ("../lib/class.db.php");
include ("../lib/sc.Class.php");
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

	echo "<br>pc hname : ".$pc_name_tmp;  // 변형된 네임
	echo "<br>pc name : ".$pc_name;                // 원본 네임
}else{
	if($mode == 'Regi'){
		$CallLB->alt_msg2('PC 이미지를 선택해 주세요!');
	}
}

if($mode=="Regi"){
	$regdate  = date('Y-m-d H:i:s');
	$strTable = " sc_banner";
	$strField = " bArea, bDir, bFile, bLink, bTarget, redate";
	$strValue = "'{$getArea}', '{$savepath_pc}', '{$pc_name_tmp}', '{$getLink}', '{$getTarget}', '{$regdate}'";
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

	$strTables = " sc_banner ";
	$strFields = " bArea = '{$getArea}'";
	if($_FILES['image']['name']){
		$strFields.= ",bDir='{$savepath_pc}', bFile='{$pc_name_tmp}'";
	}else{
		$strFields.= "";
	}
	$strFields.= ",bLink='{$getLink}', bTarget='{$getTarget}'";
	$strWheres = " idx = ".$getIdx;
	$results = $CallLB->getAtUpdateField($strFields,$strTables,$strWheres);
}

if($mode=="Dele"){

	$strTable = " sc_banner";
	$strField = " bDir, bFile";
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
	}

	$results = $CallLB->getAtDeleteField($strTable,"idx=".$getIdx);
	
}

if($results){
	$CallLB->alt_msg6("./banner.php");
}


?>