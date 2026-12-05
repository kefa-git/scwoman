<?php
include('../_commonA.php');
include('../lib/sc.Class.php');

$CallLB = new LbFront; 

$S_KINDS = $_REQUEST["S_KINDS"];
$S_STR = $_REQUEST["S_STR"];

$list_per_page = 10;
$page_scale = 10;

if($_REQUEST[page] && $_REQUEST[page] > 0){
	$page = $_REQUEST[page];
}else{
	$page = 1;
}


$strTable = "sc_counsel as a";
$strFields  = " a.* ";

$strWhere = " where a.cidx > 0 ";

if($S_STR){
	$strWhere .= " and a.".$S_KINDS." like '%$S_STR%'";
}


$total_count = $CallLB->getAtField("count(*)",$strTable,$strWhere);

$total_page  = ceil($total_count / $list_per_page);
$from_record = ($page - 1) * $list_per_page;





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


<script>
function viewWin(idx){
	popupOpen(idx); //레이어 팝업창 오픈 
    wrapWindowByMask(); //화면 마스크 효과 
}

function popupOpen(idx) {
	document.myform.getIdx.value = idx;
    $('.layerpop').css("position", "absolute");
    //영역 가운에데 레이어를 뛰우기 위해 위치 계산 
    $('.layerpop').css("top",(($(window).height() - $('.layerpop').outerHeight()) / 2) + $(window).scrollTop());
    $('.layerpop').css("left",(($(window).width() - $('.layerpop').outerWidth()) / 2) + $(window).scrollLeft());
    $('.layerpop').draggable();
    $('#layerbox').show();
}

function popupClose() {
        $('#layerbox').hide();
        $('#mask').hide();
    }

	function wrapWindowByMask() {
        //화면의 높이와 너비를 구한다.
        var maskHeight = $(document).height(); 
        var maskWidth = $(window).width();


        //마스크의 높이와 너비를 화면 것으로 만들어 전체 화면을 채운다.
        $('#mask').css({
            'width' : maskWidth,
            'height' : maskHeight
        });

        //애니메이션 효과
        //$('#mask').fadeIn(1000);      
        $('#mask').fadeTo("slow", 0.5);
    }
</script>


 
	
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
			</div>
			
			<h4>멘토링 프로그램의 특·장점</h4>
			<div class="program_list pd-btm20">
			- 기존 취업지원 서비스와 차별화, 현장 전문가(멘토)가 들려주는 실무 이야기<br/>
			- 순천시 구인수요를 분석하여 여성의 취업이 많은 6개 분야 선정<br/>
			- 시간 및 공간에 구애 받지 않고 온라인으로 쉽게 신청 가능<br/>
			- 온라인 상담(3회) 또는 대면 상담(1회)+온라인 상담(1회), 멘티가 서비스 선택 가능
			</div>

			<div style="width:100%; padding-top:30px;padding-bottom:50px;"><img src='/images/guide/job3_815_1.jpg' /></div>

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
				<ul class="tab3 bg2">
					<li><a href="04.php">멘토 소개</a></li> 
					<li class="on">상담 신청 페이지</li> 
				</ul>

				<div class="guide_wrap">
					<div class="Bsearch">

						<form action="./04_02.php?#tabs" method="get" class="form-inline">
							<fieldset>
								<legend class="sr-only">검색 폼</legend>
								<select class="select" name="S_KINDS" id="searchCondition">
								<option value="m_name" <?if($S_KINDS=='m_name'||!$S_KINDS){echo "selected";}?>>이름</option>
								<option value="m_tag" <?if($S_KINDS=='m_tag'){echo "selected";}?>>분야</option>
								</select> 
								<span class="write">
									<input type="text" name="S_STR" id="searchKeyword" class="int" value="<?php echo $S_STR?>"/>						
									<button class="int-btn" type="submit" class="btn btn-default">검색</button>
								</span>
							</fieldset>					
						</form>
					</div>

					
					<div class="fl">
						전체 <strong><?php echo $total_count?></strong>건, 
						(페이지 : <strong><?php echo $page?></strong>/<?php echo $total_page?>)
					</div>		
					<table class="board_list">
						<colgroup>			
							<col style="width:10%" />
							<col style="width:10%" />
							<col style="*" />
							<col style="width:10%" />
							<col style="width:15%" />
							<col style="width:10%" />
							<col style="width:13%" />
							<col style="width:10%" />
						</colgroup>
						<thead>
							<tr>
								<th scope="col" class="res_hide">번호</th>
								<th scope="col" class="res_hide">서비스분야</th>
								<th scope="col" class="mento_sub">제목</th>
								<th scope="col" class="mento_nm">작성자</th>
								<th scope="col" class="res_hide">등록일</th>
								<th scope="col" class="res_hide">상태</th>
								<th scope="col" class="res_hide">상담분류</th>
								<th scope="col" class="res_hide">답변</th>
							</tr>
						</thead>
						<tbody>
						<form name="fm_list" method="POST">
						<input type="hidden" name="page" value="<?=$page?>">
						<input type="hidden" name="S_KINDS" value="<?=$S_KINDS?>">
						<input type="hidden" name="S_STR" value="<?=$S_STR?>">

