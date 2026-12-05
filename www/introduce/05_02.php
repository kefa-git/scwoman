 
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
		$mNum="01_07";
	?>
	<!-- lnb --> 
	<? include $_SERVER["DOCUMENT_ROOT"]."/include/lnb_introduce.php";  ?>  
		 
	<!-- lnb 끝 -->   





 
	
	<div class="contentArea">

	    <!-- tit_area -->
		<div class="tit_area">
			<p class="location"><img src="/images/comm/shome.gif"><a href="/" >HOME</a><img src="/images/comm/sarrow.gif"><a href=01.php class=here_link>센터소개</a><img src="/images/comm/sarrow.gif">오시는길</p>
			<h3 class="title">오시는길</h3>
		</div>
	 <!--//tit_area -->
	 

	 <!-- ###실제컨텐츠영역 -->
		<div class="contents_in">

			<div class="location_center">
				<h5 class="cont_tit2"><span>순천여성인력개발센터</span>로<br>찾아오시는 길을 자세히 안내해 드립니다.</h4>
				<div class="cont"> 
				주소 및 연락처를 확인하실 수 있습니다.</div> 

			</div>

			

			


			<!-- 탭관련 JS -->
			<script type="text/javascript">
				$(function() {
					  if ($.browser.msie && $.browser.version.substr(0,1)<7)
					  {
						$('li').has('ul').mouseover(function(){
							$(this).children('ul').show();
							}).mouseout(function(){
							$(this).children('ul').hide();
							})
					  }
					});        
			</script>
		
			<ul class="tab3 bg2">
				<li><a href="05.php">순천여성인력개발센터</a></li> 
				<li class="on">순천여성인력개발센터 조례사무소</li> 
			</ul>







			<style type="text/css"> 
				#map-canvas, #map_canvas { 
				  width : 100%; /* 구글 지도 넓이 */ 
				  height: 410px; /* 구글 지도 높이 */ 
				  font-size:12px; 

				} 

				/* 말풍선관련 css 시작 */ 
				.map_Heading {line-height:20px; font-size:14px; font-weight:bold; color:#333;} 
				.map_Content { font-size:11px;  color:#999; text-align:center; line-height:17px;} 

				@media print { 
				  html, body { 
					height: auto; 
				  } 
				  #map_canvas { 
					height: 340px; 
				  } 
				} 
				</style> 
			  <script src="https://maps.googleapis.com/maps/api/js?v=3.exp&sensor=false"></script> 
				<script> 
				function initialize() { 
				  /* 
				  http://maps.googleapis.com/maps/api/geocode/xml?sensor=true&address=서울시 구로구 구로동 851 
				  위의 링크에서 뒤에 주소를 적으면 x,y 값을 구할수 있습니다. 
				  <location> 
					<lat>37.4037838</lat>  이것이 Y_point 
					<lng>126.9731414</lng>  이것이 X-point 
				  </location> 
				  */
				   var Y_point        = 34.953572;    // lat 값 
				  var X_point        = 127.516820;  // lng 값 

				  var zoomLevel      = 16;  // 첫 로딩시 보일 지도의 확대 레벨 

				  var markerTitle    = "순천여성인력개발센터 조례사무소";  // 현재 위치 마커에 마우스를 올렸을때 나타나는 이름 
				  var markerMaxWidth = 350;  // 마커를 클릭했을때 나타나는 말풍선의 최대 크기 

				  // 말풍선 내용 
				  var contentString = 
				  '<div style="text-align:center">' + 
					'<div class="map_Heading">'+ 
					  '순천여성인력개발센터 조례사무소' + 
					'</div>'+ 
					'<div class="map_Content">'+ 
					  '전남 순천시 유동 1길 14'+ 
					'</div>'+ 
				  '</div>'; 

				  var myLatlng = new google.maps.LatLng(Y_point, X_point); 
				  var mapOptions = { 
					zoom: zoomLevel, 
					center: myLatlng, 
					mapTypeId: google.maps.MapTypeId.ROADMAP 
				  } 
				  var map = new google.maps.Map(document.getElementById('map_canvas'), mapOptions); 

				  var marker = new google.maps.Marker({ 
					position: myLatlng, 
					map: map, 
					draggable:true, 
					animation: google.maps.Animation.DROP, 
					title: markerTitle 
				  }); 

				  var infowindow = new google.maps.InfoWindow({ 
					content: contentString, 
					maxWidth: markerMaxWidth 
				  }); 
				  infowindow.open(map, marker); 

				  google.maps.event.addListener(marker, 'click', function() { 
					infowindow.open(map, marker); 
				  }); 

				} 

				google.maps.event.addDomListener(window, 'load', initialize); 
				</script> 
				<div id="map_canvas"></div>





				<script async defer
				src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBpchdnGmYHegPioIV-HqUARF0SeF2StKY&callback=initMap">
				</script>  


 

				<div class="map_txt">
					<table class="map_table">
					<tr>
						<th><img src="/images/introduce/location_img01.gif">주소</th>
						<td colspan=3>57950 전남 순천시 유동 1길 14, 박문각고시학원 1층/하나이비인후과 주차장 맞은편</td>
					</tr>
					<tr>
						<th><img src="/images/introduce/location_img02.gif">전화번호</th>
						<td>061-804-9706 </td> 
						<th><img src="/images/introduce/location_img03.gif">팩스</th>
						<td>061-723-9706</td>
					</tr>
					<tr>
						<th><img src="/images/introduce/location_img04.png">E-mail</th>
						<td colspan=3><a href="maiilto:sywoman@hanmail.net">sywoman@hanmail.net</a></td>
					</tr>


					


					</table>


					<div class="locationBtn"><a href="https://goo.gl/maps/8M4kg4Mhbw52" target="_blank"><img src="/images/introduce/detail_btn.gif" /></a></div>
				</div> 
			</div>


<div class="2floor_center">
				
				<div class="cont">
				<img src="/images/introduce/map_815.jpg" /><br><br><br>
				</div> 

			</div>




		
		</div>
	<!--//실제컨텐츠영역-->	 


	 </div> 
  </div> 
  <!--//Contents -->



<? include $_SERVER["DOCUMENT_ROOT"]."/include/footer.php"; ?>
    
	