<?php
/** sc_banner

*/
include ("./lib/class.db.php");
include ("./lib/sc.Class.php");

$CallLB = new LbFront; 


$txtM  = "     <style>\n";

	$result = ""; $rows = ""; $i = ""; $pcBanner = ""; $nLinks = "";
	$strTable = " sc_banner ";
	$strField = " *";
	$strWhere = " WHERE bArea = 'B'";
	$strOrder = " ORDER BY idx DESC ";
	$result = $CallLB->getAtFieldSelect($strField,$strTable,$strWhere.$strOrder);
	if($result){
		for($i = 1; $rows = $result->fetch_object(); $i++){

			$pcFolders = $rows->bDir;      
			$pchNames  = $rows->bFile; 
			$pcBanner  = $pcFolders.$pchNames;

$txtM .= "     .bxslider2 #sl_{$i} { background-image:url('{$pcBanner}'); background-repeat:no-repeat; background-position:center top; }\n";

		}
	}

$txtM .= "     </style>\n";
				

$txtM .= "     <div class=\"mainbox_wrap box\">\n";
$txtM .= "		<div class=\"bx_bg2\">\n";
$txtM .= "			<ul class=\"bxslider2\">\n";

	$result = ""; $rows = ""; $i = ""; $pcBanner = ""; $nLinks = "";
	$strTable = " sc_banner ";
	$strField = " *";
	$strWhere = " WHERE bArea = 'B'";
	$strOrder = " ORDER BY idx DESC ";
	$result = $CallLB->getAtFieldSelect($strField,$strTable,$strWhere.$strOrder);
	if($result){
		for($i = 1; $rows = $result->fetch_object(); $i++){

			$pcFolders   = $rows->bDir;      
			$pchNames    = $rows->bFile; 
			$pcFolders2  = $rows->bDir2;      
			$pchNames2   = $rows->bFile2; 
			$pcBanner    = $pcFolders.$pchNames;
			$pcBanner2   = $pcFolders2.$pchNames2;
			if($rows->bLink){
				$nLinks = $rows->bLink;
			}else{
				$nLinks = "#";
			}
			$bTarget   = $rows->bTarget; 

			$exploded_file  = explode(".", $pcBanner2);
			$file_extension = array_pop($exploded_file);
			if($file_extension=='pdf'||$file_extension=='PDF'){
				$bTarget = "_blank";
				$nLinks  = $pcBanner2;

$txtM .= "				<a href=\"{$nLinks}\" target=\"{$bTarget}\"><li id=\"sl_{$i}\"></li></a>\n";

			}else if($file_extension=='jpg'||$file_extension=='JPG'||$file_extension=='png'||$file_extension=='PNG'||$file_extension=='gif'||$file_extension=='GIF'){
$txtM .= "			<a href=# onclick=\"window.open('{$pcBanner2}','pop__{$i}','scrollbars=no,resizable=no,menubar=no,toolbar=no,location=no,width=798,height=1120');return false\"><li id=\"sl_{$i}\"></li></a>\n";

			}else{
$txtM .= "				<a href=\"{$nLinks}\" target=\"{$bTarget}\"><li id=\"sl_{$i}\"></li></a>\n";
			}
		}
	}

$txtM .= "			</ul>\n";
$txtM .= "		</div>\n";
$txtM .= "     </div>\n";

echo $txtM;
?>