<?php
include('../../../_commonA.php');
include('../../../lib/sc.Class.php');

$CallLB = new LbFront; 
//echo $getCookieCorpUid;
//$CallLB->getCookieCheck($getCookieAdUid,1,$returnUrl,2);

$strPageNo = 2;

$S_KINDS = $_REQUEST["S_KINDS"];
$S_STR = $_REQUEST["S_STR"];
$S_REGDATE = $_REQUEST["S_REGDATE"];
####페이징
$list_per_page = 20;
$page_scale = 10;

if($_REQUEST[page] && $_REQUEST[page] > 0){
	// 현재 페이지 값이 존재하고 0 보다 크면 그대로 사용
	$page = $_REQUEST[page];
}else{
	// 그 외의 경우는 현재 페이지를 1로 설정
	$page = 1;
}

$getIdx = $_REQUEST[getIdx];

if($getIdx){

	$sql = " select a.* ";
	$sql.= " from sc_counsel as a ";
	$sql.= " where a.cidx = {$getIdx}" ;
	//echo $sql; 
	$result = $conn->query($sql);
	// 레코드 출력
	$row = $result->fetch_object();
	$m_code = $row->m_code;
	$m_answer = $row->m_answer;
	$m_title = $row->m_title;
	$m_name = $row->m_name;
	$m_email = $row->m_email;
	$m_hp = $row->m_hp;
	$SearchY = $row->m_y;
	$SearchM = $row->m_m;
	$SearchD = $row->m_d;
	$m_content = $row->m_content;
	$regdate = $row->regdate;
	$state = $row->state;
	$ip = $row->ip;
	$fk_midx = $row->fk_midx;
	$a_op1 = $row->a_op1;
	$a_op2 = $row->a_op2;
	$a_file1 = $row->a_file1;
	$a_file2 = $row->a_file2;
	
	$strSubTitle = "정보 수정";
	$mode = "Edit";
}
/*
서비스분야 
상담분야
제목
작성자
비밀번호
이메일
휴대폰
내용
등록일
상태 
ip

sc_counsel
cidx
m_code
m_answer //대면, 줌상담, 온라인(이메일), 온라인(카카오톡)
m_title
m_name
m_pass
m_email
m_hp
m_content
regdate
state   // 반려, 멘토지정, 매칭대기, 접수, 상담완료
ip
*/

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
<style>

</style>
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
					<h2>상담관리</h2>
					<p class="location">Home >  <strong>상담관리</strong></p>							
				</div>
				<div class="contents">
