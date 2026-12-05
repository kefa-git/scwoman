<?
	require "./lib/function.php";
	$g4_path = "./board";
	include_once("$g4_path/common.php");
?>
<? include $_SERVER["DOCUMENT_ROOT"]."/include/comm.php"; ?>
<? include $_SERVER["DOCUMENT_ROOT"]."/include/header.php"; ?>
	 
 

<script>
$(document).ready(function() {
    $('.visual_wrap').rolling({
		arrowBtn:true,
		rollingBtn:true,
		main:true,
		timer:5000
	});
});
</script>  
<style type="text/css">
 #pop{  width:500px; height:355px; color:#fff; position:absolute;  margin:0px 0 0 -570px; left:30%; text-align:center; z-index:9999; /*border:2px solid #000; */}
 #pop2{ width:300px; height:450px; color:#fff; position:absolute;  margin:0px 0 0 -310px; left:50%; text-align:center; z-index:9999; /*border:2px solid #000;*/ }
  #pop3{ width:370px; height:370px; color:#fff; position:absolute;  margin:20px 0 0 150px; left:50%; text-align:center; z-index:9999; /*border:2px solid #000;*/ }
</style>

	     
    <div id="pop">
	<a href="/guide/04_02_write.php"><img src="images/pop/pop_2024.jpg" alt="" border="0" usemap="#poplink3" /></a>
	<map name="poplink3">
	<area shape="rect" coords="210,268,321,320" href="#" target="_self" style="outline:none;">
	<area shape="rect" coords="289,326,644,637" href="#" OnClick="pop.style.visibility='hidden'" style="cursor:hand;">
	</map>
	</div>

