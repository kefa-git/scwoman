<? include $_SERVER["DOCUMENT_ROOT"]."/community/com.php"; ?>
<?php
$returnUrl = $_REQUEST['returnUrl'];
$mode = $_REQUEST['mode'];
if($mode=='out'){
	SETCOOKIE ("COOKIE_ADID","",0,"/");
	SETCOOKIE ("COOKIE_ADLEVEL","",0,"/");	 
	SETCOOKIE ("COOKIE_ADNIC","",0,"/");   
	SETCOOKIE ("COOKIE_IDX","",0,"/");   
	echo "<script>location.href='/';</script>";
	exit;
}

?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta charset="UTF-8">
<title>관리자</title>
<link href="ad_global.css" rel="stylesheet" type="text/css" />
<script type="text/javascript" src="jquery-3.2.1.js"></script>
<script src="http://code.jquery.com/jquery-latest.js"></script>
<script>
function partner_login(url){

	var f = document.login_form ;
	if(!f.id.value){
		alert("아이디를 입력하세요") ;
		f.id.value = "" ;
		f.id.focus() ;
		return ;
	}
	else if(!f.pass.value)
	{
		alert("비밀번호를 입력하세요") ;
		f.pass.value = "" ;
		f.pass.focus() ;
		return ;
	}
	f.target = "save_if";
	f.action = url+".php";
	f.submit() ;
}
</script>
<!-- 익스6 png 핵 - (div 내에서 배경png 적용시에 사용, 태그내에 a 링크 사용가능) -->
<!--[if IE 6]>
<script type="text/javascript" src="../js/DD_belatedPNG.js"></script>
<script type="text/javascript">
 DD_belatedPNG.fix('img, #lnb');
</script>
<![endif]-->
</head>
<body>
<div id="login">
	<div class="container">
		<form method="post" name="login_form">
        <input type='hidden' name='mode' value='login'>
        <input type='hidden' name='returnUrl' value='<?php echo $returnUrl?>'>
		<h1><img src="/guide/admin/assets/img/login_logo2.png" alt="" /></h1>
		<div class="contents">
			<h2>관리자<span>Administrator</span></h2>
			<ul>
				<li>
					<input class="input" title="" name="id" type="text" placeholder="아이디">
				</li>
				<li>
					<input class="input" title="" name="pass" type="password" placeholder="비밀번호" onkeydown="if(event.keyCode==13){partner_login('get.Login');}">
				</li>
			</ul>
			<p class="btn_login"><a href="javascript:partner_login('get.Login');">Login</a></p>
		</div>	
		</form>
		<div class="clr"></div>	
		<div class="partner">
			<A HREF="javascript:history.back();" style="color:#FFFFFF;">[돌아가기]</A>
		</div>
	</div>	
</div>
</body>
</html>
<div style="display:none">  
	<iframe id="save_if" name="save_if" style="width:1000;height:300" marginwidth=0 marginheight=0 scrolling='auto' frameborder="1"></iframe>
</div> 
