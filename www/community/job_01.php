 
<? include $_SERVER["DOCUMENT_ROOT"]."/include/comm.php"; ?>
<? include $_SERVER["DOCUMENT_ROOT"]."/community/com.php"; ?>
<script>   
function doResize(i)   
{   
//container.style.height = myframe.document.body.scrollHeight; 
//(i).height = container.style.height + 10;
var hei = myframe.document.body.scrollHeight; 
(i).height = hei + 10;
//container.style.width = myframe.document.body.scrollWidth;   
}   
</script>
<? include $_SERVER["DOCUMENT_ROOT"]."/include/header.php"; ?>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8">

	 <!-- Visual -->
	<!-- <div id="visual" class="subtop_introduce">  -->
	<!-- </div>  -->
	<!--//Visual -->
<script>
	function search_page1(page)
	{
		location.href="./job_01.php?page="+page;
	}
</script>

<!-- Contents -->
<div id="contents">

    <? 
		$stNum="03"; 
		$mNum="03_03";
	?>
	<!-- lnb --> 
	<? include $_SERVER["DOCUMENT_ROOT"]."/include/lnb_guide.php";  ?>  
		 
	<!-- lnb 끝 -->   
	
	<div class="contentArea">

	    <!-- tit_area -->
		<div class="tit_area">
			<p class="location"><img src="/images/comm/shome.gif"><a href="/" >HOME</a><img src="/images/comm/sarrow.gif"><a href="/guide/01.php" class=here_link>취업및창업안내</a><img src="/images/comm/sarrow.gif">구인정보(일자리정보)<!-- <img src="/images/comm/sarrow.gif">구인신청 --></p>
			<h3 class="title">구인정보(일자리정보)</h3>
		</div>
	 <!--//tit_area -->


	 <!-- ###실제컨텐츠영역 -->
		<div class="contents_in box">
			<h4 class="tit">
				전라남도 내 여성우대 및 순천여성인력개발센터의 인증을 받은 채용정보를 제공합니다.
            </h4>
			<div class="big_div">
				<ul class="job_notice">
					<li><img src="/images/guide/sub_title.png"> <b>접수방법</b><span>방문, 전화, 팩스</span></li>
                    <li><img src="/images/guide/sub_title.png"> <b>준비물 </b><span>사업자등록증 1부, 신분증</span></li>
                    <li class="job_in job_in01">
                    <ul class="tip">
                        <li>
                        <img src="/images/guide/sub_title01.png">
                        <span>
                        사업자등록증 팩스 발송하신 업체는 061)744-9705로 전화바랍니다. </span>
                        </li>
                        <li>
                        <img src="/images/guide/sub_title01.png">
                        <span>
                        보험금융업, 다단계판매업, 채권추심, 학습지교사, 유흥업, 사업자등록증이 없는 가정집 등은 구인등록을 할 수 없습니다. </span>
                        </li>
                    </ul>
                    </li>
                    <li><img src="/images/guide/sub_title.png"> <b>구인인증절차</b></li>
                </ul>
                <ul class="process clearfix">
                    <li class="proc_li proc_li02">
                        <p class="proc_in">
                            <span class="step02">Step 01</span>
                            <span class="order">구인상담</span>
                            <span class="order_info">(방문,전화)</span>
                        </p>
                        <img src="/images/guide/arrow.png">
                    </li>
                    <li class="proc_li proc_li02">
                        <p class="proc_in">
                            <span class="step02">Step 02</span>
                            <span class="order">사업자등록증 제출</span>
                            <span class="order_info">팩스  061)744-8706</span>
                        </p>
                        <img src="/images/guide/arrow.png">
                    </li>
                    <li class="proc_li proc_li02">
                        <p class="proc_in">
                            <span class="step02">Step 03</span>
                            <span class="order">상담사 인증</span>
                        </p>
                        <img src="/images/guide/arrow.png">
                    </li>
                    <li class="proc_li proc_li02">
                        <p class="proc_in">
                            <span class="step02">Step 04</span>
                            <span class="order">등록완료 및 게재</span>
                            <span class="order_info">(워크넷, 센터홈페이지<br>구인게시판)</span>
                        </p>
                    </li>
                </ul>
            </div>
<?php
include ("../lib/class.db.php");
include ("../lib/sc.Class.php");
$CallLB = new LbFront; 
$resultCn = $CallLB->getAtField("count(*)","sc_jobs","where state=1");

