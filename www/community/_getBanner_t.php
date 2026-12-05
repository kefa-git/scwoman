<?php
/** sc_banner

*/
include ("../lib/class.db.php");
include ("../lib/sc.Class.php");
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
$txt .= "				pause:4000,\n";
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

			$pcFolders = $rows->bDir;      
			$pchNames  = $rows->bFile; 
			$pcBanner  = $pcFolders.$pchNames;
			if($rows->bLink){
				$nLinks = $rows->bLink;
			}else{
				$nLinks = "#";
			}
			$bTarget   = $rows->bTarget; 

$txt .= "			<a href=\"{$nLinks}\" target=\"{$bTarget}\"><li id=\"sl_{$i}\"></li></a>\n";

		}
	}

$txt .= "		</ul>\n";
$txt .= "     </div>\n";



echo $txt;

$myfile = fopen($_SERVER['DOCUMENT_ROOT']."/nData/banner/indexA.html", "w") or die("Unable to open file!");
fwrite($myfile, $txt);
fclose($myfile);

?>




