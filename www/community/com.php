<?php

$getCookieAdId = $_COOKIE['COOKIE_ADID'] ;        // 관리자 아이디, 담당자 아이디
$getCookieAdLevel = $_COOKIE['COOKIE_ADLEVEL'] ;  // 레벨
$getCookieAdNic = $_COOKIE['COOKIE_ADNIC'] ;      // 이름

if(strpos($_SERVER["HTTP_USER_AGENT"],'MSIE') !== FALSE || strpos($_SERVER["HTTP_USER_AGENT"],'Trident') !== FALSE) {
	$browser = "Exp"; 
}
?>