<?php
		$strOrders = " ORDER BY a.cidx DESC ";
		$strLimits = " limit ".$from_record.", ".$list_per_page;
		$results = $CallLB->getAtFieldSelect($strFields,$strTable,$strWhere.$strOrders.$strLimits);
		if($results){
			for($i = 0; $rows = $results->fetch_object(); $i++){ 
				$_Num = ($total_count - (($page - 1) * $list_per_page))-$i;

				switch ($rows->m_code) {
				case 1: $mCode = "보건의료 서비스"; break;
				case 2: $mCode = "사무회계 서비스"; break;
				case 3: $mCode = "사회복지 서비스"; break;
				case 4: $mCode = "기타서비스(교육/생산)"; break;
				case 5: $mCode = "홍보마케팅 서비스"; break;
				case 6: $mCode = "창업분야"; break;
				}
				$m_answer = $rows->m_answer;
				$m_title = $rows->m_title;
				$m_name = $rows->m_name;
				$m_email = $rows->m_email;
				$m_hp = $rows->m_hp;
				$regdate = substr($rows->regdate,0, 10);
				$m_state = $rows->state;
				if($rows->a_op2){
					$a_op2Txt = "<span style='color:blue;'>완료</span>";
				}else{
					$a_op2Txt = "<span style='color:orange;'>준비</span>";
				}

?>
							<tr>
								<td class="res_hide"><?php echo $_Num?></td> 
								<td class="res_hide" style="text-align:left;color:#339933;"><?php echo $mCode?></td>
								<td class="subject" style="margin-left: 10px;"><a href="javascript:viewWin('<?php echo $rows->cidx?>');"><?php echo $m_title?></a>					
									<span class="inew">새글</span>					
									<img src="/images/comm/i_secret.png" alt="비공개" />
								</td>
								<td><?php echo $m_name?></td>
								<td class="res_hide"><?php echo $regdate?></td>
								<td class="res_hide"><?php echo $m_state?></td>
								<td class="res_hide"><?php echo $m_answer?></td>
								<td class="res_hide"><?php echo $a_op2Txt?></td>
							</tr>
						
<?php
			}
		}
		if($i < 1){
			echo  "<tr><td colSpan='7'>상담 건이 없습니다.</td></tr>";
		}
?>
						</form>
						</tbody>
					</table>

					<div class="boardPage">
						<div class="navi">
							<div class="fl">
							</div>
							<div class="fr">
								<a href="./04_02_write.php" class="button blue">신청하기</a>
							</div>
						</div>
						<?echo $CallLB->getPagingUser($page, $total_page, $page_scale, "javascript:search_page");?>
					</div>

				</div>


			</div>	
		</div>
	<!--//실제컨텐츠영역-->	 


	 </div> 
  </div> 
  <!--//Contents -->

<!-- 팝업뜰때 배경 -->
<div id="mask"></div>

<!--Popup Start -->
<div id="layerbox" class="layerpop" style="width: 25%; min-width:300px; max-width:600px; height: 200px;">
<form name="fm_reg" id="fm_reg" method="post" style="margin:0">
<input type="hidden" name="getIdx">
<input type="hidden" name="S_KINDS" value="<?php echo $S_KINDS?>">
<input type="hidden" name="S_STR" value="<?php echo $S_STR?>">
<input type="hidden" name="page" value="<?php echo $page?>">
    <article class="layerpop_area">
			<div class="title">비밀번호 확인</div>
			<a href="javascript:popupClose();" class="layerpop_close" id="layerbox_close"></a> <br>
			<div class="content">
			글 작성시 입력하신 비밀번호를 입력하세요.<br/>
			<input type="password" name="getPass" size="10" />
			<span style="float:right">
				<button class="save" onclick="javascript:_getRegist('_getCheck');">확인</button>
				<button onclick="popupClose();">취소</button>           
			</span>
        </div>
    </article>
</form>
</div>
<!--Popup End -->

<? include $_SERVER["DOCUMENT_ROOT"]."/include/footer.php"; ?>
    
<div style="display:none">  
	<iframe id="save_if" name="save_if" style="width:1000;height:300" marginwidth=0 marginheight=0 scrolling='auto' frameborder="1"></iframe>
</div> 

<script src="/guide/admin/assets/js/common.js"></script>

<form id="myform" name="myform" style="margin:0" method="post"><!--  accept-charset="utf-8" -->
<input type="hidden" name="getIdx">
</form>
<script>
function _getRegist(url){
    var fm_reg = document.fm_reg;
	if(!fm_reg.getPass.value){
		alert('비밀번호를 입력하세요');
		return ;
	}
	fm_reg.getIdx.value = document.myform.getIdx.value;
	fm_reg.method = "POST";
	fm_reg.target = "save_if";
	fm_reg.action = url+".php";
	fm_reg.submit();

}
</script>