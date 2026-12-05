<?
error_reporting(E_ALL); // 모든 에러 표시
ini_set("display_errors", 1); // 에러 나타내기

include_once('./_common.php');

define('_INDEX_', true);
if (!defined('_GNUBOARD_')) exit; // 개별 페이지 접근 불가
/*
if(defined('G5_THEME_PATH')) {
    require_once(G5_THEME_PATH.'/index.php');
    return;
}

if (G5_IS_MOBILE) {
    include_once(G5_MOBILE_PATH.'/index.php');
    return;
}
*/
//include_once(G5_PATH.'/head.php');
$db_con = $g5['connect_db'];
?>


<? include $_SERVER["DOCUMENT_ROOT"]."/include/comm.php"; ?>
<? include $_SERVER["DOCUMENT_ROOT"]."/include/header.php"; ?>
	 
<link rel="stylesheet" href="/css/2025/jquery.bxslider.css">
<script src="/js/2025/jquery.bxslider.min.js"></script>

<style>
.bx_bg {width:100%;height:400px;float:left;position: relative;}
.bxslider{margin-top:0px; transform: translate3d(-0px, 0px, 0px); }
.bxslider li {border:0px solid; width:100%; height:400px;cursor:pointer; margin:0px auto; /*border-radius:50px*/}
.bxslider li img {border:0px; margin:0 auto; display:block;}

.bx_bg2 {width:100%;height:300px;float:left;position: relative;}
.bxslider2{margin-top:0px; transform: translate3d(-0px, 0px, 0px); }
.bxslider2 li {border:0px solid; min-height:310px;cursor:pointer;border-radius:30px;  }
.bxslider2 li img {border:0px; margin:0 auto; display:block; width:100%}