<?php
				if($getIdx){
?>
					<h3 class="h3S1">상담관리<span class="stxt">(<strong class="star">*</strong>) 는 필수입력 사항입니다.</span></h3>  
					<form name="fm_reg" id="fm_reg" method="post" style="margin:0">
					<input type="hidden" name="mode">
					<input type="hidden" name="getIdx" value="<?php echo $getIdx?>">


					<input type="hidden" name="S_KINDS" value="<?=$S_KINDS?>">
					<input type="hidden" name="S_STR" value="<?=$S_STR?>">
					<input type="hidden" name="S_REGDATE" value="<?=$S_REGDATE?>">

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
											<OPTION VALUE="4" <?if($m_code==4){echo "SELECTED";}?>>기타 서비스(교육/제조생산)
											<OPTION VALUE="5" <?if($m_code==5){echo "SELECTED";}?>>마케팅분야(영업판매)
											<OPTION VALUE="6" <?if($m_code==6){echo "SELECTED";}?>>창업분야
										</SELECT>
									</td>
								</tr>
								<tr>
									<th><strong class="star">*</strong>상담분야</th>
									<td>
										<SELECT NAME="getAnswer">
											<OPTION VALUE="대면" <?if($m_answer=='대면'){echo "SELECTED";}?>>대면상담(1회)+ 온라인상담(1회) 
											<OPTION VALUE="온라인상담(3회)" <?if($m_answer=='온라인상담(3회)'){echo "SELECTED";}?>>온라인상담(3회)
										</SELECT>
									</td>
								</tr>
								<tr>
									<th><strong class="star">*</strong>작성자</th>
									<td>
										<input class="dInput" title="" name="getName" id="getName" type="text" placeholder="멘토이름" style="width:100%;font-size:13px;" value="<?php echo $m_name?>" readonly>
									</td>
								</tr>	

								<tr>
									<th><strong class="star">*</strong>생년월일</th>
									<td>
											<select class="select2" name="getY" id="getY" style="width:100px">
											<?php
											foreach(range(date('Y'), 1970) as $year) {
												$tm_selected = ($SearchY == $year) ? "selected" : "";
												echo '<option value="'.$year.'" '.$tm_selected.'>'.$year.'년</option>';
											}  
											?>
											</select> 

											<select class="select2" name="getM" id="getM" style="width:50px">
											<?php
											for($month=1; $month<=12; $month=$month+1){
												$tm_selected = ($SearchM == $month) ? "selected" : "";
												echo '<option value="'.$month.'" '.$tm_selected.'>'.$month.'월</option>';
											}  
											?>
											</select> 

											<select class="select2" name="getD" id="getD" style="width:50px">
											<?php
											for($day=1; $day<=31; $day=$day+1){
												$tm_selected = ($SearchD == $day) ? "selected" : "";
												echo '<option value="'.$day.'" '.$tm_selected.'>'.$day.'일</option>';
											}  
											?>
											</select> 
									</td>
								</tr>


								<tr>
									<th><strong class="star">*</strong>휴대폰</th>
									<td>
										<input class="dInput" title="" name="getHp" id="getHp" type="text" placeholder="휴대폰" style="width:100%;font-size:13px;" value="<?php echo $m_hp?>" readonly>
									</td>
								</tr>	
								<tr>
									<th><strong class="star">*</strong>이메일</th>
									<td>
										<input class="dInput" title="" name="getEmail" id="getEmail" type="text" placeholder="이메일" style="width:100%;font-size:13px;" value="<?php echo $m_email?>" readonly>
									</td>
								</tr>		
								<tr>
									<th><strong class="star">*</strong>제목</th>
									<td>
										<input class="dInput" title="" name="getTitle" id="getTitle" type="text" placeholder="제목" style="width:100%;font-size:13px;" value="<?php echo $m_title?>" readonly>
									</td>
								</tr>
								<tr>
									<th><strong class="star">*</strong>내용</th>
									<td>
										<textarea class="dInput" name="getContent" id="getContent" style="width:100%;max-width:600px;height:180px;font-weight:bold;font-size:14px;" placeholder="내용"><?php echo $m_content?></textarea>
									</td>
								</tr>	
								<tr>
									<th><strong class="star">*</strong>상태</th>
									<td>
										<SELECT NAME="getState">
											<OPTION VALUE="반려" <?if($state=='반려'){echo "SELECTED";}?>>반려
											<OPTION VALUE="멘토지정" <?if($state=='멘토지정'){echo "SELECTED";}?>>멘토지정
											<OPTION VALUE="매칭대기" <?if($state=='매칭대기'){echo "SELECTED";}?>>매칭대기
											<OPTION VALUE="접수" <?if($state=='접수'){echo "SELECTED";}?>>접수
											<OPTION VALUE="상담완료" <?if($state=='상담완료'){echo "SELECTED";}?>>상담완료
										</SELECT>
									</td>
								</tr>	
								<tr>
									<th><strong class="star">*</strong>ip</th>
									<td>
										<input class="dInput" title="" name="getIp" id="getIp" type="text" placeholder="IP" style="width:100%;font-size:13px;" value="<?php echo $ip?>" readonly>
									</td>
								</tr>		
								<tr>
									<th><strong class="star">*</strong>멘토지정</th>
									<td>
										<SELECT NAME="getMidx">
											<OPTION VALUE="0">--미지정---
								<?php
								$result = $CallLB->getAtFieldSelect("midx,m_name","sc_mentor","WHERE m_code = ".$m_code);
								if($result){
									for($i = 0; $row = $result->fetch_object(); $i++){
								?>
											<OPTION VALUE="<?php echo $row->midx?>" <?if($fk_midx==$row->midx){echo "SELECTED";}?>><?php echo $row->m_name?>
								<?php
									}
								}
								?>
										</SELECT>
										<span style='color:#00CC00;'> * 서비스 분야 변경 후 멘토 지정 할때는 서비스분야를 먼저 변경 수정 후 멘토를 지정하세요.</span>
									</td>
								</tr>	
							</tbody>							
						</table>
					</div>

					<div class="btnCenter">
						<input name="" type="button" value="목록으로" class="btnS1_7" onclick="location.href='./?page=<?=$page?>&S_KINDS=<?php echo $S_KINDS?>&S_STR=<?php echo $S_STR?>&S_REGDATE=<?php echo $S_REGDATE?>';">
						<input type="button" id="SetBT" value="<?php echo $strSubTitle?>" class="btnS1_1" style="width:100px;" onclick="javascript:_getRegist('<?=$mode?>','_getCounsel');">
					</div>
					</form>
					<br><br>

					<h3 class="h3S1">답변 및 첨부자료</h3>  
					<form name="fm_reg2" id="fm_reg2" method="post" style="margin:0" enctype="multipart/form-data">
					<input type="hidden" name="mode">
					<input type="hidden" name="getIdx" value="<?php echo $getIdx?>">
					<input type="hidden" name="page" value="<?php echo $page?>">
					<input type="hidden" name="a_delNo">

					<input type="hidden" name="S_KINDS" value="<?=$S_KINDS?>">
					<input type="hidden" name="S_STR" value="<?=$S_STR?>">
					<input type="hidden" name="S_REGDATE" value="<?=$S_REGDATE?>">

					<div class="tableStyle2">
						<table>
							<colgroup>
								<col width="15%">
								<col />
							</colgroup>
							<tbody>	
								<!-- <tr>
									<th><strong class="star"></strong>멘티 진단</th>
									<td>
										<textarea class="dInput" name="a_op1" id="a_op1" style="width:100%;max-width:600px;height:180px;font-weight:bold;font-size:14px;" placeholder="멘티 진단"><?php echo $a_op1?></textarea>
									</td>
								</tr> -->
								<tr>
									<th><strong class="star"></strong>답변 내용 (상담자 공유)</th>
									<td>
										<textarea class="dInput" name="a_op2" id="a_op2" style="width:100%;max-width:600px;height:180px;font-weight:bold;font-size:14px;" placeholder="답변 내용"><?php echo $a_op2?></textarea>
									</td>
								</tr>
								<tr>
									<th><strong class="star"></strong>첨부자료 (관리자 기록)</th>
									<td>
										<input type="file" name="input_file1" id="input_file1" title="" style="border:0">
										<?php
										//echo "<br>";
										if($a_file1){
										?>
											<a href="javascript:_getDn(<?=$getIdx?>,'_getDn');">[다운로드]</a>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<input type="button" value="삭제" class="btnS1_5" style="width:100px;" onclick="javascript:_getRegist3('Dele','1','_getCounsel2');">
										<?php
										}
										?>
									</td>
								</tr>

								<!-- <tr>
									<th><strong class="star"></strong>첨부자료2</th>
									<td>
										<input type="file" name="input_file2" id="input_file2" title="" style="border:0">										
										<?php
										echo "<br>";
										if($a_file2){
										?>
											<img src="<?php echo $a_file2?>" style="max-width: 400px;"><br><input type="button" value="삭제" class="btnS1_5" style="width:50px;" onclick="javascript:_getRegist3('2','_getCounsel2');">
										<?php
										}
										?>
									</td>
								</tr> -->

							</tbody>							
						</table>
					</div>
					<div class="btnCenter">
						<input type="button" value="확인" class="btnS1_6" style="width:100px;" onclick="javascript:_getRegist2('Edit','_getCounsel2');">
					</div>
					</form>
					<br><br>

<?php
				}