<!-- 
	 <div id="pop2">
	<a href="http://scwoman.kr/community/notice.php?bo_table=notice&&wr_id=416"><img src="images/pop/oct_300_2.jpg" alt="" border="0" usemap="#poplink4" /></a>
	<map name="poplink4">
	<area shape="rect" coords="210,268,321,480" href="#" target="_self" style="outline:none;">
	<area shape="rect" coords="289,326,644,637" href="#" OnClick="pop2.style.visibility='hidden'" style="cursor:hand;">
	</map>
	</div>
 -->


	 
	<section id="mainVisualWrap"> 
		<div id="mainVisuals">
			<!-- <div class="tit_mainVisual"><img src="/images/main/tit_mainVisual_2020.png" /></div> -->
			<div id="mainVisual">

				<script type="text/javascript" src="/js/jssor.slider.min.js"></script>
				<script>
				jssor_1_slider_init = function() {
				    
				    var jssor_1_SlideshowTransitions = [
				     {$Duration:1200,$Delay:40,$Cols:10,$Rows:4,$Formation:$JssorSlideshowFormations$.$FormationStraightStairs,$Assembly:2050,$Opacity:2}
				    ];
				    
				    var jssor_1_options = {
				      $AutoPlay: true,
				      $SlideshowOptions: {
					$Class: $JssorSlideshowRunner$,
					$Transitions: jssor_1_SlideshowTransitions,
					$TransitionsOrder: 1
				      },
				      $ArrowNavigatorOptions: {
					$Class: $JssorArrowNavigator$
				      },
				      $BulletNavigatorOptions: {
					$Class: $JssorBulletNavigator$
				      }
				    };
				    
				    var jssor_1_slider = new $JssorSlider$("jssor_1", jssor_1_options);
				    
				    //responsive code begin
				    //you can remove responsive code if you don't want the slider scales while window resizes
				    /*function ScaleSlider() {
					var refSize = jssor_1_slider.$Elmt.parentNode.clientWidth;
					if (refSize) {
					    refSize = Math.min(refSize, 1024);
					    jssor_1_slider.$ScaleWidth(refSize);
					}
					else {
					    window.setTimeout(ScaleSlider, 30);
					}
				    }*/
				    ScaleSlider();
				    $Jssor$.$AddEvent(window, "load", ScaleSlider);
				    //$Jssor$.$AddEvent(window, "resize", $Jssor$.$WindowResizeFilter(window, ScaleSlider));
				    $Jssor$.$AddEvent(window, "orientationchange", ScaleSlider);
				    //responsive code end
				};
				</script>

				<div id="jssor_1" >
					<div data-u="slides" style="position:relative; width:725px; height:350px;  overflow:hidden;"> 
						<!--  제일첫번째것 숨김-->
						
						   
 <div style='display: none;'><a href="http://scwoman.kr/community/notice.php?bo_table=notice&&wr_id=393"><img src="/images/main/visual2401.jpg" border=0></a></div>
						

						 <!-- 22  
 <div style='display: none;'><a href=# onclick="window.open('/789.jpg','pop2','scrollbars=no,resizable=no,menubar=no,toolbar=no,location=no,width=794,height=1123');return false"><img src="/images/main/visual2401.jpg" border=0></a></div>-->



						<div style='display: none;'><a href="http://www.scwoman.kr/guide/04_02_write.php" ><img src="/images/main/visual20041.jpg" border=0></a></div>

                        <!-- 1 target="_blank" --><!-- <div style='display: none;'><img src="/images/main/mainVisual09.png" border=0></a></div> -->




						<!-- 2 --><div style='display: none;'><a href="/program/02.php"><img src="/images/main/visual08.jpg" border=0></a></div>


						
						
						<div style='display: none;'><a href="/emp/01.php"><img src="/images/main/visual20045.jpg" border=0></a></div>


						<!-- 4 --><div style='display: none;'><a href=# onclick="window.open('/kookmin.jpg','pop_14','scrollbars=no,resizable=no,menubar=no,toolbar=no,location=no,width=1078,height=742');return false"><img src="/images/main/visual20042.jpg" border=0></a></div>
						<!-- 5 --><div style='display: none;'><a href=# onclick="window.open('/pop_08.php','pop_08','scrollbars=yes,resizable=no,menubar=no,toolbar=no,location=no,width=830,height=900');return false"><img src="/images/main/visual04.jpg" border=0></a></div> 
						<!-- 6 --><div style='display: none;'><a href="/guide/02.php"><img src="/images/main/visual20043.jpg" border=0></a></div> 

						<!-- 9  <div style='display: none;'> <a href="/program/online.php"> <img src="/images/main/visual07_1.jpg" border=0></a> </div> 
						 -->
						<!-- <div style='display: none;'><a href="/guide/03.php"><img src="/images/main/mainVisual04.png" border=0></a></div> <!--  -->
						  <div style='display: none;'><a href=# onclick="window.open('/new7.jpg','pop2','scrollbars=no,resizable=no,menubar=no,toolbar=no,location=no,width=798,height=1120');return false"><img src="/images/main/visual07_1.jpg" border=0></a></div> 
						<!--<div style='display: none;'><img src="/images/main/mainVisual06.png" border=0></div>  -->
					</div>
					<!-- Bullet Navigator -->
					<div data-u="navigator" class="jssorb05" data-autocenter="1">
						<!-- bullet navigator item prototype -->
						<div data-u="prototype"></div>
					</div>
				</div>
				<div class="mainVisual_btn">
					<script>
						jssor_1_slider_init();
					</script> 
				</div>





				 <img src="/images/main/sample.png" />
			</div>  
			<div style="float:left;">
		
			<table class="tbl_bn">
			<tr>

			<td class="wd187"><a href=# onclick="window.open('/job_202305.pdf','pop_16','scrollbars=yes,resizable=no,menubar=no,toolbar=no,location=no,width=1050,height=1503');return false"><img src="/images/main/btn_expo_2020.png" /></a></td>

				<!--  <td><a href="/community/job_01.php"><img src="/images/main/btn_expo_2020.png" /></a></td>-->



                <td class="wd187">
				<a href="/emp/02.php"><img src="/images/main/btn_package_2020.png" /></a>
				
				
				</td>
				
			</tr> 
			<tr>
				<td class="wd187">
				
				<a href="http://scwoman.kr/community/notice.php?bo_table=notice&&wr_id=413"><img src="/images/main/btn_school_2024_1.png" /></a>

				<!--  <a href=# onclick="window.open('/school_2024_1.pdf','pop_16','scrollbars=yes,resizable=no,menubar=no,toolbar=no,location=no,width=1050,height=3400');return false"><img src="/images/main/btn_school_2024_1.png" /></a>-->
				
				
				
				</td>


                <td  >  <a href="/guide/04_02.php"><img src="/images/main/mento.png" /></a> </td>	
				

			</tr>
            </table>  


		</div>  
 
		</div>	

	</section> 

 
     
	<div id="main_container"> 
		<table class="containerWrap">
		<tr>
			<td class="wd732" rowspan="2">
				<!-- 카카오플러스 -->		
				<div class="main_gallery">
					<div class="box_wrap">
						<div class="main_box"><iframe width="100%" height="138" src="https://www.youtube.com/embed/qe4K6pFUY7o" title="교육지원서비스" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe></div>
						<div class="main_box"><iframe width="100%" height="138"src="https://www.youtube.com/embed/mm1XMJ22dPA" title="취업지원팀(순천여성새로일하기센터)" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe></div>
						<div class="main_box"><iframe width="100%" height="138" src="https://www.youtube.com/embed/0iaOV49cijY" title="국민취업지원제도 홍보 영상" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe></div>
						<div class="main_box"><iframe width="100%" height="138" src="https://www.youtube.com/embed/Iu0aLQhlXik" title="시니어인턴십" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe></div>
					</div>



