<?php
ob_start(); 
session_start();

include('../../../_commonA.php');
include('../../../lib/sc.Class.php');

$CallLB = new LbFront; 
//$CallLB->getCookieCheck($getCookieAdUid,3,$returnUrl,1);
$mode = $_POST[mode];
$getIdx = $_POST[getIdx];
$page = $_POST[page];

$a_op1 = $_POST[a_op1];
$a_op2 = $_POST[a_op2];
$a_op1 = str_replace("'", "&rsquo;",$a_op1); 
$a_op2 = str_replace("'", "&rsquo;",$a_op2); 

$a_delNo = $_POST[a_delNo];
//$regdate = date('Y-m-d H:i:s');

$S_KINDS = $_POST[S_KINDS];
$S_STR = $_POST[S_STR];
$S_REGDATE = $_POST[S_REGDATE];

echo "mode : ".$mode;
echo "getIdx : ".$getIdx;
echo "a_op2 : ".$a_op2;
echo "a_delNo : ".$a_delNo;
//exit;
if($mode == "Edit"){

	$regdate = date('Y-m-d H:i:s');
	$result = $CallLB->getAtUpdateField("a_op1='{$a_op1}',a_op2='{$a_op2}'","sc_counsel","cidx=".$getIdx); 
	//if($result){

		$folder = date('Ym');
		$path = $_SERVER[DOCUMENT_ROOT]."/nData/".$folder."/";
		$pathdb = "/nData/".$folder."/";
		if(!is_dir($path)){
			mkdir($path, 0777);
		} // end if

		$img_file_name = $_FILES['input_file1']['name'];
		$img_file = $_FILES['input_file1']['tmp_name']; 
		$img_size = $_FILES['input_file1']['size'];
		if ($img_file){
			$file_type = explode(".", $img_file_name);
			if($file_type=='exe'){exit;}
			$req_date = date("YmdHis");
			$picture_file_name_tmp = "1_".$req_date.".".$file_type[count($file_type)-1];
			$uprs = @copy($img_file,$path.$picture_file_name_tmp);
			if(!$uprs) { 
				echo "0"; 
			}else{  // insert 
				$path_tmp = $pathdb.$picture_file_name_tmp;
				$CallLB->getAtUpdateField("a_file1='{$path_tmp}'","sc_counsel","cidx=".$getIdx);
			}
		}

		$img_file_name2 = $_FILES['input_file2']['name'];
		$img_file2 = $_FILES['input_file2']['tmp_name']; 
		$img_size2 = $_FILES['input_file2']['size']; 
		if ($img_file2){
			$file_type2 = explode(".", $img_file_name2);
			if($file_type2=='exe'){exit;}
			$req_date = date("YmdHis");
			$picture_file_name_tmp2 = "2_".$req_date.".".$file_type2[count($file_type2)-1];
			$uprs2 = @copy($img_file2,$path.$picture_file_name_tmp2);
			if(!$uprs2) { 
				echo "0"; 
			}else{  // insert 
				$path_tmp2 = $pathdb.$picture_file_name_tmp2;
				$CallLB->getAtUpdateField("a_file2='{$path_tmp2}'","sc_counsel","cidx=".$getIdx);
			}
		}

		$CallLB->alt_msg4("정보가 업데이트되었습니다.","./?S_KINDS=".$S_KINDS."&S_STR=".$S_STR."&S_REGDATE=".$S_REGDATE);
	//}
}
if($mode == "Dele"){
	if($a_delNo==1){
		$CallFILENAME = $CallLB->getAtField("a_file1","sc_counsel","WHERE cidx = ".$getIdx);
		if($CallFILENAME){	
			$filename = $_SERVER[DOCUMENT_ROOT].$CallFILENAME;
			@unlink($filename);
		}
		$strFields = "a_file1=''";
	}else{
		$CallFILENAME = $CallLB->getAtField("a_file2","sc_counsel","WHERE cidx = ".$getIdx);
		if($CallFILENAME){	
			$filename = $_SERVER[DOCUMENT_ROOT].$CallFILENAME;
			@unlink($filename);
		}
		$strFields = "a_file2=''";
	}
	$strTable = "sc_counsel";
	$strWhere = "cidx = ".$getIdx;
	$result = $CallLB->getAtUpdateField($strFields,$strTable,$strWhere);
	if($result){
		$CallLB->alt_msg4("첨부파일이 삭제되었습니다.","./?getIdx=".$getIdx."&page=".$page."&S_KINDS=".$S_KINDS."&S_STR=".$S_STR."&S_REGDATE=".$S_REGDATE);
	}
}
?>

