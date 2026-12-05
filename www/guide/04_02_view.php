<?php
include('../_commonA.php');
include('../lib/sc.Class.php');

$CallLB = new LbFront; 

$S_KINDS = $_REQUEST["S_KINDS"];
$S_STR = $_REQUEST["S_STR"];
$getIdx = $_REQUEST["getIdx"];
$page = $_REQUEST["page"];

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
	$m_content = $row->m_content;
	$regdate = substr($row->regdate,0, 10);
	$state = $row->state;
	$ip = $row->ip;
	$a_op2 = $row->a_op2;
	$fk_midx = $row->fk_midx; //  지정된 멘토
	
	
	switch ($m_code) {
	case 1: $mCode = "보건의료 서비스"; break;
	case 2: $mCode = "사무회계 서비스"; break;
	case 3: $mCode = "사회복지 서비스"; break;
	case 4: $mCode = "기타서비스(교육/생산)"; break;
	case 5: $mCode = "홍보마케팅 서비스"; break;
	case 6: $mCode = "창업분야"; break;
	}

	$strSubTitle = "정보 수정";
	$mode = "Edit";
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
								<th class="res_hide">일자</th>
								<td class="res_hide" colspan="3" style="text-align:left"><?php echo $regdate;?></td>
							</tr>

							<tr>
								<th class="res_hide"><a href="">서비스 분야</th>
								<td class="res_hide" colspan="3" style="text-align:left"><?php echo $mCode;?></td>
							</tr>
						
							<tr>
								<th class="res_hide"><a href="">상태</th>
								<td class="res_hide" colspan="3" style="text-align:left"><?php echo $state;?></td>
							</tr>

							<tr>
								<th class="res_hide"><a href="">상담분류</th>
								<td class="res_hide" colspan="3" style="text-align:left"><?php echo $m_answer;?></td>
							</tr>
						
							<tr>
								<th class="res_hide"><a href="">작성자</th>
								<td class="res_hide" style="text-align:left" colspan="3"><?php echo $m_name;?></td>
							</tr>

							<tr>
								<th class="res_hide"><a href="">이메일</th>
								<td class="res_hide" style="text-align:left" colspan="3"><?php echo $m_email;?></td>
							</tr>
						
							<tr>
								<th class="res_hide"><a href="">핸드폰</th>
								<td class="res_hide" style="text-align:left" colspan="3"><?php echo $m_hp;?></td>
							</tr>
						
							<tr>
								<th class="res_hide"><a href="">제목</th>
								<td class="res_hide"   colspan="3" style="text-align:left"><?php echo $m_title;?></td>
							</tr>

							<tr>
								<th class="res_hide"><a href="">내용</th>
								<td class="res_hide" colspan="3" style="text-align:left"><?php echo $m_content;?></td>
							</tr>
							<?php
							if($a_op2){
							?>
							<tr>
								<th class="res_hide"><a href="">답변</th>
								<td class="res_hide" colspan="3" style="text-align:left;color:blue;"><?php echo nl2br($a_op2);?></td>
							</tr>
							<?php
							}else{
								if($getCookieIdx==$getIdx&&$getCookieMentor){
							?>
							<form name="fm_reg" id="fm_reg" method="post" style="margin:0">
							<tr>
								<th class="res_hide"><a href="">답변</th>
								<td class="res_hide" colspan="3" style="text-align:left;color:blue;">
									<textarea name="getContent" id="getContent" rows="50" cols="30" style="width:96.5%"></textarea><br>
									<?php
									if($fk_midx==$getCookieMentor){ // 지정된 멘토
									?>
									<a href="javascript:getMentorWrite('mentor.ajax');" class="button blue" id="true_send">답변하기</a>
									<?php
									}else{
									?>
									<a href="javascript:alert('지정된 멘토가 아닙니다!');" class="button yellow">지정된 멘토가 아니어서 답변을 할 수 없습니다!</a>
									<?php
									}
									?>
								</td>
							</tr>
							</form>
							<?php
								}
							}	
							?>
						</tbody>
					</table>

					<div class="boardPage">
						<div class="navi">
							<div class="fr">
							<?php
							if($state=="접수"){
							?>
								<a href="javascript:getWrite();" class="button gary">수정</a>
								<a href="javascript:getDelete();" class="button red">삭제</a>
							<?php
							}else{
							?>
								<a href="javascript:alert('접수단계 이후에는 수정이 불가합니다.');" class="button out">수정</a>
								<a href="javascript:alert('접수단계 이후에는 삭제가 불가합니다.');" class="button out">삭제</a>
							<?php
							}
							?>
								<a href="./04_02.php?page=<?php echo $page?>&S_KINDS=<?php echo $S_KINDS?>&S_STR=<?php echo $S_STR?>" class="button black">목록</a>
								<a href="./04_02_write.php" class="button blue">신청</a>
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

<form id="myform" name="myform" style="margin:0" method="post"><!--  accept-charset="utf-8" -->
<input type="hidden" name="page" value="<?php echo $page?>">
<input type="hidden" name="getIdx" value="<?php echo $getIdx?>">
<input type="hidden" name="S_KINDS" value="<?php echo $S_KINDS?>">
<input type="hidden" name="S_STR" value="<?php echo $S_STR?>">
</form>

<script>
	function getUrl(url){location.href = url;}
	function getWrite(){
		document.myform.method = "POST";
		document.myform.action = "./04_02_write.php";
		document.myform.submit();
	}
	function getDelete(){
	<?php
	if($m_answer=="접수"||$m_answer=="상담완료"){
	?>
		alert("접수단계 이후에는 수정이 불가합니다.");
	<?php
	}else{
	?>
		if (confirm("삭제를 진행합니다.")) {
			document.myform.method = "POST";
			document.myform.target = "save_if";
			document.myform.action = "./_getCounsel.php";
			document.myform.submit();
		}
	<?php
	}
	?>
	}

	function getMentorWrite(url){

		if(document.fm_reg.getContent.value==''){
			alert('답변 내용을 입력해 주세요!');
			return;
		}
		var getIdx = document.myform.getIdx.value;
		var getContent = document.fm_reg.getContent.value;

		$('#true_send').html('진행중..');
		if(getIdx&&getContent) {
			$.ajax({
				url: url+".php",
				type: "POST",
				cache: true,
				data: {getIdx:getIdx,getContent:getContent},
				success : function(html){
					if(html==1){
						alert("등록이 완료되었습니다!");
						//location.href="job_02_write.php";
						$('#true_send').html('답변완료');
					}else{
						alert("에러");
						alert(html);
					}
				}
			});
		} else {
			alert('내용을 입력해 주세요.');
			$('#true_send').html('답변하기');
		}

	}

</script>
