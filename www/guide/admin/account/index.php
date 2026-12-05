<?php
include('../../../_commonA.php');
include('../../../lib/sc.Class.php');

$CallLB = new LbFront; 
//echo $getCookieCorpUid;
//$CallLB->getCookieCheck($getCookieAdUid,1,$returnUrl,2);

$strPageNo = 3;

$getPw   = $_POST[getPw];
$getRePw = $_POST[getRePw];

if($getCookieAdLevel=='A'&&$getPw&&$getRePw){
	$getPw = MD5($getPw);
	$getRePw = MD5($getRePw);
	$resultPw = $CallLB->getAtField("ad_pw","sc_admin","where uidx = 1");
	//echo "<br>getPw : ".$getPw;
	//echo "<br>resultPw : ".$resultPw;
	if($resultPw==$getPw){
		$result = $CallLB->getAtUpdateField("ad_pw='{$getRePw}'","sc_admin","uidx=1");
		if($result){  
			$CallLB->alt_msg7($getAdLoginPageUrl."?returnUrl=/guide/admin/account&mode='out'");
		}
	}else{
		//$CallLB->alt_msg3("1111비밀번호가 일치하지 않습니다!","./");
	}
}

if($getCookieAdLevel=='B'&&$getPw&&$getRePw){
	$getPw = MD5($getPw);
	$getRePw = MD5($getRePw);
	$resultPw = $CallLB->getAtField("ad_pw","sc_admin","where uidx = 2");
	//echo "<br>getPw : ".$getPw;
	//echo "<br>resultPw : ".$resultPw;
	if($resultPw==$getPw){
		$result = $CallLB->getAtUpdateField("ad_pw='{$getRePw}'","sc_admin","uidx=2");
		if($result){  
			$CallLB->alt_msg7($getAdLoginPageUrl."?returnUrl=/guide/admin/account&mode='out'");
		}
	}else{
		//$CallLB->alt_msg3("1111비밀번호가 일치하지 않습니다!","./");
	}
}

?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta charset="UTF-8">
<title><?=$getAdTitle?></title>
<link href="../assets/css/ad_global.css" rel="stylesheet" type="text/css" />
<script src="../assets/js/common.js" type="text/javascript"></script>
<script src="http://code.jquery.com/jquery-latest.js"></script>

<!-- 익스6 png 핵 - (div 내에서 배경png 적용시에 사용, 태그내에 a 링크 사용가능) -->
<!--[if IE 6]>
<script type="text/javascript" src="../../js/DD_belatedPNG.js"></script>
<script type="text/javascript">
 DD_belatedPNG.fix('img, #lnb');
</script>
<![endif]-->

</head>
<body>
<div id="wrap">
	<!-- 상단영역 -->
	<?INCLUDE("$_SERVER[DOCUMENT_ROOT]/guide/admin/layout_top.php");?>
	<!-- // 상단영역 -->
	
	<!-- 메뉴 -->
	<div id="topline"></div>
	<!-- //메뉴 -->
	
	<div id="sub_body">
		<!-- 왼쪽메뉴 -->
		<?INCLUDE("$_SERVER[DOCUMENT_ROOT]/guide/admin/layout_left.php");?>
		<!-- //왼쪽메뉴 -->
		
		<!-- 본문영역 -->
		<div id="article">
			<div class="container">
				<div class="stitle">
					<h2>관리자계정</h2>
					<p class="location">Home >  <strong>관리자계정</strong></p>							
				</div>
				<div class="contents">
				

					<h3 class="h3S1">관리자계정<span class="stxt">(<strong class="star">*</strong>) 는 필수입력 사항입니다.</span></h3> 
					<div class="tableStyle2">
						<table>
							<colgroup>
								<col width="15%">
								<col />
							</colgroup>
							<tbody>	
							<form name="fm_reg" id="fm_reg" method="post" style="margin:0">
							<INPUT TYPE="hidden" NAME="dbclick">
								<tr>
									<th><strong class="star">*</strong>기존 비밀번호</th>
									<td>
										<input class="dInput" title="" name="getPw" type="password" placeholder="기존 비밀번호" onFocus="this.value='';">
										<span id="true_getPw_chk_div_error" class="comp_msg">* 기존 비밀번호를 입력해 주세요</span>
									</td>
								</tr>	
								<tr>
									<th><strong class="star">*</strong>변경할 비밀번호</th>
									<td>
										<input class="dInput" title="" name="getRePw" type="password" placeholder="변경할 비밀번호" onFocus="this.value='';">
										<span id="true_getRePw_chk_div_error" class="comp_msg">* 변경할 비밀번호를 입력해 주세요</span>
									</td>
								</tr>						
							</tbody>							
						</table>
					</div>
					<div class="btnCenter"><input type="button" id="SetBT" value="변경" class="btnS1_1" style="width:100px;" onclick="javascript:form_check();"></div>
					</form>

				</div>
			</div>
		</div>
		<!-- //본문영역 -->
	</div>	
	<div class="copy">Copyright ⓒ scwoman All Rights Reserved.</div>		
</div>
</body>
</html>
<div style="display:none">  
	<iframe id="save_if" name="save_if" style="width:1000;height:300" marginwidth=0 marginheight=0 scrolling='auto' frameborder="1"></iframe>
</div> 
<script src="../assets/js/jquery-1.4.2.min.js"></script>
<script>

function get_id(t){	return document.getElementById(t); }

function form_check(){

    var fm_reg = document.fm_reg;

	if(!fm_reg.getPw.value)
	{
		get_id("true_getPw_chk_div_error").innerHTML = "<span class='comp_msg_red'> * 기존 비밀번호를 입력해 주세요</span>" ;
		return ;
	}else{
		get_id("true_getPw_chk_div_error").innerHTML = " * 기존 비밀번호를 입력해 주세요" ;
	}
	if(!fm_reg.getRePw.value)
	{
		get_id("true_getRePw_chk_div_error").innerHTML = "<span class='comp_msg_red'> * 변경할 비밀번호를 입력해 주세요</span>" ;
		return ;
	}else{
		get_id("true_getRePw_chk_div_error").innerHTML = " * 변경할 비밀번호를 입력해 주세요" ;
	}
	fm_reg.method = "POST";
	fm_reg.action = "./";
	fm_reg.submit();

}

</script>
