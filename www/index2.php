<?
	require "./lib/function.php";
	$g4_path = "./board";
	include_once("$g4_path/common.php");
?>
<? include $_SERVER["DOCUMENT_ROOT"]."/include/comm.php"; ?>
<? include $_SERVER["DOCUMENT_ROOT"]."/include/header.php"; ?>
	 
 
	 
	<section id="mainVisualWrap"> 
		<div id="mainVisuals">
			<div class="tit_mainVisual"><img src="/images/main/tit_mainVisual.png" /></div>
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
					<div data-u="slides" style="position:relative; width:877px; height:382px;  overflow:hidden;"> 
						<!-- 1 --><!-- <div style='display: none;'><img src="/images/main/mainVisual09.png" border=0></a></div> -->
						<!-- 2 --><div style='display: none;'><a href="/program/02.php"><img src="/images/main/mainVisual017.png" border=0></a></div>
						<!-- 3 --><div style='display: none;'><a href=# onclick="window.open('/pop_13.php','pop_13','scrollbars=yes,resizable=no,menubar=no,toolbar=no,location=no,width=830,height=900');return false"><img src="/images/main/mainVisual013.png" border=0></a></div>
						<!-- 4 --><div style='display: none;'><a href=# onclick="window.open('/pop_14.php','pop_14','scrollbars=no,resizable=no,menubar=no,toolbar=no,location=no,width=1078,height=742');return false"><img src="/images/main/mainVisual015.png" border=0></a></div>
						<!-- 5 --><div style='display: none;'><a href=# onclick="window.open('/pop_08.php','pop_08','scrollbars=yes,resizable=no,menubar=no,toolbar=no,location=no,width=830,height=900');return false"><img src="/images/main/mainVisual08.png" border=0></a></div> 
						<!-- 6 --><div style='display: none;'><a href=# onclick="window.open('/pop_09.php','pop_09','scrollbars=yes,resizable=no,menubar=no,toolbar=no,location=no,width=830,height=900');return false"><img src="/images/main/mainVisual033.png" border=0></a></div> 
						<!-- 7 --><div style='display: none;'><a href=# onclick="window.open('/pop_10.php','pop_10','scrollbars=yes,resizable=no,menubar=no,toolbar=no,location=no,width=830,height=900');return false"><img src="/images/main/mainVisual044.png" border=0></a></div> 
						<!-- 8 --><div style='display: none;'><a href="/program/online.php"><img src="/images/main/mainVisual035.png" border=0></a></div> 
						<!-- 9 --><!-- <div style='display: none;'><a href=# onclick="window.open('/동행.pdf','pop2','scrollbars=no,resizable=no,menubar=no,toolbar=no,location=no,width=800,height=800');return false"><img src="/images/main/mainVisual016.png" border=0></a></div>  -->
						<!-- <div style='display: none;'><a href="/guide/03.php"><img src="/images/main/mainVisual04.png" border=0></a></div> 
						<div style='display: none;'><a href=# onclick="window.open('/new.pdf','pop2','scrollbars=no,resizable=no,menubar=no,toolbar=no,location=no,width=800,height=800');return false"><img src="/images/main/mainVisual05.png" border=0></a></div> 
						<div style='display: none;'><img src="/images/main/mainVisual06.png" border=0></div>  -->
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
			</div>  

	 

			 <!-- 배너 롤링 -->
			<!-- <link rel="stylesheet" type="text/css" href="/css/jq.rolling.css"/> 
			<script language="javascript" src="/js/jq.rolling.js" type="text/javascript"></script> 
			<div id="roll_boxWrap">
				<div class="roll_box"> 
					<div id="rolling">
						<ul>				
							<li class="sp01" id="popup_open"><a href="#none"><img src="/images/main/btn01.png" /></a></li>			
							<li class="sp02"><a href="/guide/03.php" ><img src="/images/main/btn02.png"  /></a></li> 
							<li class="sp02" id="popup_open2"><a href="#none"><img src="/images/main/btn03.png"  /></a></li> 
							
							
						</ul>
					</div>	
					<ul class="pages"></ul>
				</div>
				<script>
					$("#rolling").rolling(299,382,{autoscroll:1, delay:4000});
				</script>
			</div> -->
		</div>
		

	</section> 

 
     
	<div id="main_container">  

		<!-- 공지사항 -->
		<div class="main_notice">
			<div id="noticeWrap">
				<h3><a href="/community/notice.php">공지사항</a> <span class="more"><a href="/community/notice.php"><img src="/images/main/btn_plus.png" /></a></span></h3> 
				<ul> 	 



