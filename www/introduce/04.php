 
<? include $_SERVER["DOCUMENT_ROOT"]."/include/comm.php"; ?>
<? include $_SERVER["DOCUMENT_ROOT"]."/include/header.php"; ?>
	 

	 <!-- Visual -->
	<!-- <div id="visual" class="subtop_introduce">  -->
	<!-- </div>  -->
	<!--//Visual -->




<!-- Contents -->
<div id="contents">

    <? 
		$stNum="01"; 
		$mNum="01_06";
	?>
	<!-- lnb --> 
	<? include $_SERVER["DOCUMENT_ROOT"]."/include/lnb_introduce.php";  ?>  
		 
	<!-- lnb 끝 -->   





 
	
	<div class="contentArea">

		<!-- tit_area -->
		<div class="tit_area">
			<p class="location"><img src="/images/comm/shome.gif"><a href="/" >HOME</a><img src="/images/comm/sarrow.gif"><a href="01.php" class="here_link">센터소개</a><img src="/images/comm/sarrow.gif">시설안내</p>
			<h3 class="title">시설안내</h3>
		</div>
		<!--//tit_area -->
	 

		<!-- ###실제컨텐츠영역 -->
		<div class="contents_in">

			<div class="floor_center">
				<h5 class="cont_tit"><span> 각 층별 시설안내</span>입니다.</h4>
				<div class="cont">
				<img src="/images/introduce/img05.png" />
				</div> 

			</div>


			<h4>각 층별 사진 자세히보기</h4>


			 
			 <!-- 갤러리 스트립트 -->
			 <link rel="stylesheet" type="text/css" href="/css/gallery.css" />

			<script type="text/javascript" src="/js/jquery-1.2.6.min.js"></script>
			<script type="text/javascript" src="/js/jquery-easing-1.3.pack.js"></script>
			<script type="text/javascript" src="/js/jquery-easing-compatibility.1.2.pack.js"></script>
			<script type="text/javascript" src="/js/coda-slider.1.1.1.pack.js"></script>
			
			<script type="text/javascript">
			
				var theInt = null;
				var $crosslink, $navthumb;
				var curclicked = 0;
				
				theInterval = function(cur){
					clearInterval(theInt);
					
					if( typeof cur != 'undefined' )
						curclicked = cur;
					
					$crosslink.removeClass("active-thumb");
					$navthumb.eq(curclicked).parent().addClass("active-thumb");
						$(".stripNav ul li a").eq(curclicked).trigger('click');
					
					theInt = setInterval(function(){
						$crosslink.removeClass("active-thumb");
						$navthumb.eq(curclicked).parent().addClass("active-thumb");
						$(".stripNav ul li a").eq(curclicked).trigger('click');
						curclicked++;
						if( 14 == curclicked )
							curclicked = 0;
						
					}, 3000);
				};
				
				$(function(){
					
					$("#main-photo-slider").codaSlider();
					
					$navthumb = $(".nav-thumb");
					$crosslink = $(".cross-link");
					
					$navthumb
					.click(function() {
						var $this = $(this);
						theInterval($this.parent().attr('href').slice(1) - 1);
						return false;
					});
					
					theInterval();
				});
			</script>


			<div id="page-wrap"> 
				<div class="slider-wrap">
					<div id="main-photo-slider" class="csw">
						<div class="panelContainer">

							<div class="panel" title="Panel 1">
								<div class="wrapper"><!-- 순천YWCA 여성인력개발센터 전면입구 -->
									<img src="/images/introduce/gallery01.png" alt="temp" width="620px" height="468px"/>
									<div class="photo-meta-data">
										 
										<span> </span>
									</div>
								</div>
							</div>
							<div class="panel" title="Panel 2">
								<div class="wrapper"><!--  1층 마당넓은집(식당) -->
									<img src="/images/introduce/gallery02.png" alt="temp"  width="620px" height="468px"/>
									<div class="photo-meta-data"> 
										<span> </span>
									</div>
								</div>
							</div>
							<div class="panel" title="Panel 3">
								<div class="wrapper"><!-- 1층 일자리사업지원팀  -->
									<img src="/images/introduce/gallery03.png" alt="temp" width="620px" height="468px" />
									<div class="photo-meta-data"> 
										<span> </span>
									</div>
								</div>
							</div>	
							<div class="panel" title="Panel 4">
								<div class="wrapper"><!-- 2층 담쟁이실 -->
									<img src="/images/introduce/gallery04.png" alt="temp"  width="620px" height="468px"/>
									<div class="photo-meta-data"> 
										<span> </span>
									</div>
								</div>
							</div>	
							<div class="panel" title="Panel 5">
								<div class="wrapper"><!-- 3층 한나의 방  -->
									<img src="/images/introduce/gallery05.png" alt="temp"  width="620px" height="468px"/>
									<div class="photo-meta-data"> 
										<span> </span>
									</div>
								</div>
							</div>	
							<div class="panel" title="Panel 6">
								<div class="wrapper"><!-- 3층사무실 -->
									<img src="/images/introduce/gallery06.png" alt="temp" width="620px" height="468px" />
									<div class="photo-meta-data"> 
										<span> </span>
									</div>
								</div>
							</div>
							<div class="panel" title="Panel 7">
								<div class="wrapper"><!-- 3층 정보화실 -->
									<img src="/images/introduce/gallery07.png" alt="temp"  width="620px" height="468px"/>
									<div class="photo-meta-data"> 
										<span> </span>
									</div>
								</div>
							</div>	
							<div class="panel" title="Panel 8">
								<div class="wrapper"><!-- 3층 강사휴게및상담실 -->
									<img src="/images/introduce/gallery08.png" alt="temp"  width="620px" height="468px"/>
									<div class="photo-meta-data"> 
										<span> </span>
									</div>
								</div>
							</div>	
							<div class="panel" title="Panel 9">
								<div class="wrapper"><!-- 4층 등대실  -->
									<img src="/images/introduce/gallery09.png" alt="temp"  width="620px" height="468px"/>
									<div class="photo-meta-data"> 
										<span> </span>
									</div>
								</div>
							</div>	
							<div class="panel" title="Panel 10">
								<div class="wrapper"><!-- 4층조리실 -->
									<img src="/images/introduce/gallery10.png" alt="temp"  width="620px" height="468px"/>
									<div class="photo-meta-data"> 
										<span> </span>
									</div>
								</div>
							</div>
							<div class="panel" title="Panel 11">
								<div class="wrapper"><!-- 5층 요양보호사 교육원 -->
									<img src="/images/introduce/gallery11.png" alt="temp"  width="620px" height="468px"/>
									<div class="photo-meta-data"> 
										<span> </span>
									</div>
								</div>
							</div>	
							<div class="panel" title="Panel 12">
								<div class="wrapper"><!-- 양재실습실 -->
									<img src="/images/introduce/gallery12.png" alt="temp"  width="620px" height="468px"/>
									<div class="photo-meta-data"> 
										<span> </span>
									</div>
								</div>
							</div>
							<div class="panel" title="Panel 13">
								<div class="wrapper"><!-- 집단상담 2실 -->
									<img src="/images/introduce/gallery13.png" alt="temp"  width="620px" height="468px"/>
									<div class="photo-meta-data"> 
										<span> </span>
									</div>
								</div>
							</div>	
							<div class="panel" title="Panel 14">
								<div class="wrapper"><!-- 집단상담 1실 -->
									<img src="/images/introduce/gallery14.png" alt="temp"  width="620px" height="468px"/>
									<div class="photo-meta-data"> 
										<span> </span>
									</div>
								</div>
							</div>	

							<div class="panel" title="Panel 15">
								<div class="wrapper"><!-- 사무실(내부) -->
									<img src="/images/introduce/gallery15.png" alt="temp"  width="620px" height="468px"/>
									<div class="photo-meta-data"> 
										<span> </span>
									</div>
								</div>
							</div>	

							<div class="panel" title="Panel 16">
								<div class="wrapper"><!-- 상담실 -->
									<img src="/images/introduce/gallery16.png" alt="temp"  width="620px" height="468px"/>
									<div class="photo-meta-data"> 
										<span> </span>
									</div>
								</div>
							</div>
							
							



						</div>			
					</div>


					<div class="thumbWrap">
						<a href="#1" class="cross-link active-thumb"><img src="/images/introduce/1thumb.png" class="nav-thumb" alt="temp-thumb" /></a>
						<div id="movers-row">
							<div><a href="#2" class="cross-link"><img src="/images/introduce/2thumb.png" class="nav-thumb" alt="temp-thumb" /></a></div>
							<div><a href="#3" class="cross-link"><img src="/images/introduce/3thumb.png" class="nav-thumb" alt="temp-thumb" /></a></div>
							<div><a href="#4" class="cross-link"><img src="/images/introduce/4thumb.png" class="nav-thumb" alt="temp-thumb" /></a></div>
							<div><a href="#5" class="cross-link"><img src="/images/introduce/5thumb.png" class="nav-thumb" alt="temp-thumb" /></a></div>
							<div><a href="#6" class="cross-link"><img src="/images/introduce/6thumb.png" class="nav-thumb" alt="temp-thumb" /></a></div>
						</div>
					</div>
						
					<div class="thumbWrap">
							<a href="#7" class="cross-link"><img src="/images/introduce/7thumb.png" class="nav-thumb" alt="temp-thumb" /></a>
						<div id="movers-row2">
							<div><a href="#8" class="cross-link"><img src="/images/introduce/8thumb.png" class="nav-thumb" alt="temp-thumb" /></a></div>
							<div><a href="#9" class="cross-link"><img src="/images/introduce/9thumb.png" class="nav-thumb" alt="temp-thumb" /></a></div>
							<div><a href="#10" class="cross-link"><img src="/images/introduce/10thumb.png" class="nav-thumb" alt="temp-thumb" /></a></div>
							<div><a href="#11" class="cross-link"><img src="/images/introduce/11thumb.png" class="nav-thumb" alt="temp-thumb" /></a></div>
							<div><a href="#12" class="cross-link"><img src="/images/introduce/12thumb.png" class="nav-thumb" alt="temp-thumb" /></a></div>
						</div>
					</div>

					<div class="thumbWrap">
						<a href="#13" class="cross-link active-thumb"><img src="/images/introduce/13thumb.png" class="nav-thumb" alt="temp-thumb" /></a>
						<div id="movers-row">
							<div><a href="#14" class="cross-link"><img src="/images/introduce/14thumb.png" class="nav-thumb" alt="temp-thumb" /></a></div>
							<div><a href="#15" class="cross-link"><img src="/images/introduce/15thumb.png" class="nav-thumb" alt="temp-thumb" /></a></div>
							<div><a href="#16" class="cross-link"><img src="/images/introduce/16thumb.png" class="nav-thumb" alt="temp-thumb" /></a></div>
							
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
    
	