?>

<?php
		$strWhere = "WHERE a.cidx > 0";

		if($S_REGDATE){
			$strWhere.= " AND a.regdate LIKE '%$S_REGDATE%'";
		}
		if($S_STR){
			if($S_KINDS){
				$strWhere.= " AND a.".$S_KINDS." LIKE '%$S_STR%'";
			}else{
				$strWhere.= " AND (a.m_name LIKE '%$S_STR%' ";
				$strWhere.= " OR a.m_title LIKE '%$S_STR%' ";
				$strWhere.= " OR a.m_email LIKE '%$S_STR%' )";
			}
		}


		$strTable = "sc_counsel as a";
		$strFields  = " a.* ";

		$total_count = $CallLB->getAtField("count(*)",$strTable,$strWhere);

		$total_page  = ceil($total_count / $list_per_page);
		$from_record = ($page - 1) * $list_per_page;

		$strLimits = " LIMIT ".$from_record.", ".$list_per_page;

?>
<!-- [2022][장나겸][검색]  하면 장나겸의 작성글이 해당년도게 다나오는것. -->
					<!-- 검색 -->					
					<div id="search_box">
						<div class="tablebox">
							<form name="sform" method="get" >
							<table>
								<tr>
									<td style="padding:3px;">년도</td>
									<td style="padding:3px;">
										<select class="dInput" name="S_REGDATE" id="S_REGDATE" style="width:150px;">
											<option value="" <?if(!$S_REGDATE){echo "selected='selected'";}?>>==년도==</option>
										<?php
											foreach(range(date('Y'), 2022) as $year) {
												$tm_selected = ($S_REGDATE == $year) ? "selected" : "";
												echo '<option value="'.$year.'" '.$tm_selected.'>'.$year.'년</option>';
											}  
										?>
										</select>
									</td>
								</tr>
								<tr>
									<td style="padding:3px;">검색어</td>
									<td style="padding:3px;">
										<select class="dInput" name="S_KINDS" id="S_KINDS" style="width:150px;">
											<option value="m_name" <?php if($S_KINDS=='m_name'){echo "selected='selected'";}?>>작성자</option>
											<option value="m_title" <?php if($S_KINDS=='m_title'){echo "selected='selected'";}?>>제목</option>
											<option value="m_email" <?php if($S_KINDS=='m_email'){echo "selected='selected'";}?>>이메일</option>
										</select>
										<input class="dInput" title="" id="S_STR" name="S_STR" value="<?=$S_STR?>" type="text" style="width:150px;" onkeypress="if(event.keyCode==13) document.sform.submit();">
										<input name="" type="button" value="검색" class="btnS2_4" onclick="document.sform.submit();">
									</td>
								</tr>
							</table>
							</form> 
							

							<!-- 검색 결과 -->
							<div class="search_results">총 검색수 : <?=$total_count?> 건</div>
						</div>												
					</div>	
					<!-- // 검색 -->	
					<div style="height:30px;"><?=$strSubTitle?>리스트</div>

					<div class="tableStyle1">									
						<table>
							<colgroup>
								<col width="40">
								<col>
								<col>
								<col>
								<col>
								<col>
								<col>
								<col>
								<col width="100">
								<col width="100">
								<col width="100">
								<col width="100">
							</colgroup>
							<thead>
								<tr>
									<td scope="col">No.</td>
									<td scope="col">서비스분야</td>
									<td scope="col">상담분야</td>
									<td scope="col">제목</td>
									<td scope="col">작성자</td>
									<td scope="col">이메일</td>
									<td scope="col">휴대폰</td>
									<td scope="col">등록일</td>
									<td scope="col">상태</td>
									<td scope="col">멘토지정</td>
									<td scope="col">답변여부</td>
									<td scope="col">수정</td>
									<td scope="col">삭제</td>
									<td scope="col">첨부파일</td>
								</tr>
							</thead>
							<tbody>	
							<form name="fm_list" method="POST">
							<input type="hidden" name="page" value="<?=$page?>">
							<input type="hidden" name="S_KINDS" value="<?=$S_KINDS?>">
							<input type="hidden" name="S_STR" value="<?=$S_STR?>">
							<input type="hidden" name="S_REGDATE" value="<?=$S_REGDATE?>">



