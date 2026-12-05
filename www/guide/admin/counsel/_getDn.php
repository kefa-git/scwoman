<?php
ob_start(); 
session_start();

include('../../../_commonA.php');
include('../../../lib/sc.Class.php');

$CallLB = new LbFront; 
//$CallLB->getCookieCheck($getCookieAdUid,3,$returnUrl,2);

$SEQ = $_REQUEST["SEQ"];

$target_Dir = $_SERVER['DOCUMENT_ROOT'];

$file = $CallLB->getAtField("a_file1","sc_counsel","where cidx = ".$SEQ);
//$target_Dir = "다운받을 파일이 있는 폴더명";
//$file = "다운받을 파일이름";
//$filesize = filesize($down);
  
$down = $target_Dir.$file;

//echo  $down;

function mb_basename($path) { return end(explode('/',$path)); } 
function utf2euc($str) { return iconv("UTF-8","cp949//IGNORE", $str); }
function is_ie() {
	if(!isset($_SERVER['HTTP_USER_AGENT']))return false;
	if(strpos($_SERVER['HTTP_USER_AGENT'], 'MSIE') !== false) return true; // IE8
	if(strpos($_SERVER['HTTP_USER_AGENT'], 'Windows NT 6.1') !== false) return true; // IE11
	return false;
}

$filepath = $down;
$filesize = filesize($filepath);
$filename = mb_basename($filepath);
if( is_ie() ) $filename = utf2euc($filename);

header("Pragma: public");
header("Expires: 0");
header("Content-Type: application/octet-stream");
header("Content-Disposition: attachment; filename=\"$filename\"");
header("Content-Transfer-Encoding: binary");
header("Content-Length: $filesize");

readfile($filepath);



/*
  if(file_exists($down)){
    header("Content-Type:application/octet-stream");
    header("Content-Disposition:attachment;filename=$file");
    header("Content-Transfer-Encoding:binary");
    header("Content-Length:".filesize($down));
    header("Cache-Control:cache,must-revalidate");
    header("Pragma:no-cache");
    header("Expires:0");
    if(is_file($down)){
        $fp = fopen($down,"rb");
        while(!feof($fp)){
          $buf = fread($fp,8096);
          $read = strlen($buf);
          print($buf);
          flush();
        }
        fclose($fp);
    }
  } else{

  }

*/
?>