?>
            <div class="clearfix">
                <div class="total">
                    <p>총 게시물 <span class="point"><?=$resultCn?></span>건  &nbsp;&nbsp;&nbsp;&nbsp;
					<?if($getCookieAdId){?>
						<a href="job_02_write.php">[구인등록]</a>&nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;
						<a href="com_login.php?mode=out">[로그아웃]</a>
					<?}else{?>
						<a href="com_login.php">[구인등록]</a>
					<?}?>
					</p>
                </div>
                <!-- <form name="frm" id="frm" method="post">
                    <input type="hidden" name="page_index" id="page_index" value="1"/>
                    <input type="hidden" name="b_seq" id="b_seq">
                    <input type="hidden" name="u_seq" id="u_seq" value="">
                    <div class="search">
                        <div class="filter01"><select name="b_detail"><option value="title" selected="">업체명</option></select></div>
                        <div class="search_box">
                            <input type="text" name="b_search" id="b_search" value="" placeholder="검색어를 입력하세요">
                            <a class="btn_search" href="" onclick=""><img src="/images/guide/btn_search.png" ></a>
                        </div>
                    </div>
                </form> -->
            </div>
            
            <table class="b_list "><!-- job_board -->
				<caption>공지사항</caption>
				<colgroup>
					<col/>
					<col/>
					<col/>
					<col/>
					<col/>
					<col/>
					<col/>
				</colgroup>
				<thead>
					<tr>
						<th width="160">업체명</th>
						<th width="">모집직종</th>
						<th width="">고용/입사</th>
						<th width="">근무예정지</th>
						<th width="">급여</th>
						<th width="90">등록일</th>
						<th width="90">상태</th>
					</tr>
				</thead>
				<tbody>
				<form name="fm_list" method="get">	
				<input type="hidden" name="page" value="<?=$page?>">
<?php

		$list_per_page = 10;
		$page_scale = 10;
		if($_REQUEST[page] && $_REQUEST[page] > 0){
			$page = $_REQUEST[page];
		}else{
			$page = 1;
		}


		$total_count = $CallLB->getAtField("count(*)","sc_jobs as a","where state > 0");

		$total_page  = ceil($total_count / $list_per_page);
		$from_record = ($page - 1) * $list_per_page;

		$sql = " select a.* ";
		$sql.= " from sc_jobs as a ";
		$sql.= " where a.state > 0 ";
		$sql.= " order by a.jdx desc ";
		$sql.= " limit ".$from_record.", ".$list_per_page;
		//echo $sql;

		$result = $conn->query($sql);
		if($result){
			for($i = 0; $row = $result->fetch_object(); $i++){ 

				$jdx     = $row->jdx;
				$company = $row->company; // 사업장명
				$jobType = $row->jobType; // 모집직종
				$government = $row->government;
				$zone    = $row->zone;
				$jobPay  = $row->jobPay;
				$regdate = substr($row->regdate,0, 10);
				$state  = $row->state;
				/*
				if($state==1){
					$btn_state = "<span class=\"ing1\">모집중</span>";
				}else{
					$btn_state = "<span class=\"end\">모집완료</span>";
				}
				*/
				$startDay  = $row->startDay;
				$endDay  = $row->endDay;
				$DayCk  = $row->DayCk;
				if($state==1){
					if($endDay >= date("Y-m-d")){
						$btn_state = "<span class=\"ing1\">모집중</span>";
					}else{
						if($DayCk==1){
							$btn_state = "<span class=\"ing1\">모집중</span>";
						}else{
							$btn_state = "<span class=\"end\">모집완료</span>";
						}
					}
				}else{
					$btn_state = "<span class=\"end\">모집완료</span>";
				}
?>
					<tr>
						<td><a href="job_02.php?jidx=<?=$jdx?>&page=<?=$page?>" style='color:blue;'><?=$company?></a></td> 
						<td><?=$jobType?></td>
						<td style="font-size:11px;"><?=$government?></td>
						<td><?=$zone?></td>
						<td><?=$jobPay?></td>
						<td><?=$regdate?></td>
						<td class="condition"><?=$btn_state?></td>
					</tr>
<?php
			}
		}
?>
				</form>
				</tbody>
			</table>
			
			<?echo $CallLB->getPaging($page, $total_page, $page_scale, "javascript:search_page1");?>		
		</div>
	<!--//실제컨텐츠영역-->	 


	 </div> 
  </div> 
  <!--//Contents -->



<? include $_SERVER["DOCUMENT_ROOT"]."/include/footer.php"; ?>
    
<script>

</script>