<?php



		$strFields  = " a.*, (select m_name from sc_mentor where sc_mentor.midx = a.fk_midx) as getNames ";
		$strOrders = " ORDER BY a.cidx DESC ";
		$results = $CallLB->getAtFieldSelect($strFields,$strTable,$strWhere.$strOrders.$strLimits);
		if($results){
			for($i = 0; $rows = $results->fetch_object(); $i++){ 
				$_Num = ($total_count - (($page - 1) * $list_per_page))-$i;

				$m_cidx = $rows->cidx;
				switch ($rows->m_code) {
				case 1: $mCode = "보건의료 서비스"; break;
				case 2: $mCode = "사무회계 서비스"; break;
				case 3: $mCode = "사회복지 서비스"; break;
				case 4: $mCode = "기타 서비스(교육/제조생산)"; break;
				case 5: $mCode = "마케팅분야(영업판매)"; break;
				case 6: $mCode = "창업분야"; break;
				}
				
				$m_title = $rows->m_title;
				$m_name = $rows->m_name;
				$m_email = $rows->m_email;
				$m_hp = $rows->m_hp;
				$regdate = $rows->regdate;
				$state = $rows->state;
				if($rows->getNames){
					$getNames = "<span style='color:blue;'>".$rows->getNames."</span>";
				}else{
					$getNames = "<span style='color:orange;'>미지정</span>";
				}
				if($rows->a_op2){
					$a_op2Txt = "<span style='color:blue;'>답변완료</span>";
				}else{
					$a_op2Txt = "<span style='color:orange;'>답변대기</span>";
				}
				if($rows->a_file1){
					$a_file1Txt = "<a href=\"javascript:_getDn({$m_cidx},'_getDn');\">[다운로드]</a>";
				}else{
					$a_file1Txt = "-";
				}
				if($rows->m_answer=="대면"){
					$m_answer = "대면상담(1회)+ 온라인상담(1회)";
				}else{
					$m_answer = $rows->m_answer;
				}
				

?>




								<tr>
									<th><?=$_Num?></th>
									<td><?=$mCode?></td>
									<td><?=$m_answer?></td>
									<td style="text-align: left;padding-left: 5px;"><?=$m_title?></td>
									<td><?=$m_name?></td>
									<td><?=$m_email?></td>
									<td><?=$m_hp?></td>
									<td><?=$regdate?></td>
									<td><?=$state?></td>
									<td><?=$getNames?></td>
									<td><?=$a_op2Txt?></td>
									<td><input name="" type="button" value="수정" class="btnS1_1" onclick="location.href='./?getIdx=<?=$rows->cidx?>&S_KINDS=<?php echo $S_KINDS?>&S_STR=<?php echo $S_STR?>&S_REGDATE=<?php echo $S_REGDATE?>';"></td>
									<td><input name="" type="button" value="삭제" class="btnS1_5" onclick="_getDelete(<?=$rows->cidx?>, '_getCounsel');"></td>
									<td><?=$a_file1Txt?></td>
								</tr>
<?php
			}
		}
