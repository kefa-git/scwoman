 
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
				<h5 class="cont_tit"><span>여성 취업 멘토링 프로그램</span> <strong>안내</strong></h5> 
				<div class="cont">
				여성의 경력단절을 극복하고 꿈을 디자인하는 온라인 멘토링 프로그램으로<br/>
				취창업을 희망하는 여성은 누구나 온라인신청가능, 각분야의 멘토를 통해 여성들이 취업을 향해 한걸음 더 다가갈 수 있도록 지원
				</div> 


			</div>
			<div style="width:100%; padding-top:30px;padding-bottom:50px;"><img src='/images/guide/img004.png' /></div>

			<div class="tab_con">
				<ul class="tab3 bg1">
					<li class="on">멘토링프로그램 소개</li> 
					<li><a href="04_02.php">상담 신청 페이지</a></li> 
				</ul>

				<div class="guide_wrap">
					<div class="">						
					<!-- //탭메뉴 -->
						<div class="tab_container">
						  <!--탭 메뉴 영역 -->
						<style>
						.tabs li a{ line-height:120%}</style>
						  <div class="tabs">
							<ul>
							  <li class="active"><a href="#" rel="tab1">보건의료<br/>서비스</a></li>
							  <li><a href="#" rel="tab2">사무회계<br/>서비스</a></li>
							   <li><a href="#" rel="tab3">사회복지<br/>서비스</a></li>
							   <li><a href="#" rel="tab4">이미용서비스/<br/>청소/제조생산</a></li>
							   <li><a href="#" rel="tab5">마케팅 보분야<br/>(영업판매)</a></li>
							   <li><a href="#" rel="tab6">창업분야</a></li>
							</ul>
						  </div>
						  <div id="tab1" class="tab_content">
							<h4>보건의료 서비스</h4>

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

							<div class="mento_list_wrap extension">								
								<div class="item n0">	
									<div class="detail">
										<div class="Minfo">					
											<span class="name">강대훈</span>
											<!-- <span class="area">지역 : 강진군 / 고흥군 / 곡성군</span> -->
										</div>
									</div>
									<div class="Mfield">
										<span class="Mfield_title">상담분야</span><br/>
										<span class="Mfield_detail">창업지원사업/BM.사업계획서/브랜드.디자인/교육.문화/6차산업/시장분석/마케팅전략/채널.입점.유통</span>
									</div>
								</div>

								<div class="item n0">	
									<div class="detail">
										<div class="Minfo"><span class="name">강대훈</span></div>
									</div>
									<div class="Mfield">
										<span class="Mfield_title">상담분야</span><br/>
										<span class="Mfield_detail">창업지원사업/BM.사업계획서/브랜드.디자인/교육.문화/6차산업/시장분석/마케팅전략/채널.입점.유통</span>
									</div>
								</div>

								<div class="item n0">	
									<div class="detail"><div class="Minfo"><span class="name">강대훈</span></div></div>
									<div class="Mfield">
										<span class="Mfield_title">상담분야</span><br/>
										<span class="Mfield_detail">창업지원사업/BM.사업계획서/브랜드.디자인/교육.문화/6차산업/시장분석/마케팅전략/채널.입점.유통</span>
									</div>
								</div>

								<div class="item n0">	
									<div class="detail"><div class="Minfo"><span class="name">강대훈</span></div></div>
									<div class="Mfield">
										<span class="Mfield_title">상담분야</span><br/>
										<span class="Mfield_detail">창업지원사업/BM.사업계획서/브랜드.디자인/교육.문화/6차산업/시장분석/마케팅전략/채널.입점.유통</span>
									</div>
								</div>

								<div class="item n0">	
									<div class="detail"><div class="Minfo"><span class="name">강대훈</span></div></div>
									<div class="Mfield">
										<span class="Mfield_title">상담분야</span><br/>
										<span class="Mfield_detail">창업지원사업/BM.사업계획서/브랜드.디자인/교육.문화/6차산업/시장분석/마케팅전략/채널.입점.유통</span>
									</div>
								</div>

								<div class="item n0">	
									<div class="detail"><div class="Minfo"><span class="name">강대훈</span></div></div>
									<div class="Mfield">
										<span class="Mfield_title">상담분야</span><br/>
										<span class="Mfield_detail">창업지원사업/BM.사업계획서/브랜드.디자인/교육.문화/6차산업/시장분석/마케팅전략/채널.입점.유통</span>
									</div>
								</div>

								<div class="item n0">	
									<div class="detail"><div class="Minfo"><span class="name">강대훈</span></div></div>
									<div class="Mfield">
										<span class="Mfield_title">상담분야</span><br/>
										<span class="Mfield_detail">창업지원사업/BM.사업계획서/브랜드.디자인/교육.문화/6차산업/시장분석/마케팅전략/채널.입점.유통</span>
									</div>
								</div>

								<div class="item n0">	
									<div class="detail"><div class="Minfo"><span class="name">강대훈</span></div></div>
									<div class="Mfield">
										<span class="Mfield_title">상담분야</span><br/>
										<span class="Mfield_detail">창업지원사업/BM.사업계획서/브랜드.디자인/교육.문화/6차산업/시장분석/마케팅전략/채널.입점.유통</span>
									</div>
								</div>

								<div class="item n0">	
									<div class="detail"><div class="Minfo"><span class="name">강대훈</span></div></div>
									<div class="Mfield">
										<span class="Mfield_title">상담분야</span><br/>
										<span class="Mfield_detail">창업지원사업/BM.사업계획서/브랜드.디자인/교육.문화/6차산업/시장분석/마케팅전략/채널.입점.유통</span>
									</div>
								</div>

								<div class="item n0">	
									<div class="detail"><div class="Minfo"><span class="name">강대훈</span></div></div>
									<div class="Mfield">
										<span class="Mfield_title">상담분야</span><br/>
										<span class="Mfield_detail">창업지원사업/BM.사업계획서/브랜드.디자인/교육.문화/6차산업/시장분석/마케팅전략/채널.입점.유통</span>
									</div>
								</div>

								<div class="item n0">	
									<div class="detail"><div class="Minfo"><span class="name">강대훈</span></div></div>
									<div class="Mfield">
										<span class="Mfield_title">상담분야</span><br/>
										<span class="Mfield_detail">창업지원사업/BM.사업계획서/브랜드.디자인/교육.문화/6차산업/시장분석/마케팅전략/채널.입점.유통</span>
									</div>
								</div>

								<div class="item n0">	
									<div class="detail"><div class="Minfo"><span class="name">강대훈</span></div></div>
									<div class="Mfield">
										<span class="Mfield_title">상담분야</span><br/>
										<span class="Mfield_detail">창업지원사업/BM.사업계획서/브랜드.디자인/교육.문화/6차산업/시장분석/마케팅전략/채널.입점.유통</span>
									</div>
								</div>

								<div class="item n0">	
									<div class="detail"><div class="Minfo"><span class="name">강대훈</span></div></div>
									<div class="Mfield">
										<span class="Mfield_title">상담분야</span><br/>
										<span class="Mfield_detail">창업지원사업/BM.사업계획서/브랜드.디자인/교육.문화/6차산업/시장분석/마케팅전략/채널.입점.유통</span>
									</div>
								</div>

								<div class="item n0">	
									<div class="detail"><div class="Minfo"><span class="name">강대훈</span></div></div>
									<div class="Mfield">
										<span class="Mfield_title">상담분야</span><br/>
										<span class="Mfield_detail">창업지원사업/BM.사업계획서/브랜드.디자인/교육.문화/6차산업/시장분석/마케팅전략/채널.입점.유통</span>
									</div>
								</div>

								<div class="item n0">	
									<div class="detail"><div class="Minfo"><span class="name">강대훈</span></div></div>
									<div class="Mfield">
										<span class="Mfield_title">상담분야</span><br/>
										<span class="Mfield_detail">창업지원사업/BM.사업계획서/브랜드.디자인/교육.문화/6차산업/시장분석/마케팅전략/채널.입점.유통</span>
									</div>
								</div>

								<div class="item n0">	
									<div class="detail"><div class="Minfo"><span class="name">강대훈</span></div></div>
									<div class="Mfield">
										<span class="Mfield_title">상담분야</span><br/>
										<span class="Mfield_detail">창업지원사업/BM.사업계획서/브랜드.디자인/교육.문화/6차산업/시장분석/마케팅전략/채널.입점.유통</span>
									</div>
								</div>

								<div class="item n0">	
									<div class="detail"><div class="Minfo"><span class="name">강대훈</span></div></div>
									<div class="Mfield">
										<span class="Mfield_title">상담분야</span><br/>
										<span class="Mfield_detail">창업지원사업/BM.사업계획서/브랜드.디자인/교육.문화/6차산업/시장분석/마케팅전략/채널.입점.유통</span>
									</div>
								</div>

								<div class="item n0">	
									<div class="detail"><div class="Minfo"><span class="name">강대훈</span></div></div>
									<div class="Mfield">
										<span class="Mfield_title">상담분야</span><br/>
										<span class="Mfield_detail">창업지원사업/BM.사업계획서/브랜드.디자인/교육.문화/6차산업/시장분석/마케팅전략/채널.입점.유통</span>
									</div>
								</div>

								<div class="item n0">	
									<div class="detail"><div class="Minfo"><span class="name">강대훈</span></div></div>
									<div class="Mfield">
										<span class="Mfield_title">상담분야</span><br/>
										<span class="Mfield_detail">창업지원사업/BM.사업계획서/브랜드.디자인/교육.문화/6차산업/시장분석/마케팅전략/채널.입점.유통</span>
									</div>
								</div>

								<div class="item n0">	
									<div class="detail"><div class="Minfo"><span class="name">강대훈</span></div></div>
									<div class="Mfield">
										<span class="Mfield_title">상담분야</span><br/>
										<span class="Mfield_detail">창업지원사업/BM.사업계획서/브랜드.디자인/교육.문화/6차산업/시장분석/마케팅전략/채널.입점.유통</span>
									</div>
								</div>

								<div class="item n0">	
									<div class="detail"><div class="Minfo"><span class="name">강대훈</span></div></div>
									<div class="Mfield">
										<span class="Mfield_title">상담분야</span><br/>
										<span class="Mfield_detail">창업지원사업/BM.사업계획서/브랜드.디자인/교육.문화/6차산업/시장분석/마케팅전략/채널.입점.유통</span>
									</div>
								</div>

								<div class="item n0">	
									<div class="detail"><div class="Minfo"><span class="name">강대훈</span></div></div>
									<div class="Mfield">
										<span class="Mfield_title">상담분야</span><br/>
										<span class="Mfield_detail">창업지원사업/BM.사업계획서/브랜드.디자인/교육.문화/6차산업/시장분석/마케팅전략/채널.입점.유통</span>
									</div>
								</div>

								<div class="item n0">	
									<div class="detail"><div class="Minfo"><span class="name">강대훈</span></div></div>
									<div class="Mfield">
										<span class="Mfield_title">상담분야</span><br/>
										<span class="Mfield_detail">창업지원사업/BM.사업계획서/브랜드.디자인/교육.문화/6차산업/시장분석/마케팅전략/채널.입점.유통</span>
									</div>
								</div>
							</div>

						  </div>

						  <div id="tab2" class="tab_content">
							<h4>사무회계 서비스</h4>
						  </div>

						  <div id="tab3" class="tab_content">
							<h4>사회복지 서비스</h4>
						  </div>

						  <div id="tab4" class="tab_content">
							<h4>이미용서비스/청소/제조생산</h4>
						  </div>

						  <div id="tab5" class="tab_content">
							<h4>마케팅보분야(영업판매)</h4>
						  </div>

						  <div id="tab6" class="tab_content">
							<h4>창업분야</h4>
						  </div>
						</div>

						<script>
							// 탭 컨텐츠 숨기기
							$(".tab_content").hide();

							// 첫번째 탭콘텐츠 보이기
							$(".tab_container").each(function () {
							  $(this).children(".tabs li:first").addClass("active"); //Activate first tab
							  $(this).children(".tab_content").first().show();
							});
							//탭메뉴 클릭 이벤트
							$(".tabs li a").click(function () {
							  
							  $(this).parent().siblings("li").removeClass("active");
							  $(this).parent().addClass("active"); $(this).parent().parent().parent().parent().find(".tab_content").hide();
							  var activeTab = $(this).attr("rel");
							   $("#" + activeTab).fadeIn();
							});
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
    
	