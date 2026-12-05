<?php
/** sc_banner

*/
include ("./lib/class.db.php");
include ("./lib/sc.Class.php");

$CallLB = new LbFront; 


$txt  = "     <style>\n";

	$strTable = " sc_banner ";
	$strField = " *";
	$strWhere = " WHERE bArea = 'A'";
	$strOrder = " ORDER BY idx DESC ";
	$result = $CallLB->getAtFieldSelect($strField,$strTable,$strWhere.$strOrder);
	if($result){
		for($i = 1; $rows = $result->fetch_object(); $i++){

			$pcFolders = $rows->bDir;      
			$pchNames  = $rows->bFile; 
			$pcBanner  = $pcFolders.$pchNames;

$txt .= "		.bxslider #sl_{$i} { background-image:url('{$pcBanner}'); background-repeat:no-repeat; background-position:center top; }\n";

		}
	}
$txt .= "     </style>\n";
				
$txt .= "     <script>\n";
$txt .= "		$(document).ready(function(){\n";
$txt .= "			$('.bxslider').bxSlider({\n";
$txt .= "				mode: 'horizontal',\n";
$txt .= "				auto:true,\n";
$txt .= "				pause:6000,\n";
$txt .= "				pager: true,\n";
$txt .= "				controls : false\n";
$txt .= "			});\n";

$txt .= "			$('.bxslider2').bxSlider({\n";
$txt .= "				mode: 'horizontal',\n";
$txt .= "				auto:true,\n";
$txt .= "				pause:3000,\n";
$txt .= "				pager: true,\n";
$txt .= "				controls : false\n";
$txt .= "			});\n";
$txt .= "		});\n";
$txt .= "     </script>\n";

$txt .= "     <div class=\"mainbox_wrap box\">\n";
$txt .= "		<ul class=\"bxslider\">\n";

	$result = ""; $rows = ""; $i = ""; $pcBanner = ""; $nLinks = "";
	$strTable = " sc_banner ";
	$strField = " *";
	$strWhere = " WHERE bArea = 'A'";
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
$txt .= "			<a href=\"{$nLinks}\" target=\"{$bTarget}\"><li id=\"sl_{$i}\"></li></a>\n";
			}else if($file_extension=='jpg'||$file_extension=='JPG'||$file_extension=='png'||$file_extension=='PNG'||$file_extension=='gif'||$file_extension=='GIF'){
$txt .= "			<a href=# onclick=\"window.open('{$pcBanner2}','pop_{$i}','scrollbars=no,resizable=no,menubar=no,toolbar=no,location=no,width=798,height=1120');return false\"><li id=\"sl_{$i}\"></li></a>\n";
			}else{

$txt .= "			<a href=\"{$nLinks}\" target=\"{$bTarget}\"><li id=\"sl_{$i}\"></li></a>\n";
			}
		}
	}

$txt .= "		</ul>\n";
$txt .= "     </div>\n";

echo $txt;
?>