<!-- 
					<div class="box_wrap">
						<div class="main_box"><iframe width="100%" height="138" src="https://www.youtube.com/shorts/qe4K6pFUY7o" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe></div>
						<div class="main_box"><iframe width="100%" height="138" src="https://youtu.be/hHvaT79QDBs" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe></div>
						<div class="main_box"><iframe width="100%" height="138" src="https://youtu.be/0iaOV49cijY?si=0CF5bZd4f3NImTO5" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe></div>
						<div class="main_box"><iframe width="100%" height="138" src="https://youtube.com/shorts/Iu0aLQhlXik?feature=share" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe></div>
					</div>
 -->


					
					
					<div style="padding:0 0 12px 0;"><img src="/images/main/bn_guide.png" /></div>
					
					<!-- <div style="float:left;"><a href=# onclick="window.open('/pop_12.php','pop_12','scrollbars=no,resizable=no,menubar=no,toolbar=no,location=no,width=895,height=405');return false"><img src="/images/main/btn_cacao.png" /></a></div>   -->
					<div class="btn_wrap">
						<!-- <a href="/"><img src="/images/main/btn_01.jpg" alt="블로그"/></a> -->
						<a href="https://www.instagram.com/sywomanjob/"  target="_blank" ><img src="/images/main/btn_02.jpg" alt="인스타그램"/></a>
						<a href="https://www.facebook.com/suncheonwoman/"  target="_blank"><img src="/images/main/btn_03.jpg" alt="페이스북"/></a>
						<a href="http://pf.kakao.com/_xfxgBad"  target="_blank"><img src="/images/main/btn_04.jpg" alt="카카오채널"/></a>
					</div>  
				</div>  

			
			</td>
			<td class="wd367">
			
				<!-- 공지사항 -->
				<div class="main_notice">
					<div id="noticeWrap">
						<h3><a href="/community/notice.php">공지사항</a> <span class="more"><a href="/community/notice.php"><img src="/images/main/btn_plus.png" /></a></span></h3> 
						<ul> 	 



		<?
			$qry    = "SELECT wr_id, wr_num, wr_subject, wr_datetime FROM g4_write_notice WHERE wr_is_comment = '0' ORDER BY wr_id DESC LIMIT 7 ";
			$result = mysql_query($qry) or die(mysql_error());
			$total_record = mysql_num_rows($result);
			while($row = mysql_fetch_array($result, MYSQL_ASSOC)) {
				$idx        = $row[wr_id];
				$brd_num    = $row[wr_num];
				$my_subject = $row[wr_subject];
				$my_subject = stripslashes($my_subject);

				$my_signdate = date("y.m.d", strtotime($row[wr_datetime]));

				$date_diff = time() - strtotime($row[wr_datetime]);
				$time_limit = 86400;

				if ($date_diff < $time_limit) {
					//$new_img = "<img src='img/ic_new.gif' border=0> ";
				} else {
					$new_img = "";
				}

				##### 원칙상 제목에는 HTML 태그를 허용하지 않는다.
				$my_subject = htmlspecialchars($my_subject);
				//$my_subject = mb_strimwidth($my_subject, 0, 50, '...', 'UTF-8');
				$my_subject = cut_str($my_subject, 45);
		?>
			    <li><span class="date"><?=$my_signdate?></span><a href="/community/notice.php?bo_table=notice&&wr_id=<?=$idx?>"><?=$my_subject?></a></li>
		<?
			}
			if ($total_record == 0) {
		?>
					<li>등록된 글이 없습니다.</li>
		<?
			}
		?>          


		 

				
						</ul>
					</div>
				</div>
				<!-- 공지사항 끝 -->	

				<!-- 배너// -->
				<script type="text/javascript" src="/js/jquery.als-1.7.min.js"></script>
				<script>
				$(document).ready(function() {	
					$(".partner_in").als({
						visible_items: 1,    //노출되는 개수
						scrolling_items: 1,       //넘어가는 개수
						orientation: "horizontal",
						circular: "yes",
						autoscroll: "yes",
						interval: 3000
					});
				});
				 </script>
		 
				<div class="partner_in" id="mainVisualWrap02">
					
					<h3>협력기관<br>바로가기</h3>   
					<span class="als-prev"><img src="/images/main/btn_prev.png" alt="prev" title="previous" /></span>
					<span class="als-next"><img src="/images/main/btn_next.png" alt="next" title="next" /></span>
					<div class="als-viewport">
						<ul class="als-wrapper client">

							<li class="als-item"><a href="http://www.suncheon.go.kr" target="_blank"><img src="/images/main/banner01.png"></a></li> 
							<li class="als-item"><a href="http://www.jeonnam.go.kr/" target="_blank"><img src="/images/main/banner02.png"></a></li> 
							<li class="als-item"><a href="http://www.scywca.kr/" target="_blank"><img src="/images/main/banner03.png"></a></li> 
							<li class="als-item"><a href="http://www.scrw.or.kr/" target="_blank"><img src="/images/main/banner04.png"></a></li>  
							<li class="als-item"><a href="http://www.work.go.kr/" target="_blank"><img src="/images/main/banner05.png"></a></li>  
							<li class="als-item"><a href="http://www.hrdkorea.or.kr/" target="_blank"><img src="/images/main/banner06.png"></a></li>  
						</ul>
					</div>
				</div> 
				<!-- //배너 -->
			</td>
		</tr>
		</table>


		
		



		
 

		<script> 
 $(document).ready(function(){ 
 $("#popup_open").click(function(){ 
 $("#popup_wrap").css("display", "block");  
 }); 
 }); 