?>
            				</form>	
							</tbody>							
						</table>
					</div>	
					<div style="padding-bottom:30px;">
						<style>
							.pageNvB{border:1px solid #33CCFF; text-align:center; color:#fff; font-weight:800; background-color:#33CCFF; padding:2px 6px 2px 6px; margin:2px 2px 2px 2px; border-radius:20px;}
							.pageNv{border:1px solid #7E7E7E; text-align:center; color:#393939; padding:2px 6px 2px 6px; margin:2px 2px 2px 2px; border-radius:20px;}
							.on {color:blue;font-weight:800;}
							.pageNo {font-size: 14px; line-height: 180%; text-align:center; padding:2px 6px 2px 6px;}
						</style>
						<table style="width:100%;">
							<tbody>
								<tr>
									<td style="text-align:center;"><?echo $CallLB->getPagingAdm($page, $total_page, $page_scale, "javascript:search_page");?></td>
								</tr>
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
<input type="hidden" name="S_KINDS" value="<?=$S_KINDS?>">
<input type="hidden" name="S_STR" value="<?=$S_STR?>">
<input type="hidden" name="S_REGDATE" value="<?=$S_REGDATE?>">
</form>

<div style="display:block">  
	<iframe id="save_if" name="save_if" style="width:1000;height:300" marginwidth=0 marginheight=0 scrolling='auto' frameborder="1"></iframe>
</div> 
<script src="../assets/js/jquery-1.4.2.min.js"></script>
<script>

function get_id(t){	return document.getElementById(t); }

function _getRegist(mode,url){

    var fm_reg = document.fm_reg;

	fm_reg.mode.value = mode;
	fm_reg.method = "POST";
	fm_reg.target = "save_if";
	fm_reg.action = url+".php";
	fm_reg.submit();

}

function _getDelete(idx,url){

    var myform = document.myform;
	var greeting = confirm('선택된 상담 글을 삭제합니다!');
	if(greeting){
		myform.getIdx.value = idx;
		myform.mode.value = 'Dele';
		myform.method = "POST";
		myform.target = "save_if";
		myform.action = url+".php";
		myform.submit();
	}

}

function _getRegist2(mode,url){

	if(mode=='Edit'){
		var fm_reg = document.fm_reg2;
		/*
		if(!fm_reg.a_op1.value)
		{
			fm_reg.userNm.focus();
			alert('멘티 진단을 입력해 주세요!');
			return ;
		}else{
		}
		if(!fm_reg.a_op2.value)
		{
			fm_reg.userHp.focus();
			alert('상담 내용을 입력해 주세요!');
			return ;
		}else{
		}
		*/
		fm_reg.mode.value = mode;
		fm_reg.target = "save_if";
		fm_reg.action = url+".php";
		fm_reg.submit();


	}
}

function _getRegist3(mode,no,url){
	
	var result = confirm("등록된 첨부파일을 삭제하시겠습니까?");
	if(result){
		var fm_reg = document.fm_reg2;
		fm_reg.a_delNo.value = no;
		fm_reg.mode.value = mode;
		fm_reg.target = "save_if";
		fm_reg.action = url+".php";
		fm_reg.submit();
	}
}

function search_page(page)
{
	document.fm_list.page.value = page;
	document.fm_list.submit();
}

function _getDn(SEQ,url){
	var url = url+".php?SEQ="+SEQ;
	location.href = url;
}

</script>