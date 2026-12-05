<?php
include_once(G5_PATH.'/head.sub.php');
?>

<div id="wrapper">

<script>
function bookmarksite(title,url) { 
   if (window.sidebar){ // firefox 
   window.sidebar.addPanel(title, url, ""); 
   }   
   else if (navigator.appName == 'Netscape' && navigator.userAgent.search('Trident') != -1) { 
  alert("Ctrl+D키를 누르시면 즐겨찾기에 추가하실 수 있습니다.");
   }  

   else if(document.all) // ie 
   window.external.AddFavorite(url, title); 
   else{
    //alert("Please click OK, then press <Ctrl-D> to bookmark this page.");
    alert("CTRL+D 또는 Command+D를 눌러 즐겨찾기에 추가해주세요.");
    }
 } 
</script> 


	

	<!-- HEADER -->
	<header id="header"> 
	
	

		<div class="bg" style="display: none;"></div>

		<div class="header_in">
		<?php
    if(defined('_INDEX_')) { // index에서만 실행
        include G5_BBS_PATH.'/newwin.inc.php'; // 팝업레이어
    }
    ?>
		
			<div class="gnbUtil">
			

				<ul>
					<li><a href="/index.php">홈</a></li> 
					<li><a href="/introduce/05.php">오시는길</a></li>
					<li><a href="javascript:bookmarksite(document.title, document.location.href);">즐겨찾기</a></li>
					<li><a href="/introduce/sitemap.php">사이트맵</a></li>
				</ul>
			</div>  

			
   

			<h1><a href="/index.php" title="메인으로 이동" ><img src="/images/comm/logo.gif"  alt="순천여성인력개발센터" /></a></h1> 


			<div id="menu">
				<ul id="gnb">
					<li class="sub1">
						<a href="/program/01.php">교육안내</a>
						<ul>
							<li><a href="/program/01.php">수강안내 및 환불규정</a></li>
							<li><a href="/program/02.php">프로그램 온라인 신청</a></li>
							<li><a href="/program/03.php">국비지원프로그램</a></li>
							<li><a href="/program/06.php">요양보호사교육원</a></li>
							<li><a href="/program/08_02.php">아이돌보미양성교육원</a></li> 
							<!-- <li><a href="/community/request.php">프로그램 제안</a></li>	-->						
						</ul>
					</li>
					<li class="sub2">
						<a href="/guide/01.php">여성새로일하기센터</a>
						<ul>
							<li><a href="/guide/01.php">새로일하기센터</a></li>
							<li><a href="/guide/02.php">집단상담 프로그램</a></li>
							<li><a href="/community/job_01.php">구인정보(일자리정보)</a></li>
							 <li><a href="/guide/04.php">온라인 취·창업 멘토링 프로그램   </a></li> 
						</ul>
					</li>
					<li class="sub3">
						<a href="/emp/01.php">고용서비스</a>
						<ul>
							<li><a href="/emp/01.php">일자리지원사업</a></li>
							<li><a href="/emp/02.php">국민취업지원제도</a></li>
						</ul>
						</li>
					<li class="sub4">
						<a href="/community/notice.php">커뮤니티</a>
						<ul>
							<li><a href="/community/notice.php">공지사항</a></li>
							<li><a href="/community/board.php">보도자료</a></li>
							<li><a href="/community/gallery.php">갤러리</a></li> 
							<li><a href="/community/data.php">자료실</a></li>
							<li><a href="/community/09.php">프로그램 수강후기</a></li>
						</ul>
					</li> 

					<li class="sub5">
						<a href="/introduce/01.php">센터소개</a>
						<ul>
							<li><a href="/introduce/01.php">인사말</a></li>
							<li><a href="/introduce/06.php">소개</a></li>
							<li><a href="/introduce/07.php">윤리헌장 및 고객서비스 헌장</a></li>
							<li><a href="/introduce/02.php">연혁</a></li>
							<li><a href="/introduce/03.php">전체사업안내</a></li> 
							<li><a href="/introduce/04.php">시설안내</a></li>
							<li><a href="/introduce/05.php">오시는길</a></li>
						</ul>
					</li> 
				</ul>
			</div>
			 
		</div> 
			 



	


	</header>