<?php
include('../_commonA.php');
include('../lib/sc.Class.php');

$CallLB = new LbFront; 

$S_KINDS = $_REQUEST["S_KINDS"];
$S_STR = $_REQUEST["S_STR"];
$getIdx = $_REQUEST["getIdx"];
$page = $_REQUEST["page"];

$SearchY = date("Y");

if($getIdx){

	if($getCookieIdx <> $getIdx){exit;}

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
	$regdate = substr($row->regdate,0, 10);
	$state = $row->state;
	$ip = $row->ip;
	
	switch ($m_code) {
	case 1: $mCode = "보건의료 서비스"; break;
	case 2: $mCode = "사무회계 서비스"; break;
	case 3: $mCode = "사회복지 서비스"; break;
	case 4: $mCode = "기타서비스(교육/생산)"; break;
	case 5: $mCode = "홍보마케팅 서비스"; break;
	case 6: $mCode = "창업분야"; break;
	}

	$strBtn = "글수정";
	$mode = "Edit";
}else{

	$strBtn = "글쓰기";
	$mode = "Regi";
}

?>


<? include $_SERVER["DOCUMENT_ROOT"]."/include/comm.php"; ?>
<? include $_SERVER["DOCUMENT_ROOT"]."/include/header.php"; ?>
	 

	 <!-- Visual -->
	<!-- <div id="visual" class="subtop_introduce">  -->
	<!-- </div>  -->
	<!--//Visual -->




<!-- Contents -->
<div id="contents">

    <? 
		$stNum="03"; 
		$mNum="03_04";
	?>
	<!-- lnb --> 
	<? include $_SERVER["DOCUMENT_ROOT"]."/include/lnb_guide.php";  ?>  	 
	<!-- lnb 끝 -->   

	<div class="contentArea">

	    <!-- tit_area -->
		<div class="tit_area">
			<p class="location"><img src="/images/comm/shome.gif"><a href="/" >HOME</a><img src="/images/comm/sarrow.gif"><a href=01.php class=here_link>여성새로일하기센터</a><img src="/images/comm/sarrow.gif">온라인 취·창업 멘토링 프로그램</p>
			<h3 class="title">온라인 취·창업 멘토링 프로그램</h3>
		</div>
	 <!--//tit_area -->
	 

	 <!-- ###실제컨텐츠영역 -->
		<div class="contents_in">

			<div class="recruit">
				<h5 class="cont_tit"><span>순천시 여성 취・창업 멘토링 프로그램</span> <strong>안내</strong></h5> 
				<div class="cont">
				순천시 여성의 경력단절을 극복하고 꿈을 디자인하는 온라인 멘토링 프로그램으로 취・창업을 희망하는<br/>
