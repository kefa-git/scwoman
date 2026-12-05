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
	 

	 <!-- Visual -->
	<!-- <div id="visual" class="subtop_introduce">  -->
	<!-- </div>  -->
	<!--//Visual -->



<!-- Contents -->
<div id="contents">

    <? 
		$stNum="03"; 
		$mNum="03_03";
	?>
	<!-- lnb --> 
	<? include $_SERVER["DOCUMENT_ROOT"]."/include/lnb_guide.php";  ?>  
		 
	<!-- lnb 끝 -->
	
	<?
	include ("../lib/class.db.php");

	$jidx = $_REQUEST[jidx];
	$page = $_REQUEST[page];

	$sql = " select a.* ";
	$sql.= " from sc_jobs as a ";
	$sql.= " where a.jdx = ".$jidx;

	$result = $conn->query($sql);
	$row = $result->fetch_object();

	$jobNo = $row->jobNo;
	$company = $row->company;
	$charge = $row->charge;
	$category = $row->category;
	$insurance = $row->insurance;
	$jobType = $row->jobType;
	$jobPerson = $row->jobPerson;
	$jobDetail = $row->jobDetail;
	$education = $row->education;
	$age = $row->age;
	$zone = $row->zone;
	$license = $row->license;
	$government = $row->government;
	$career = $row->career;
	$jobPay = $row->jobPay;
	$timeService = $row->timeService;
	$holiday = $row->holiday;
	$accept = $row->accept;
	$papers = $row->papers;
	$state = $row->state;
	$startDay = $row->startDay;
	$endDay = $row->endDay;
	$DayCk     = $row->DayCk;
	/*
	if($state==1){
		$btn_state = "<span class=\"ing_tit\">모집중</span>";
	}else{
		$btn_state = "<span class=\"end_tit\">모집완료</span>";
	}
	*/
	if($state==1){
		if($DayCk==1){
			$btn_state = "<span class=\"ing_tit\">채용시까지</span>";
		}else{
			if($endDay >= date("Y-m-d")){
				$btn_state = "<span class=\"ing_tit\">모집중</span>";
			}else{
				$btn_state = "<span class=\"end_tit\">모집완료</span>";
			}
		}
	}else{
		$btn_state = "<span class=\"end_tit\">모집완료</span>";
	}
    switch ($education) {
        case 1: $edu = "무관"; break;
        case 2: $edu = "초졸 이상"; break;
        case 3: $edu = "중졸 이상"; break;
        case 4: $edu = "고졸 이상"; break;
        case 5: $edu = "초대졸 이상"; break;
        case 6: $edu = "대졸 이상"; break;
        case 7: $edu = "대학원졸 이상"; break;
    }
	?>
 
	
	<div class="contentArea">

	    <!-- tit_area -->
		<div class="tit_area">
			<p class="location"><img src="/images/comm/shome.gif"><a href="/" >HOME</a><img src="/images/comm/sarrow.gif"><a href="/guide/01.php" class="here_link">취업및창업안내</a><img src="/images/comm/sarrow.gif">구인정보(일자리정보)</p>
			<h3 class="title">구인정보(일자리정보)</h3>
		</div>
	 <!--//tit_area -->
	 

	 <!-- ###실제컨텐츠영역 -->
	<div class="contents_in box">
    	<div class="clearfix">
        	<!-- 구인정보 -->
             <p class="job_num clearfix" style="margin-bottom: 20px;"> 
                <span class="fl">구인번호 : <?=$jobNo?></span>
                <b class="fr"> 상담문의 061-744-9705</b>
             </p>
            <h4 class="tit"><i class="fas fa-dot-circle"></i>구인내용 <?=$btn_state?> <?if($getCookieAdId){echo "&nbsp;&nbsp;&nbsp;<span style='color:#FF9900;font-size:12px;'>정보 삭제시 오른쪽 [삭제] 를 클릭 해 주세요!  </span> <a href=\"javascript:js_con('d',{$jidx});\">[삭제]</a> &nbsp;&nbsp;|&nbsp;&nbsp; <a href=\"javascript:js_con('e',{$jidx});\">[수정]</a>";}?></h4>
            <table class="b_view">
                <caption></caption>
                <colgroup>
                    <col width="17%">
                    <col width="33%">
                    <col width="17%">
                    <col width="33%">
                </colgroup>
                <thead>
                    <th colspan="4" class="txt_center">업체현황</th>
                </thead>
                <tbody>
                    <tr>
                        <th class="workplace">사업장명</th>
                        <td><?=$company?></td>
                        <th class="workplace">담당상담원</th>
                        <td><?=$charge?></td>
                    </tr>
                    <tr>
                        <th class="workplace">업종 및 사업내용</th>
                        <td><?=$category?></td>
                        <th class="workplace">가입보험</th>
                        <td><?=$insurance?></td>
                    </tr>
                </tbody>
            </table>
            <table class="b_view">
                <caption></caption>
                <colgroup>
                    <col width="14%">
                    <col width="36%">
                    <col width="14%">
                    <col width="36%">
                </colgroup>
                <thead>
                    <th colspan="4" class="txt_center">구인사항</th>
                </thead>
                <tbody>
                    <tr>
                        <th class="workplace">모집직종</th>
                        <td><?=$jobType?></td>
                        <th class="workplace">모집인원</th>
                        <td><?=$jobPerson?>명</td>
                    </tr>
                    <tr>
                        <th class="workplace">직무내용</th>
                        <td colspan="3"><?=$jobDetail?></td>
                    </tr>
                    <tr>
                        <th class="workplace">학력</th>
                        <td><?=$edu?></td>
                        <th class="workplace">연령</th>
                        <td><?=$age?></td>
                    </tr>
                    <tr>
                        <th class="workplace">근무예정지</th>
                        <td><?=$zone?></td>
                        <th class="workplace">자격면허</th>
                        <td><?=$license?></td>
                    </tr>
                    <tr>
                        <th class="workplace">고용형태</th>
                        <td><?=$government?></td>
                        <th class="workplace">경력조건</th>
                        <td><?=$career?></td>
                    </tr>

                    <tr>
                        <th class="workplace">모집시작</th>
                        <td><?=$startDay?></td>
                        <th class="workplace">모집마감</th>
                        <td><?if($DayCk==1){echo "채용시까지";}else{echo $endDay;}?></td>
                    </tr>
                </tbody>
            </table>
            <table class="b_view">
                <caption></caption>
                <colgroup>
                    <col width="14%">
                    <col width="36%">
                    <col width="14%">
                    <col width="36%">
                </colgroup>
                <thead>
                    <th colspan="4" class="txt_center">근로조건</th>
                </thead>
                <tbody>
                    <tr>
                        <th class="workplace">급여조건</th>
                        <td colspan="3"><?=$jobPay?></td>
                    </tr>
                    <tr>
                        <th class="workplace">근무시간</th>
                        <td colspan="3"><?=$timeService?></td>
                    </tr>
                    <tr>
                        <th class="workplace">휴일</th>
                        <td colspan="3"><?=$holiday?></td>
                    </tr>
                    <tr>
                        <th class="workplace">접수방법</th>
                        <td colspan="3"><?=$accept?></td>
                    </tr>
                    <tr>
                        <th class="workplace">제출서류</th>
                        <td colspan="3"><?=$papers?></td>
                    </tr>
                </tbody>
            </table>
            <!-- 버튼 -->
            <div class="confirm"><span class="btn btn_write clearfix"><a href="#" onclick="javascript:openIt()" class="apply_btn lock">지원하기</a></span> </div>
            <div id="modal">
                <div class="modal_box">
                	<a href="#" class="cancel" onclick="javascript_:closeIt()"><h1> &times; </h1></a>
                	<div class="modal-cont apply_popup">
						<div>
							<h2>일자리 지원하기</h2>
							<p class="modal_sen">
								순천여성인력개발센터(부설 여성새로일하기센터)는 개인정보보호를 위해<br/>
                                연락처 등 지원자(구직자)의 정보를 업체에 바로 제공하지 않습니다.<br/>
                                입사지원을 희망하시는 분은 연락처를 남겨주시면<br/>
                                담당 상담원이 빠른 시일 내에 연락드리겠습니다.<br/>
                                (문의 취업지원 : 061-744-9705)
							</p>
							<form name="fm_reg" id="fm_reg" method="post" style="margin:0" enctype="multipart/form-data">
							<input type="hidden" name="pageNo" id="pageNo" value="<?=$jidx?>">    
							<input type="hidden" name="mode" id="mode" value="Regi">     
						   		<ul>
									<li class="modal_center">
										<div>
											<p class="modal_p">
												<label for="user_name">이름</label>
												<span class="writer br">
													<input type="text" name="userNm" id="userNm" style="width: 200px;"/>
												</span>
											</p>
											<p class="modal_p">
												<label for="ph1">연락처</label>
												<span class="s_input">
													<input type="text" name="userHp" id="userHp" style="width: 200px;"/>
													<!-- <input type="text" name="userHp1" id="userHp1" maxlength="3" onKeyup="this.value=this.value.replace(/[^0-9-,]/g,'');"/>&nbsp;-&nbsp; 
													<input type="text" name="userHp2" id="userHp2" maxlength="4" onKeyup="this.value=this.value.replace(/[^0-9-,]/g,'');"/>&nbsp;-&nbsp;
													<input type="text" name="userHp3" id="userHp3" maxlength="4" onKeyup="this.value=this.value.replace(/[^0-9-,]/g,'');"/> -->
												</span>
											</p>
                                            <p class="modal_p">
												<label for="user_name">이력서</label>
												<span class="writer br">
													<input type="file" name="input_file" id="input_file" title="이력서를 업로드해주세요"style="border:0">
												</span>
											</p>
                                            <p class="modal_p" style="margin-bottom:10px">
												<label for="user_name">자기소개서</label>
												<span class="writer br">
													<input type="file" name="input_file2" id="input_file2" title="자기소개서를 업로드해주세요"style="border:0">
												</span>
											</p>
										</div>
									</li>
							   </ul>
						   </form>
						   <div class="lock_confirm">
								<span>
									<a href="#" onclick="applyIt(this,'job_view')">지원하기</a>
									<a href="javascript:closeIt();" onclick="closeIt()" class="close_btn">닫기</a>
								</span>	 
							</div> 
						</div>
					</div>
				</div>
                </div>
            	<style type="text/css">
				#modal { position: fixed; top: 0; left: 0; background: rgba(0,0,0,0.6); z-index: 15; width: 100%; height: 100%; display: none; }
				.cancel{ color: #aaa !important; float: right; font-size: 40px; font-weight: bold; position: fixed; right: 16;top: 30px;margin-left:500px; background-color: #333; }
				.modal_box{ position:absolute; left:50%; margin-left:-300px !important;  width:560px; height:650px; margin-top:150px; z-index:999; background:#fff; padding:20px;}
				.apply_popup h2 {font-size: 1.5em; font-weight: 900; padding-bottom: 16px; margin:0;letter-spacing: -0.5px;line-height: 1;}
				.apply_popup ul{ border-top: 2px solid #a09790;}
				.modal_sen{ padding: 20px 25px; background-color: #fffbf9; border: 1px solid #ddd; font-size: 1.1em; line-height: 1.7; margin-bottom: 30px; }
				.apply_popup li{ height:175px; padding: 10px;text-align: left;border-bottom: 1px solid #c8c8c8;}
				.writer input{ width:100%; height: 36px; border: 1px solid #ddd; padding: 0 5px; /*margin-left:40px*/ }
				.modal_p{ display:block; height:40px; margin-bottom:4px}
				.modal_center label{ width:120px; display:block; float:left}
				.s_input input{ width:23%;height: 36px; border: 1px solid #ddd;}
				.writer{float:left; width:73%; }
				.lock_confirm{ text-align: center;}
				.lock_confirm span > a { display: inline-block; min-width: 95px; margin-top: 30px; color: #fff; padding: 10px 0; cursor: pointer; }
				.lock_confirm span > a:nth-child(1){ background-color: #fd7a1f; }
				.lock_confirm span > a:nth-child(2){ background-color: #484848; margin-left: 5px; }
				</style>

				<script type="text/javascript">
				function openIt() {
					document.getElementById("modal").style.display = "block";
			
					// 아래는 팝업창으로 구현할때
					//window.open("zoom.html", "newWin", "width="+screen.availWidth+",height="+screen.availHeight);
				}
			
				function closeIt() {
					document.getElementById("modal").style.display = "none";
				}

				function applyIt(fm_reg,url){
					var fm_reg = document.fm_reg;
 					if(!fm_reg.userNm.value)
					{
						fm_reg.userNm.focus();
						alert('이름을 입력해 주세요!');
						return ;
					}else{
					}
 					if(!fm_reg.userHp.value)
					{
						fm_reg.userHp.focus();
						alert('연락처를 입력해 주세요!');
						return ;
					}else{
					}
					fm_reg.target = "save_if";
					fm_reg.action = url+".php";
					fm_reg.submit();	

				}
				</script>
            </div>	
            <div class="btn index_btn clearfix"><a href="job_01.php?page=<?=$page?>" class="r_btn">목록</a></div>			
        </div>

		<div id="true_list">

		</div>

    </div>
	<!--//실제컨텐츠영역-->	 

	 </div> 
  </div> 
  <!--//Contents -->




<? include $_SERVER["DOCUMENT_ROOT"]."/include/footer.php"; ?>
    
<div style="display:none">  
	<iframe id="save_if" name="save_if" style="width:1000;height:300" marginwidth=0 marginheight=0 scrolling='auto' frameborder="1"></iframe>
</div> 
<form name="frmUrl" method="post">
<input type="hidden" name="pageNo">
</form>

<script src="https://code.jquery.com/jquery-1.11.3.min.js "></script>
<script>

$(function(){
	var jidx = <?=$jidx?>;
	var idxdata = {jdx:jidx};
	
	if(idxdata) {
		$.ajax({
			url: "job.first.php",
			type: "POST",
			cache: true,
			data: {jdx:jidx},
			success : function(html){
				$("#true_list").html(html);
			}
		});
	} else {
		alert('true_list : Error');
	}
});

function js_first(){
	var jidx = <?=$jidx?>;
	var idxdata = {jdx:jidx};

	if(idxdata) {
		$.ajax({
			url: "job.first.php",
			type: "POST",
			cache: true,
			data: {jdx:jidx},
			success : function(html){
				$("#true_list").html(html);
			}
		});
	} else {
		alert('true_list : Error');
	}
}

function js_con(mode,idx){
	var idxdata = {jdx:idx};
	if(idxdata) {
		if(mode=='d'){
			$.ajax({
				url: "job.end.php",
				type: "POST",
				cache: true,
				data: idxdata,
				success : function(html){
					if(html==1){
						location.href='./job_01.php';
					}
				}
			});
		}else{
			document.frmUrl.pageNo.value = idx;
			document.frmUrl.action = 'job_02_write.php';
			document.frmUrl.submit() ;
		}
	} else {
		alert('true_list : Error');
	}
}
</script>