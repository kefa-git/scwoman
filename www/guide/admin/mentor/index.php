<?php
include('../../../_commonA.php');
include('../../../lib/sc.Class.php');

$CallLB = new LbFront; 
//echo $getCookieCorpUid;
//$CallLB->getCookieCheck($getCookieAdUid,1,$returnUrl,2);

$strPageNo = 1;

$getIdx = $_REQUEST[getIdx];

if($getIdx){

	$sql = " select a.* ";
	$sql.= " from sc_mentor as a ";
	$sql.= " where a.midx = {$getIdx}" ;
	//echo $sql; 
	$result = $conn->query($sql);
	// 레코드 출력
	$row = $result->fetch_object();
	$m_code = $row->m_code;
	$m_name = $row->m_name;
	$m_profile = $row->m_profile;
	$m_id = $row->m_id;
	$m_pass = $row->m_pass;
	
	$strSubTitle = "정보 수정";
	$mode = "Edit";
}else{
	$strSubTitle = "정보 등록";
	$mode = "Regi";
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
					<h2><?php echo $strSubTitle?></h2>
					<p class="location">Home >  <strong>맨토링관리</strong></p>							
				</div>
				<div class="contents">
				

					<h3 class="h3S1">맨토링관리<span class="stxt">(<strong class="star">*</strong>) 는 필수입력 사항입니다.</span></h3> 
					<form name="fm_reg" id="fm_reg" method="post" style="margin:0">
					<input type="hidden" name="mode">
					<input type="hidden" name="getIdx" value="<?php echo $getIdx?>">
					<div class="tableStyle2">
						<table>
							<colgroup>
								<col width="15%">
								<col />
							</colgroup>
							<tbody>	

							<INPUT TYPE="hidden" NAME="dbclick">
								<tr>
									<th><strong class="star">*</strong>서비스분야</th>
									<td>
										<SELECT NAME="getCode">
											<OPTION VALUE="1" <?if($m_code==1||!$m_code){echo "SELECTED";}?>>보건의료 서비스
											<OPTION VALUE="2" <?if($m_code==2){echo "SELECTED";}?>>사무회계 서비스
											<OPTION VALUE="3" <?if($m_code==3){echo "SELECTED";}?>>사회복지 서비스
											<OPTION VALUE="4" <?if($m_code==4){echo "SELECTED";}?>>기타서비스(교육/생산)
											<OPTION VALUE="5" <?if($m_code==5){echo "SELECTED";}?>>홍보마케팅 서비스
											<OPTION VALUE="6" <?if($m_code==6){echo "SELECTED";}?>>창업분야
										</SELECT>
									</td>
								</tr>
								<tr>
									<th><strong class="star">*</strong>이름</th>
									<td>
										<input class="dInput" title="" name="getName" id="getName" type="text" placeholder="멘토이름" style="width:100%;max-width:250px;font-weight:bold;font-size:14px;" value="<?php echo $m_name?>">
										<span id="true_getName_chk_div_error" class="comp_msg"></span>
									</td>
								</tr>	
								<tr>
									<th><strong class="star">*</strong>프로필</th>
									<td>
										<textarea class="dInput" name="getProfile" id="getProfile" style="width:100%;max-width:250px;height:180px;font-weight:bold;font-size:14px;" placeholder="멘토프로필"><?php echo $m_profile?></textarea>
										<span id="true_getProfile_chk_div_error" class="comp_msg"></span>
									</td>
								</tr>	
								<tr>
									<th><strong class="star">*</strong>고유코드</th>
									<td>
										<input class="dInput" title="" name="getPass" id="getPass" type="text" placeholder="답변용 비번" style="width:100%;max-width:250px;font-weight:bold;font-size:14px;" value="<?php echo $m_pass?>">
										<span id="true_getPass_chk_div_error" class="comp_msg"></span>
									</td>
								</tr>	



								
								<!-- <?php
								if($getIdx){
								?>
								<tr>
									<th><strong class="star">*</strong>아이디</th>
									<td>
										<span id="true_getMentoId_chk_div_error" class="comp_msg"><?php echo $m_id?></span>
									</td>
								</tr>	
								<tr>
									<th><strong class="star">*</strong>비밀번호</th>
									<td>
										<input class="dInput" title="" name="getPass" id="getPass" type="password" placeholder="숫자 또는 영문 4자 ~ 8자 이내" style="width:100%;max-width:250px;font-weight:bold;font-size:14px;">
										<span id="true_getPass_chk_div_error" class="comp_msg"> * 비밀번호 변경시 입력</span>
									</td>
								</tr>	
								<?php
								}else{
								?>
								<tr>
									<th><strong class="star">*</strong>아이디</th>
									<td>
										<input class="dInput" title="" name="getMentoId" id="getMentoId" type="text" placeholder="멘토아이디" style="width:100%;max-width:250px;font-weight:bold;font-size:14px;" value="<?php echo $m_name?>">
										<span id="true_getMentoId_chk_div_error" class="comp_msg"></span>
									</td>
								</tr>	

								<tr>
									<th><strong class="star">*</strong>비밀번호</th>
									<td>
										<input class="dInput" title="" name="getPass" id="getPass" type="password" placeholder="숫자 또는 영문 4자 ~ 8자 이내" style="width:100%;max-width:250px;font-weight:bold;font-size:14px;" value="<?php echo $m_name?>">
										<span id="true_getName_chk_div_error" class="comp_msg"></span>
									</td>
								</tr>	
								<?php
								}
								?> -->
							</tbody>							
						</table>
					</div>
					<div class="btnCenter">
					<?php
					if($getIdx){
					?>
						<input type="button" value="목록으로" class="btnS1_4"  onclick="javascript:location.href='./';"> 
					<?php
					}	
					?>
						<input type="button" id="SetBT" value="<?php echo $strSubTitle?>" class="btnS1_1" style="width:100px;" onclick="javascript:_getRegist('<?=$mode?>','_getMentor');">
					</div>
					</form>



					<br><br>
					<div class="tableStyle1">									
						<table>
							<colgroup>
								<col width="200">
								<col width="200">
								<col width="100">
								<col width="*">
								<col width="100">
								<col width="100">
							</colgroup>
							<thead>
								<tr>
									<td scope="col">분류</td>
									<td scope="col">멘토이름</td>
									<td scope="col">고유코드</td>
									<td scope="col">멘토프로필</td>
									<td scope="col">수정</td>
									<td scope="col">삭제</td>
								</tr>
							</thead>
							<tbody>	
<?php
		$strFields  = " a.* ";
		$strOrders = " ORDER BY a.midx DESC ";
		$results = $CallLB->getAtFieldSelect($strFields,"sc_mentor as a",$strOrders);
		if($results){
			for($i = 0; $rows = $results->fetch_object(); $i++){ 
				switch ($rows->m_code) {
				case 1: $mCode = "보건의료 서비스"; break;
				case 2: $mCode = "사무회계 서비스"; break;
				case 3: $mCode = "사회복지 서비스"; break;
				case 4: $mCode = "기타서비스(교육/생산)"; break;
				case 5: $mCode = "홍보마케팅 서비스"; break;
				case 6: $mCode = "창업분야"; break;
				}
?>
								<tr>
									<th><?=$mCode?></th>
									<td><?=$rows->m_name?></td>
									<td><?=$rows->m_pass?></td>
									<td style="text-align: left;padding-left: 5px;"><?=$rows->m_profile?></td>
									<td><input name="" type="button" value="수정" class="btnS1_1" onclick="location.href='./?getIdx=<?=$rows->midx?>';"></td>
									<td><input name="" type="button" value="삭제" class="btnS1_5" onclick="_getDelete(<?=$rows->midx?>, '<?=$rows->m_name?>','_getMentor');"></td>
								</tr>
<?php
			}
		}
?>
							</tbody>							
						</table>
					</div>	




				</div>
			</div>
		</div>
		<!-- //본문영역 -->
	</div>	
	<div class="copy">Copyright ⓒ scwoman All Rights Reserved.</div>		
</div>
</body>
</html>
<form id="myform" name="myform" style="margin:0" method="post"><!--  accept-charset="utf-8" -->
<input type="hidden" name="mode">
<input type="hidden" name="getIdx">
</form>

<div style="display:block">  
	<iframe id="save_if" name="save_if" style="width:1000;height:300" marginwidth=0 marginheight=0 scrolling='auto' frameborder="1"></iframe>
</div> 
<script src="../assets/js/jquery-1.4.2.min.js"></script>
<script>

function get_id(t){	return document.getElementById(t); }

function _getRegist(mode,url){

    var fm_reg = document.fm_reg;

	if(!fm_reg.getName.value)
	{
		get_id("true_getName_chk_div_error").innerHTML = "<span class='comp_msg_red'> * 멘토이름을 입력해 주세요</span>" ;
		return ;
	}else{
		get_id("true_getName_chk_div_error").innerHTML = "" ;
	}
	if(!fm_reg.getProfile.value)
	{
		get_id("true_getProfile_chk_div_error").innerHTML = "<span class='comp_msg_red'> * 멘토프로필을 입력해 주세요</span>" ;
		return ;
	}else{
		get_id("true_getProfile_chk_div_error").innerHTML = "" ;
	}

	if(!fm_reg.getPass.value)
	{
		get_id("true_getPass_chk_div_error").innerHTML = "<span class='comp_msg_red'> * 고유코드를 입력해 주세요</span>" ;
		return ;
	}else{
		get_id("true_getPass_chk_div_error").innerHTML = "" ;
	}
	fm_reg.mode.value = mode;
	fm_reg.method = "POST";
	fm_reg.target = "save_if";
	fm_reg.action = url+".php";
	fm_reg.submit();

}

function _getDelete(idx,name,url){

    var myform = document.myform;
	var greeting = confirm('등록된 멘토를 삭제합니다!');
	if(greeting){
		myform.getIdx.value = idx;
		myform.mode.value = 'Dele';
		myform.method = "POST";
		myform.target = "save_if";
		myform.action = url+".php";
		myform.submit();
	}

}

</script>