여성은 누구나 온라인 신청가능, 각분야의 멘토를 통해 여성들이 취업을 향해 한걸음 더 다가갈 수 있도록 지원합니다.
				</div> 

				<style>
				.banner_link h3{padding-bottom:20px}
				.banner_link span { display:block; width:49.0%; margin-top:3px; margin-right:0.5%;padding:5px 0; float:left; text-align:center; border:1px solid #ccc}
				.banner_link span:hover{background:#42c37c; color:#fff}
				.banner_link span a{  display:block; width:100%; height:100%}
				.select2 {border: 1px solid #ddd; border-radius: 0px; -webkit-appearance: none; -moz-appearance: none; appearance: none; vertical-align: middle; color: #555;}
				</style>
				<div class="banner_link">
					<h3>진단검사 및 창업사이트 </h3>
					<span><a href="https://saeil.mogef.go.kr/hom/survey/careerlink/careerLink1_.do" target="_blank">구직 진단검사<br/>(새일센터)</a></span>
					<span><a href="https://saeil.mogef.go.kr/hom/survey/careerlink/careerLink3_.do" target="_blank">이·전직상담 사전진단검사<br/>(새일센터)</a></span>
					<span><a href="https://saeil.mogef.go.kr/hom/survey/careerlink/careerLink2_.do" target="_blank">경력발전사전진단검사<br/>(새일센터)</a></span>
					<span><a href="https://www.dream.go.kr/dream/diagCenter/diagCenterGuide.do?menuSeq=10680&groupSeq=1&tabNum=0" target="_blank">창업적성검사 서비스<br/>(꿈날개)</a></span>
				</div>
			</div>
			<div style="width:100%; padding-top:30px;padding-bottom:50px;"><img src='/images/guide/img004.png' /></div>

			<div class="tab_con">
				<ul class="tab3 bg2">
					<li><a href="04.php">멘토링프로그램 소개</a></li> 
					<li class="on">상담 신청 페이지</li> 
				</ul>

				<div class="guide_wrap">	

					<form name="fm_reg" id="fm_reg" method="post" style="margin:0">
					<input type="hidden" name="mode">
					<input type="hidden" name="getIdx" value="<?php echo $getIdx?>">
					<input type="hidden" name="page" value="<?php echo $page?>">
					<input type="hidden" name="S_KINDS" value="<?php echo $S_KINDS?>">
					<input type="hidden" name="S_STR" value="<?php echo $S_STR?>">


					<table class="board_list">
						<colgroup>			
							<col style="width:20%" />
							<col style="*" />
							<col style="width:20%" />
							<col style="width:30%" />
						</colgroup>
						<thead>
							<tr>
								<th scope="col" class="res_hide" colspan="4" style="padding:0"></th>
							</tr>
						</thead>
						<tbody>
						
							<tr>
								<th class="res_hide"><a href="">서비스 분야</th>
								<td class="res_hide" colspan="3">
										<div class="form-inline">
											<fieldset>
												<legend class="sr-only">검색 폼</legend>
												<select class="select" name="getCode" id="searchCondition" style="width:100%">
												<option value="1" <?if($m_code==1||!$m_code){echo "SELECTED";}?>>보건의료 서비스</option>
												<option value="2" <?if($m_code==2){echo "SELECTED";}?>>사무회계 서비스</option>
												<option value="3" <?if($m_code==3){echo "SELECTED";}?>>사회복지 서비스</option>
												<option value="4" <?if($m_code==4){echo "SELECTED";}?>>기타서비스(교육/생산)</option>
												<option value="5" <?if($m_code==5){echo "SELECTED";}?>>홍보마케팅 서비스</option>
												<option value="6" <?if($m_code==6){echo "SELECTED";}?>>창업분야</option>
											</select> 
											</fieldset>					
										</div>
								</td>
							</tr>
						<?php
						if($getIdx){
						?>
							<tr>
								<th class="res_hide"><a href="">상태</th>
								<td class="res_hide" style="text-align:left"  colspan="3"><?php echo $state?></td>
							</tr>
						<?php
						}
						?>
							<tr>
								<th class="res_hide"><a href="">상담방법</th>
								<td class="res_hide"  colspan="3">
									<div class="form-inline">
											<fieldset>
											<legend class="sr-only">검색 폼</legend>
											<select class="select" name="getAnswer" id="searchCondition" style="width:100%">
												<OPTION VALUE="대면" <?if($m_answer=='대면'||$m_answer==''){echo "SELECTED";}?>>대면상담(1회)+ 온라인상담(1회) 
												<!-- <OPTION VALUE="줌상담" <?if($m_answer=='줌상담'){echo "SELECTED";}?>>줌상담 -->
												<OPTION VALUE="온라인상담(3회)" <?if($m_answer=='온라인상담(3회)'){echo "SELECTED";}?>>온라인상담(3회)
											</select> 
											</fieldset>					
									</div>
								</td>
							</tr>
						
							<tr>
								<th class="res_hide">작성자</th>
								<td class="res_hide"><input type="text" name="getName" id="getName" class="int" value="<?php echo $m_name?>" style="width:92.5%">	</td>
								<td class="res_hide"></td>
								<td class="res_hide"></td>
							</tr>

							<tr>
								<th class="res_hide">생년월일</th>
								<td class="res_hide" colspan="3">
									<div class="form-inline" style="text-align: left;">
											<select class="select2" name="getY" id="getY" style="width:100px">
											<?php
											foreach(range(date('Y'), 1950) as $year) {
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
				
									</div>
								</td>
							</tr>

							<tr>
								<th class="res_hide">연락처</th>
								<td class="res_hide" style="text-align:left"><input class="dInput" title="" name="getHp" id="getHp" type="text" placeholder="01012345678" value="<?php echo $m_hp?>" style="width:92.5%"></td>
								<td class="res_hide"></td>
								<td class="res_hide"></td>
							</tr>
						
							<tr>
								<th class="res_hide">이메일</th>
								<td class="res_hide"><input type="text" name="getEmail" id="getEmail" class="int" value="<?php echo $m_email?>"  style="width:92.5%"></td>
								<td class="res_hide"></td>
								<td class="res_hide"></td>
							</tr>

							<tr>
								<th class="res_hide">제목</th>
								<td class="res_hide" colspan="3"><input type="text" name="getTitle" id="getTitle" class="int" value="<?php echo $m_title?>"  style="width:96.5%"></td>
							</tr>

							<tr>
								<th class="res_hide">내용</th>
								<td class="res_hide" colspan="3"><textarea name="getContent" id="getContent" rows="50" cols="30" style="width:96.5%"><?php echo $m_content?></textarea></td>
							</tr>

							<tr>
								<th class="res_hide">비밀번호</th>
								<td class="res_hide"><input type="password" name="getPass" id="getPass" class="int" value="" style="width:92.5%">	</td>
								<td class="res_hide"></td>
								<td class="res_hide"></td>
							</tr>

						</tbody>
					</table>
					</form>
					<div class="boardPage">
						<div class="navi">
							<div class="fr">
								<a href="javascript:history.back();" class="button red">취소</a>
								<a href="javascript:_getRegist('<?=$mode?>','_getCounsel');" class="button blue"><?php echo $strBtn;?></a>
							</div>
						</div>						
					</div>
				</div>
			</div>	
		</div>
	<!--//실제컨텐츠영역-->	 


	 </div> 
  </div> 
  <!--//Contents -->



<? include $_SERVER["DOCUMENT_ROOT"]."/include/footer.php"; ?>

<div style="display:none">  
	<iframe id="save_if" name="save_if" style="width:1000;height:300" marginwidth=0 marginheight=0 scrolling='auto' frameborder="1"></iframe>
</div> 

<script>
function get_id(t){	return document.getElementById(t); }
function _getRegist(mode,url){

    var fm_reg = document.fm_reg;

	if(!fm_reg.getName.value)
	{
		alert("이름을 입력해 주세요");
		fm_reg.getName.focus();
		return ;
	}
	if(!fm_reg.getEmail.value)
	{
		alert("이메일을 입력해 주세요");
		return ;
	}
	if(!fm_reg.getHp.value)
	{
		alert("연락처를 입력해 주세요");
		return ;
	}
	if(!fm_reg.getTitle.value)
	{
		alert("제목을 입력해 주세요");
		return ;
	}
	if(!fm_reg.getContent.value)
	{
		alert("내용을 입력해 주세요");
		return ;
	}
	if(mode=='Edit'){
		if(!fm_reg.getPass.value)
		{
			alert("등록한 비밀번호를 입력해 주세요");
			fm_reg.getPass.focus();
			return ;
		}
	}else{
		if(!fm_reg.getPass.value)
		{
			alert("비밀번호를 입력해 주세요");
			fm_reg.getPass.focus();
			return ;
		}
	}

	fm_reg.mode.value = mode;
	fm_reg.method = "POST";
	fm_reg.target = "save_if";
	fm_reg.action = url+".php";
	fm_reg.submit();

}

</script>