</script>

<script> 
$(document).ready(function(){ 
$("#popup_open").click(function(){ 
$("#popup_wrap").css("display", "block");  
}); 
$("#popup_close").click(function(){ 
$("#popup_wrap").css("display", "none");  
}); 
}); 
</script> 



<script> 
 $(document).ready(function(){ 
 $("#popup_open3").click(function(){ 
 $("#popup_wrap3").css("display", "block");  
 }); 
 }); 
</script>

<script> 
$(document).ready(function(){ 
$("#popup_open3").click(function(){ 
$("#popup_wrap3").css("display", "block");  
}); 
$("#popup_close3").click(function(){ 
$("#popup_wrap3").css("display", "none");  
}); 
}); 
</script> 





<script> 
 $(document).ready(function(){ 
 $("#popup_open2").click(function(){ 
 $("#popup_wrap2").css("display", "block"); 
 $("#mask").css("display", "block"); 
 }); 
 }); 
</script>

<script> 
$(document).ready(function(){ 
$("#popup_open2").click(function(){ 
$("#popup_wrap2").css("display", "block");  
}); 
$("#popup_close2").click(function(){ 
$("#popup_wrap2").css("display", "none");  
}); 
}); 
</script> 


<div id="popup_wrap"> 
 <div class="popup-cont01"><img src="/images/main/gongi3.jpg" /><button id="popup_close"><img src="/images/main/btn_close.png" /></button> 
  </div> 
</div>  

<div id="popup_wrap3"> 
 <div class="popup-cont03"><img src="/images/main/gongi3.jpg" /><button id="popup_close3"><img src="/images/main/btn_close.png" /></button> 
  </div> 
</div>  

<div id="popup_wrap2"> 
 <div class="popup-cont02"><img src="/images/main/gongi2.jpg" /><button id="popup_close2"><img src="/images/main/btn_close.png" /></button> 
  </div> 
</div>  




		
		



		

	</div>	


	<? include $_SERVER["DOCUMENT_ROOT"]."/include/footer.php"; ?>
    
 
    
<!-- 레이어팝업 --> 
<!-- <div id="popp27">
	<div class="cont"><img src="/images/main/pop01.jpg" /></div>
	<div class="close">
		<form method="post" action="" name="pop_form"> 
		<span id="check"><input type="checkbox" value="checkbox" name="chkbox" id="chkday"/><label for="chkday"> 오늘 하루동안 보지 않기</label></span>
		<span id="close">닫기</span>
		</form>
	</div>
</div>  -->

<style type="text/css"> 
#popp27 { position: absolute; width:426px; height:673px; position: absolute; top:40%; left:50%; margin-top:-250px; margin-left:-400px; background:#fff; z-index:15000; border:1px solid #222}
#popp27 .cont {width:426px; height:643px;}
#popp27 .close {width:416px; height:30px; background:#f3f3f3; line-height:30px; padding-left:10px; font-size:13px;}
#popp27 .close #close {float:right; margin-right:10px; cursor:pointer;}
</style>

<script>
function getCookie(cname) {
    var name = cname + "=";
    var ca = document.cookie.split(';');
    for(var i=0; i<ca.length; i++) {
        var c = ca[i];
        while (c.charAt(0)==' ') c = c.substring(1);
        if (c.indexOf(name) != -1) return c.substring(name.length,c.length);
    }
    return "";
} 
function setCookie(cname, cvalue, exdays) {
    var d = new Date();
    d.setTime(d.getTime() + (exdays*24*60*60*1000));
    var expires = "expires="+d.toUTCString();
    document.cookie = cname + "=" + cvalue + "; " + expires;
} 
</script>
<script>
function couponClose(){
    if($("input[name='chkbox']").is(":checked") ==true){
        setCookie("close","Y",1);
    }
    $("#popp27").hide(); 
}
$(document).ready(function(){
    cookiedata = document.cookie;
    if(cookiedata.indexOf("close=Y")<0){
        $("#popp27").show(); 
    }else{
        $("#popp27").hide(); 
    }
    $("#close").click(function(){
        couponClose();
    });
});
</script> 
<!-- 레이어팝업 끝 --> 