.bx_bg2 .bx-wrapper .bx-pager{ display:none}
.bx-controls {width:1440px;height:85px;position:absolute;top:150px;left:50%;margin-left:-720px;}
.bx-controls-direction a {font-size:0;text-indent:-99999;}
.bx-default-pager {width:138px;height:14px;position:absolute;left:50%;margin-left:-69px;top:180px; z-index:9999;}
.bx-pager-item {width:14px;height:14px;margin-right:17px;float:left;}
.bx-pager-item:last-child {margin-right:0;}
.bx-pager-item a {width:14px;height:14px;border-radius:14px;display:block;font-size:0;text-indent:-99999;}
.bx-pager-link {background:#ccc;}
.active {background:#04d0eb;}

.box_wrap{width:100%; background:#f7f8fb}
.visual_wrap{}

.maincon_wrap{ width:100%; padding:5px 0 50px; background:#f7f8fb}
.maincon{width:1420px; margin:0 auto; overflow:hidden}
.sns_wrap{margin-top:15px}
.sns_wrap li{ float:left; width:49%; padding:2px 0.5%}
.sns_wrap li img{width:100%; height:100%}
.quick_wrap{}
.quick_wrap li{ float:left; width:25%}
.quick_wrap li img{width:100%}

.maincon_left{float:left; width:54%}
.maincon_left .main_notice{ width:745px; height:800px; padding:40px; margin:2px 20px 18px 00px; border:1px solid #ddd; border-radius:30px; box-shadow:10px 10px 10px #ddd}
.main_notice h3{ margin-bottom:50px}

/* 공지사항 */   
.main_notice {float:left; width:100%; height:248px;  border:1px solid #dddddd; } 
#noticeWrap {float:none; overflow:hidden; position:relative; width:100%; margin:0; padding:0;}
#noticeWrap h3  { width:100%; margin:0 0 50px 0; padding:0;}
#noticeWrap h3 a {float:left; padding:15px 0 2px 0; font-size:20px; margin:0; color:#222; font-family:'NotoKR-Medium'; font-weight:normal}
#noticeWrap .more a {position:absolute; top:0; right:15px;}
#noticeWrap ul {clear:both; margin:0; padding:0}
#noticeWrap ul li {float:left;  padding:0 0 15px 8px; width:100%; display: inline-block; margin:0 0 20px 0; background:url('/images/main/arr_gray02.png') left 12px no-repeat; height:30px; line-height:150%; /*border-bottom:1px dotted #333*/} 
#noticeWrap ul li a {color:#565656; font-size:15px}
#noticeWrap ul li span.date {text-align:right; display: inline-block; zoom:1; *display: inline; margin:0; padding:0; position:absolute; right:15px} 
#noticeWrap ul li span.date a {color:#7c7c7c; font-size:12px; font-family:'tahoma';} 



.maincon_right{ float:right; width:46%}
	.maincon_right .main_gallery{overflow:hidden; width:95%; margin:00px 20px 20px 00px; border:1px solid #ddd; border-radius:30px; box-shadow:10px 10px 10px #ddd}
	.main_gallery{ padding:40px}
	.main_gallery h3{ margin-bottom:10px}
	.main_gallery li{ float:left; margin:0 1px }

	#mainVisualWrap2{ width:95%; overflow:hidden; clear:both; margin:00px 20px 20px 00px; border:1px solid #ddd; border-radius:30px; box-shadow:10px 10px 10px #ddd}
	.bxslider2 #sl_1, .bxslider2 #sl_2,.bxslider2 #sl_3, .bxslider2 #sl_4, .bxslider2 #sl_5
	.bxslider2 #sl_6, .bxslider2 #sl_7,.bxslider2 #sl_8, .bxslider2 #sl_9, .bxslider2 #sl_10{background-size:cover}

.cus_wrap{  width:95%; border-radius:30px;box-shadow:10px 10px 10px #ddd; margin-bottom:17px}
.cus_wrap img{ width:100%; border-radius:30px;}
</style>

<section id="mainVisualWrap"></section>



<div class="maincon_wrap">
	<div class="maincon">
		<div class="con_wrap">
			<div class="quick_wrap">
			<ul>
				<li><a href="http://www.scwoman.kr/program/02.php"><img src="/images/main/2025/quick01.png" alt="전체프로그램" onmouseover="this.src='/images/main/2025/quick01_on.png'" onmouseout="this.src='/images/main/2025/quick01.png'"  alt="전체프로그램" ></a></li>
				<li><a href="http://www.scwoman.kr/guide/01.php"><img src="/images/main/2025/quick02.png" alt="여성새로일하기센터" onmouseover="this.src='/images/main/2025/quick02_on.png'" onmouseout="this.src='/images/main/2025/quick02.png'"></a></li>
				<li><a href="http://www.scwoman.kr/emp/02.php"><img src="/images/main/2025/quick03.png" alt="국민취업제도" onmouseover="this.src='/images/main/2025/quick03_on.png'" onmouseout="this.src='/images/main/2025/quick03.png'"></a></li>
				<li><a href="http://scwoman.kr/community/notice.php?bo_table=notice&&wr_id=413"><img src="/images/main/2025/quick04.png" alt="갤러리" onmouseover="this.src='/images/main/2025/quick04_on.png'" onmouseout="this.src='/images/main/2025/quick04.png'"></a></li>
			</ul>
		</div>

			<div class="maincon_wrap">
				<div class="maincon_left">					
					<!-- 공지사항 -->
					<div class="main_notice">
						<!-- 공지사항// -->
						<div id="noticeWrap">
							<h3>
								<a href="/community/notice.php"><img src="/images/main/2025/txt_notice.jpg" alt="notice" ></a> 
								<span class="more"></span>
							</h3>
							<ul style="padding-top: 10px;"> 	 
						
							<?

									$qry    = "SELECT wr_id, wr_num, wr_subject, wr_datetime FROM g5_write_notice WHERE wr_is_comment = '0' ORDER BY wr_id DESC LIMIT 10 ";
									$result = sql_query($qry);
									$total_record = mysqli_num_rows($result);
									while($row = sql_fetch_array($result)) {
										$idx        = $row['wr_id'];
										$brd_num    = $row['wr_num'];
										$my_subject = $row['wr_subject'];
										$my_subject = stripslashes($my_subject);
										$my_signdate = date("y.m.d", strtotime($row['wr_datetime']));
										$date_diff = time() - strtotime($row['wr_datetime']);
										$time_limit = 86400;

										if ($date_diff < $time_limit) {
										} else {
											$new_img = "";
										}

										$my_subject = htmlspecialchars($my_subject);
										//$my_subject = mb_strimwidth($my_subject, 0, 100, '...', 'UTF-8');
										$my_subject = cut_str($my_subject, 120);
								?>
														<li>
															<a href="/community/notice.php?bo_table=notice&&wr_id=<?=$idx?>"><?=$my_subject?></a>
															<span class="date"><?=$my_signdate?></span>
														</li>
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
						<!-- //공지사항 -->
						<div class="sns_wrap">
							<ul>												
								<li><a href="https://www.facebook.com/suncheonwoman/"  target="_blank"><img src="/images/main/2025/btn_03.jpg" alt="페이스북"></a></li>
								<li><a href="https://www.instagram.com/sywomanjob/"  target="_blank"><img src="/images/main/2025/btn_02.jpg" alt="인스타그램" ></a></li>
								<li><a href="https://www.youtube.com/@ywca679" target="_blank"><img src="/images/main/2025/btn_01.jpg" alt="유튜브"></a></li>
								<li><a href="https://pf.kakao.com/_xfxgBad"  target="_blank"><img src="/images/main/2025/btn_04.jpg" alt="카카오톡채널"  target="_blank"></a></li>
							</ul>
						</div>
					</div>
				</div>
			
					
				
				<div class="maincon_right">
					<div class="main_gallery">
						<h3><img src="/images/main/2025/txt_gallery.jpg" alt="gallery" ></h3>

						<?php
// G5 데이터 경로 및 썸네일 경로 설정
$data_path = G5_DATA_PATH . "/file/gd";
$thumb_path = G5_DATA_PATH . "/thumbs"; // 또는 필요에 따라 G5_DATA_URL 사용
$thumb_url = G5_DATA_URL . "/file/gd"; // 브라우저 출력용 URL 경로

// 테이블명을 g4에서 g5로 변경
$qry = " SELECT a.wr_id, a.wr_subject, a.wr_datetime, ";
$qry.= "(select bf_file from g5_board_file where g5_board_file.bo_table = 'gd' and g5_board_file.wr_id = a.wr_id and bf_no = 0 limit 1) as bf_file ";
$qry.= " FROM g5_write_gd AS a ";
$qry.= " WHERE a.wr_is_comment = 0 ";
$qry.= " ORDER BY a.wr_id DESC ";
$qry.= " LIMIT 3 ";
$res = sql_query($qry);

while ($row = sql_fetch_array($res)) {
    $wr_id      = $row['wr_id'];
    
    // G5는 bf_file 이름 그대로 저장되므로 경로 결합 방식 확인 필요
    // 이미지를 화면에 <img> 태그로 보여주려면 URL 경로($thumb_url)를 사용해야 합니다.
    $file       = $thumb_url .'/'. $row['bf_file']; 
    
    $my_subject = $row['wr_subject'];
    $my_subject = stripslashes($my_subject);
    $my_subject = htmlspecialchars($my_subject);
    $my_subject = cut_str($my_subject, 13);
?>
								<li>
								  <dl>
									<dd><a href="/community/gallery.php?bo_table=gd&wr_id=<?=$wr_id?>"><img src="<?=$file?>" width="175px" height="110px" border="0"></a>
									<br><a href="/community/gallery.php?bo_table=gd&wr_id=<?=$wr_id?>"><?=$my_subject?></a></dd>
								  </dl>
								</li>
						<?
							}
					?>
						</div>






						<div id="mainVisualWrap2"></div>
					<div class="cus_wrap"><img src="/images/main/2025/customer.png" alt="고객센터"/></div>
				</div>
			</div>
		</div>		
	</div>


</div>
	
	<style>
		.banner_wrap{ width:1400px; margin: auto}
		.banner_wrap p{ display:inline-block; float:left; text-align:center}
		.banner_wrap img{width:65%; }
		footer{height:350px; background:#23293c; overflow:hidden}
		.ft_box{width: 100%; margin:0 auto; }
		.footer_menu_w{width: 100%; border-bottom:1px solid #555}
		footer .footer_menu, footer address{ width: 1400px;}
		footer address{margin-top:70px; padding-left:20px; color:#999999; line-height:160%}
		.ft_logo{margin-bottom:20px}
	</style>
	<div class="banner_wrap">
		<p><a href="https://www.mogef.go.kr/" target="_blank"><img src="/images/main/2025/ft_banner01.png" alt="여성가족부"></a></p>
		<p><a href="https://www.moel.go.kr/index.do" target="_blank"><img src="/images/main/2025/ft_banner02.png" alt="고용노동부"></a></p>
		<p><a href="https://www.jeonnam.go.kr/" target="_blank"><img src="/images/main/2025/ft_banner03.png" alt="전라남도청"></a></p>
		<p><a href="https://www.suncheon.go.kr/kr/" target="_blank"><img src="/images/main/2025/ft_banner04.png" alt="순천시"></a></p>
		<p><a href="http://www.scywca.kr/" target="_blank"><img src="/images/main/2025/ft_banner05.png" alt="순천ywca"></a></p>
		<p><a href="https://www.vocation.or.kr/" target="_blank"><img src="/images/main/2025/ft_banner06.png" alt="한국여성인력개발센터연합"></a></p>
	</div>
 	<footer>
		<div class="ft_box">
			<div class="footer_menu_w">
				<div class="footer_menu">
					<ul>
						<li><a href="/introduce/04.php">기관소개</a></li>
						<li><a href="/introduce/privacy.php">개인정보처리방침</a></li>
						<li><a href="/introduce/05.php">오시는길</a></li>
					</ul>
				</div>
			</div>
			<address> 
				<div class="ft_logo"><img src="/images/main/2025/ft_logo.png" /></div>
				57957 전남 순천시 서문로 6, 순천YWCA 3층 (저전동194-1)   대표 : 김현미 개인정보책임자 : 김현미  사업자등록번호 : 690-82-00338<br/>
				TEL : 061)744-9704 FAX : 061)744-8706 E-MAIL : <a href="mailto:sywoman06@naver.com">sywoman06@naver.com</a> <br>
					 <strong class="copy">Copyright (c) 2008 순천여성인력개발센터. All rights reserved.</strong>
			</address>
		</div>
	</footer>
</div> 
<!-- 세로 배경 100% 만들기 -->
 
<script src="http://code.jquery.com/ui/1.10.3/jquery-ui.js"></script>
<script type="text/javascript">
		$(document).ready(function () {
			 var ch = $("#contents_in").height();
			 $(".snbWrap").css('height', ch);
			 jsBannerA();
		});

			function jsBannerA(){
				//jNotify("<center><span><img src='/img/loader.svg' style='margin-top:-1500px;filter:alpha(opacity=50);opacity:0.50;-moz-opacity:0.50;'></span></center>");
				var url = '_getBannerA';
				$.ajax({
					type:"post",
					dataType : 'html',
					url: url+'.php',
					async: false,
					success:function(result){
						//alert(result);
						//get_id("true_blog").innerHTML = result;
						if(result == ''){
							$('#mainVisualWrap').hide();
						}
						else{
							$('#mainVisualWrap').html(result);
							$('#mainVisualWrap').show();
							jsBannerB();
						}
					},
					error:function(e){
						console.log("error == "+ e.responseText);
						alert("error == "+ e.responseText);
					}
				});
			}

			function jsBannerB(){
				//jNotify("<center><span><img src='/img/loader.svg' style='margin-top:-1500px;filter:alpha(opacity=50);opacity:0.50;-moz-opacity:0.50;'></span></center>");
				var url = '_getBannerB';
				$.ajax({
					type:"post",
					dataType : 'html',
					url: url+'.php',
					async: false,
					success:function(result){
						//alert(result);
						//get_id("true_blog").innerHTML = result;
						if(result == ''){
							$('#mainVisualWrap2').hide();
						}
						else{
							$('#mainVisualWrap2').html(result);
							$('#mainVisualWrap2').show();
						}
					},
					error:function(e){
						console.log("error == "+ e.responseText);
						alert("error == "+ e.responseText);
					}
				});
			}

	</script>
</body>

</html>
