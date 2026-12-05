<?php
ob_start(); 
session_start();
?>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<?php

include ("../lib/class.db.php");
include ("../lib/sc.Class.php");
include $_SERVER["DOCUMENT_ROOT"]."/community/com.php"; 

$jdx = $_POST["jdx"]; 
$CallLB = new LbFront; 
$total_count = $CallLB->getAtField("count(*)","sc_support as a","where fk_jdx = ".$jdx);

?>

<총 지원자 : <?=$total_count?>명>
<table style="width:100%;">
<?php

		$sql = " select a.* ";
		$sql.= " from sc_support as a ";
		$sql.= " where a.fk_jdx = ".$jdx;
		$sql.= " order by a.sidx desc ";
		//echo $sql;

		$result = $conn->query($sql);
		if($result){
			for($i = 0; $row = $result->fetch_object(); $i++){ 
				$j = $i+1;
				$sidx = $row->sidx;
				$userNm = $row->userNm; // 사업장명
				$userHp = $row->userHp; // 모집직종
				$file1 = $row->file1;
				$file2 = $row->file2;
				$regdate = substr($row->regdate,0, 10);
				if($file1){
					$btn_file1 = "<a href=\"{$file1}\" style='color:blue;border-bottom: 1px solid; padding-bottom: 2px; text-decoration:none;'>[이력서]</a>";
				}else{
					$btn_file1 = "<span>NULL</span>";
				}
				if($file2){
					$btn_file2 = "<a href=\"{$file2}\" style='color:blue;border-bottom: 1px solid; padding-bottom: 2px; text-decoration:none;'>[자기소개서]</a>";
					//$btn_file2 = "<a href=\"job.first.dn2.php?strDir={$file2}\">[자기소개서]</a>";
				}else{
					$btn_file2 = "<span>NULL</span>";
				}

				if($getCookieAdId){
?>
	<tr>
		<td><?=$j?></td>
		<td><?=$userNm?></td>
		<td><?=$userHp?></td>

		<td><?=$btn_file1?></td>
		<td><?=$btn_file2?></td>

		<td><?=$regdate?></td>
	</tr>
<?php
				}else{
					$userNm = substr($userNm,0, 3);
					$userHp = substr($userHp,0, 3);
?>
	<tr>
		<td><?=$j?></td>
		<td><?=$userNm?>**</td>
		<td><?=$userHp?>-****-****</td>

		<td><?=$regdate?></td>
	</tr>
<?php
				}

			}
		}
?>
</table>
<br><br><br><br>