<?
	$qry    = "SELECT wr_id, wr_num, wr_subject, wr_datetime FROM g4_write_notice WHERE wr_is_comment = '0' ORDER BY wr_id DESC LIMIT 5 ";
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






					<!--  <li><a href="">17년도 가을학기프로그램 교육생모집</a><span class="date"><a href="">08.17</a></span></li>
					<li><a href="">민간가정어린이집 취사부(급식보조인력) </a><span class="date"><a href="">08.17</a></span></li>
					<li><a href="">2017전남여성일자리박람회 자원봉사자모집!!</a><span class="date"><a href="">08.17</a></span></li>
					<li><a href="">(국비교육)2017년 여성가족부 경력단절여성 직업교육훈련</a><span class="date"><a href="">08.17</a></span></li>--> 

		
				</ul>
			</div>
		</div>
		<!-- 공지사항 끝 -->
 



		<div style="float:left; margin-right:12px;"><a href="/program/02.php"><img src="/images/main/btn_school.png" /></a></div>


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






		<div style="float:left; margin-right:12px;"><a href="/community/job.php"><img src="/images/main/btn_expo.png" /></a></div>
		<div style="float:left;"><a href=# onclick="window.open('/pop_12.php','pop_12','scrollbars=no,resizable=no,menubar=no,toolbar=no,location=no,width=895,height=405');return false"><img src="/images/main/btn_recruit.png" /></a></div> 
 

		<!-- 갤러리 -->		
		<div class="main_gallery">
			<div id="galleryWrap"> 
				<h3><a href="/community/gallery.php">갤러리</a> <span class="more"><a href="/community/gallery.php"><img src="/images/main/btn_plus.png" /></a></span></h3>   
				<ul> 
					
					
					
					
					
					

<?
	$qry = "SELECT wr_id, wr_subject, wr_datetime FROM g4_write_gd WHERE wr_is_comment = 0 AND wr_comment = 0  order by wr_id desc limit 3";
	
	$res = mysql_query($qry) or die(mysql_error());
	$total = mysql_num_rows($res);
	
	
	while($row = mysql_fetch_array($res, MYSQL_ASSOC)) {
		$idx  = $row['wr_id'];
		$qry1 = "SELECT bf_file FROM g4_board_file WHERE bo_table = 'gd' AND wr_id = '$idx' AND bf_no = '0' ";
	
	$subject = cut_str($rows['wr_subject'], 12);

		$res1 = mysql_query($qry1) or die(mysql_error());
		$row1 = $row = mysql_fetch_array($res1, MYSQL_ASSOC);
				$file = "/board/data/file/gd/".$row1['bf_file'];
				
		

	


?>
						<li align="center">
                          <ul>
                            <li><a href="/community/gallery.php?bo_table=gd&wr_id=<?=$idx?>">
							<img src="<?=$file?>" width="140px" height="130px" border="0"></a><span><?=$subject?></span></li>
							
                            </ul>
                          </li>
<?
$j++;
	}
?>
					
					
					
					
					
					
					
					
					
					
				<!-- 	<li><a href=""><img src="/images/main/test.jpg" width="140" height="130" /></a><span>순천여성인력개발...</span></li>	 
					<li><a href=""><img src="/images/main/test.jpg" width="140" height="130" /></a><span>순천여성인력개발...</span></li>	 
					<li><a href=""><img src="/images/main/test.jpg" width="140" height="130" /></a><span>순천여성인력개발...</span></li>
					
 -->
				</ul>  
			</div> 
		</div> 
		<!-- 갤러리 끝 -->

		<table class="bannerWrap">
		<tr>
			<td rowspan=2 style="width:323px;"><a href=# onclick="window.open('/online.pdf','pop2','scrollbars=no,resizable=no,menubar=no,toolbar=no,location=no,width=800,height=800');return false"><img src="/images/main/btn_online.png" /></a></td>
			<td style="vertical-align:top; height:126px;"><img src="/images/main/btn_bank.png" /></td>
		</tr>
		<tr>
			<td><img src="/images/main/btn_tel.png" /></td> 
		</tr>
		</table>  


	</div>	


	<section id="mainVisualWrap02"> 
		<script type="text/javascript" src="/js/jquery.als-1.7.min.js"></script>
		<script>
		$(document).ready(function() {	
			$(".partner_in").als({
				visible_items: 5,    //노출되는 개수
				scrolling_items: 1,       //넘어가는 개수
				orientation: "horizontal",
				circular: "yes",
				autoscroll: "yes",
				interval: 3000
			});
		});
		 </script>
 
		<div class="partner_in">
			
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
	</section> 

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