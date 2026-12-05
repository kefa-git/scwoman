<?php
if($_REQUEST[getCode]){
	$getCode = $_REQUEST[getCode];
}else{
	$getCode = 1;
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

			<!--  <div class="recruit">
				<h5 class="cont_tit"><span>순천시 여성 취・창업 멘토링 프로그램</span> <strong>안내</strong></h5> 
				<div class="cont">
				순천시 여성의 경력단절을 극복하고 꿈을 디자인하는 온라인 멘토링 프로그램으로 취・창업을 희망하는<br/>
여성은 누구나 온라인 신청가능, 각분야의 멘토를 통해 여성들이 취업을 향해 한걸음 더 다가갈 수 있도록 지원합니다.
				</div> 
			</div>
			
			<h4>멘토링 프로그램의 특·장점</h4>
			<div class="program_list pd-btm20">
			- 기존 취업지원 서비스와 차별화, 현장 전문가(멘토)가 들려주는 실무 이야기<br/>
			- 순천시 구인수요를 분석하여 여성의 취업이 많은 6개 분야 선정<br/>
			- 시간 및 공간에 구애 받지 않고 온라인으로 쉽게 신청 가능<br/>
			- 온라인 상담(3회) 또는 대면 상담(1회)+온라인 상담(1회), 멘티가 서비스 선택 가능
			</div>-->
<div style="width:100%; padding-top:30px;padding-bottom:50px;"><img src='/images/guide/job_815.jpg' />
			<div style="width:100%; padding-top:30px;padding-bottom:50px;"><img src='/images/guide/img004.png' />
			<div style="width:100%; padding-top:30px;padding-bottom:50px;"><img src='/images/guide/job2_815.jpg' />
			</div>

			<style>
				.banner_link{width:100%; overflow:hidden;padding-bottom:50px}
				.banner_link h3{padding-bottom:20px}
				.banner_link span { display:block; width:49.0%; margin-top:3px; margin-right:0.5%;padding:5px 0; float:left; text-align:center; border:1px solid #ccc}
				.banner_link span:hover{background:#42c37c; color:#fff}
				.banner_link span a{  display:block; width:100%; height:100%; line-height:140%}
				</style>
				<div class="banner_link">
					<h3>진단검사 및 창업사이트 </h3>
					<span><a href="https://saeil.mogef.go.kr/hom/survey/careerlink/careerLink1_.do" target="_blank">구직 진단검사<br/>(새일센터)</a></span>
					<span><a href="https://saeil.mogef.go.kr/hom/survey/careerlink/careerLink3_.do" target="_blank">이·전직상담 사전진단검사<br/>(새일센터)</a></span>
					<span><a href="https://saeil.mogef.go.kr/hom/survey/careerlink/careerLink2_.do" target="_blank">경력발전사전진단검사<br/>(새일센터)</a></span>
					<span><a href="https://www.dream.go.kr/dream/diagCenter/diagCenterGuide.do?menuSeq=10680&groupSeq=1&tabNum=0" target="_blank">창업적성검사 서비스<br/>(꿈날개)</a></span>
				</div>
			<A name="tabs"></A>
			
			
			<div class="tab_con">
				<ul class="tab3 bg1">
					<li class="on">멘토 소개 </li> 
					<li><a href="04_02.php">상담 신청 페이지</a></li> 
				</ul>

				<div class="guide_wrap">
					<div class="">						
					<!-- //탭메뉴 -->
						<div class="tab_container">


						  <!-- <div class="">
							<div class="Bsearch">
								<form action="/mento/1.cs" method="post" class="form-inline">
									<fieldset>
										<legend class="sr-only">검색 폼</legend>
										<select class="select" name="searchCondition" id="searchCondition">
										<option value="mtinName" >이름</option>
										<option value="mtinField" >분야</option>
										</select> 
										<span class="write">
											<input type="text" name="searchKeyword" id="searchKeyword" class="int" value=""/>						
											<button class="int-btn" type="submit" class="btn btn-default">검색</button>
										</span>
									</fieldset>					
								</form>
							</div>
						  </div> -->
						
						  <!--탭 메뉴 영역 -->
						<style>.tabs li a{ line-height:120%}</style>
						<a href="http://www.scwoman.kr/community/com_login.php?returnUrl=/guide/admin/mentor">[등록]</a>
						  <div class="tabs">
							<ul>
                                <li<?php if($getCode==1){echo " class='active'";}?>><a href="javascript:getUrl('04.php?getCode=1&#tabs');"><img src="/images/guide/img_guide04_01.png" alt="보건의료서비스"><!-- 보건의료<br/>서비스 --></a></li>
								<li<?php if($getCode==2){echo " class='active'";}?>><a href="javascript:getUrl('04.php?getCode=2&#tabs');"><img src="/images/guide/img_guide04_02.png" alt="보건의료서비스"></a></li>
								<li<?php if($getCode==3){echo " class='active'";}?>><a href="javascript:getUrl('04.php?getCode=3&#tabs');"><img src="/images/guide/img_guide04_03.png" alt="보건의료서비스"></a></li>
								<li<?php if($getCode==4){echo " class='active'";}?>><a href="javascript:getUrl('04.php?getCode=4&#tabs');"><img src="/images/guide/img_guide04_04.png" alt="보건의료서비스"></a></li>
								<li<?php if($getCode==5){echo " class='active'";}?>><a href="javascript:getUrl('04.php?getCode=5&#tabs');"><img src="/images/guide/img_guide04_05.png" alt="보건의료서비스"></a></li>
								<li<?php if($getCode==6){echo " class='active'";}?>><a href="javascript:getUrl('04.php?getCode=6&#tabs');"><img src="/images/guide/img_guide04_06.png" alt="보건의료서비스"></a></li>
							</ul>
						  </div>
						  
							<div style="margin-top: -30px;"></div>
						  <div id="tab_content" class="tab_content">

						  </div>
						<?if($getCookieAdId){?>
							<a href="/guide/admin/counsel">[관리자]</a>
						<?}?>
						</div>

						<script>
							// 탭 컨텐츠 숨기기
							//$(".tab_content").hide();

							// 첫번째 탭콘텐츠 보이기
							//$(".tab_container").each(function () {
							  //$(this).children(".tabs li:first").addClass("active"); //Activate first tab
							 // $(this).children(".tab_content").first().show();
							//});
							//탭메뉴 클릭 이벤트
							//$(".tabs li a").click(function () {
							  
							  //$(this).parent().siblings("li").removeClass("active");
							  //$(this).parent().addClass("active"); 
							  /*
							  $(this).parent().parent().parent().parent().find(".tab_content").hide();
							  var activeTab = $(this).attr("rel");
							   $("#" + activeTab).fadeIn();
							  */
							//});
						</script>
					</div>
				</div>
			</div>	
		</div>
	<!--//실제컨텐츠영역-->	 


	 </div> 
  </div> 
  <!--//Contents -->



<? include $_SERVER["DOCUMENT_ROOT"]."/include/footer.php"; ?>


<script src="/guide/admin/assets/js/common.js"></script>
<script language="JavaScript">

jQuery(document).ready(function() {
	setCode('<?php echo $getCode?>');
});

function setCode(idx){
   	var url = "_getMentorList.php";
	var param = {getCode: idx};
	$.ajax({
		type:"post",
		data : param,
		dataType : 'html',
		url:url,
		async: false,
		success:function(result){
			if(result == ''){
				$('#tab_content').hide();
			}
			else{
				$('#tab_content').html(result);
				$('#tab_content').show();
			}
		},
		error:function(e){
			console.log("error == "+ e.responseText);
			alert("error == "+ e.responseText);
		}
	});
}
</script>