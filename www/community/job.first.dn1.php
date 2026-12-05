<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<?php


$strDir = "/nData/121212121.docx";
//$strDir = $_REQUEST['strDir'];

$fileNm = "이력서_".date('Ymd').date('His');
//$strDir = "/nData/202011/1_20201130125825.jpg";
header("Content-type: application/octetstream"); 
header("Content-disposition: attachment; filename=\"$fileNm\""); 
header('Content-Transfer-Encoding: binary'); 
header('Expires: 0'); 
header('Cache-Control: must-revalidate, post-check=0, pre-check=0'); 
header("Content-Length: " . filesize($strDir)); 
header('Last-Modified: ' . gmdate('D, d M Y H:i:s') . ' GMT'); 
ob_clean(); 
readfile("$strDir"); 
exit; 

?>
