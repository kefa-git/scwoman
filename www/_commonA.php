<?php

include "lib/class.db.php";

#************************************************************************#
# COOKIE 
#************************************************************************#
$getCookieUid     = $_COOKIE[COOKIE_UID] ;        // 회원번호
$getCookieId      = $_COOKIE[COOKIE_ID] ;         // 이메일아이디
$getCookieUserNm  = $_COOKIE[COOKIE_USERNAME] ;   // 회원이름
$getCookieLevel   = $_COOKIE[COOKIE_LEVEL] ;      // 회원레벨 DH.MEMBER.M_KIND : 법인,업자,개인
$getCookieMentor  = $_COOKIE[COOKIE_MENTOR] ; 
#************************************************************************#
$getCookieAdId    = $_COOKIE['COOKIE_ADID'] ;     // 관리자 아이디
$getCookieAdNic   = $_COOKIE['COOKIE_ADNIC'] ;    // 이름
$getCookieAdLevel = $_COOKIE['COOKIE_ADLEVEL'] ;  // 관리레벨
#************************************************************************#
$getCookieIdx = $_COOKIE['COOKIE_IDX'] ; 
#************************************************************************#
$getAdDirMenu     = "/guide/admin/";
$getAdLoginPageUrl= "/community/com_login.php";
?>

