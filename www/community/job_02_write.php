 
<? include $_SERVER["DOCUMENT_ROOT"]."/include/comm.php"; ?>
<? include $_SERVER["DOCUMENT_ROOT"]."/community/com.php"; ?>
<?php

include ("../lib/class.db.php");
include ("../lib/sc.Class.php");

if(!$getCookieAdId){exit;}

$getIdx = $_REQUEST["pageNo"]; 
if($getIdx){
	$sql = " SELECT a.* ";
	$sql.= " from sc_jobs AS a   ";
	$sql.= " where a.jdx = {$getIdx}" ;
	//echo $sql; 
	$result = $conn->query($sql);
	// 레코드 출력
	$row = $result->fetch_object();

	$jobNo     = $row->jobNo;
	$company   = $row->company;
	$charge    = $row->charge;
	$category  = $row->category;
	$insurance = $row->insurance;
	$jobType   = $row->jobType;
	$jobPerson = $row->jobPerson;
	$jobDetail = $row->jobDetail;
	$education = $row->education;
	$age       = $row->age;
	$zone      = $row->zone;
	$license   = $row->license;
	$government = $row->government;
	$career    = $row->career;
	$jobPay    = $row->jobPay;
	$timeService = $row->timeService;
	$holiday   = $row->holiday;
	$accept    = $row->accept;
	$papers    = $row->papers;
	$state     = $row->state;
	$startDay  = $row->startDay;
	$endDay    = $row->endDay;
	$DayCk     = $row->DayCk;
	$state     = $row->state;
	/*
	if($state==1){
		$btn_state = "<span class=\"ing_tit\">모집중</span>";
	}else{
		$btn_state = "<span class=\"end_tit\">모집완료</span>";
	}
	*/
	if($endDay >= date("Y-m-d")){
		$btn_state = "<span class=\"ing_tit\">모집중</span>";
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
	$mode = "Edit";
}else{
	$mode = "Regi";
	$charge = "순천여성인력개발센터";
}

?>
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
<style>
.appHeader {
  height: 56px;
  display: flex;
  justify-content: center;
  align-items: center;
  position: fixed;
  top: 0;
  left: 0;
  right: 0;
  /* z-index: 9990; */ 
  z-index: 8880;
  background: #fff;
  border-bottom: 1px solid #e5e9f2;
  color: #1b2c42;
}
.appHeader .pageTitle {
  font-size: 18px;
  font-weight: 500;
  color: #FFFFFF;
  text-align: center;
  line-height: 1em;
}
</style>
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
	if($_SERVER['REMOTE_ADDR']=="220.126.31.132"||$_SERVER['REMOTE_ADDR']=="58.151.201.178"||$_SERVER['REMOTE_ADDR']=="58.151.201.180"||$_SERVER['REMOTE_ADDR']=="175.198.215.90"){
	}else{
		echo "<script>alert('잘 못된 접근입니다!');location.href='/';</script>";exit;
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
	<div class="contents_in">
    	<div class="clearfix">
		<?if($browser=="Exp"){?>
			<div class="appHeader" style="background-color: #002050; border-bottom: 1px solid #0066ff;">
				<div class="pageTitle">
					이 브라우저는 보안 위험에 노출될 수 있습니다. 새로운 브라우저로 업데이트 하세요.&nbsp;&nbsp;&nbsp;<button style="font-family:'Nanum Gothic';text-align:center;padding:3px 5px 3px 5px;color: #FFF;font-size:12px;background: #AFAFAF;cursor:pointer;border-radius: 2px;" onclick="javascript:location.href='https://www.microsoft.com/ko-kr/edge';">다운로드</button>
				</div>
			</div>
		<?}?>


			<form name="fmForm" id="fmForm" accept-charset="utf-8">
			<INPUT TYPE="hidden" NAME="mode" value="<?=$mode?>">
			<INPUT TYPE="hidden" NAME="getIdx" value="<?=$getIdx?>">
        	<!-- 구인정보 -->
             <p class="job_num clearfix writer">
                <span class="fl">구인번호 : <input type="text" name="jobNo" id="jobNo" style="width:120px;color:#0066FF;" placeholder="예) 2020-0089" value="<?=$jobNo?>"/></span>
                <b class="fr"> 상담문의 061-744-9705</b>
             </p>
            <h4 class="tit"><i class="fas fa-dot-circle"></i>구인내용 <!-- <span class="ing_tit">모집중</span> <span class="end_tit">모집완료</span> --></h4>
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
                        <td><input type="text" name="company" id="company" placeholder="예) 홍길동 주식회사" style="color:#0066FF;" value="<?=$company?>"/></td>
                        <th class="workplace">담당상담원</th>
                        <td><input type="text" name="charge" id="charge" style="color:#0066FF;" value="<?=$charge?>"/></td>
                    </tr>
                    <tr>
                        <th class="workplace">업종 및 사업내용</th>
                        <td><input type="text" name="category" id="category" placeholder="예) 식품 제조업체" style="color:#0066FF;" value="<?=$category?>"/></td>
                        <th class="workplace">가입보험</th>
                        <td><input type="text" name="insurance" id="insurance" placeholder="예) 4대보험" style="color:#0066FF;" value="<?=$insurance?>"/></td>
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
                        <td><input type="text" name="jobType" id="jobType" placeholder="식품생산직" style="color:#0066FF;" value="<?=$jobType?>"/></td>
                        <th class="workplace">모집인원</th>
                        <td><input type="number" name="jobPerson" id="jobPerson" style="width:50px;color:#0066FF;text-align:center;" value="<?=$jobPerson?>"/> 명</td>
                    </tr>
                    <tr>
                        <th class="workplace">직무내용</th>
                        <td colspan="3">
                        	<input type="text" name="jobDetail" id="jobDetail" placeholder="사무보조" style="color:#0066FF;" value="<?=$jobDetail?>"/>
                        </td>
                    </tr>
                    <tr>
                        <th class="workplace">학력</th>
                        <td>
                        	<select name="education" style="color:#0066FF;">
                                <option value="1" <?if($education=='1'){echo "selected";}?>>무관</option>
                                <option value="2" <?if($education=='2'){echo "selected";}?>>초졸</option>
                                <option value="3" <?if($education=='3'){echo "selected";}?>>중졸</option>
                                <option value="4" <?if($education=='4'){echo "selected";}?>>고졸</option>
                                <option value="5" <?if($education=='5'){echo "selected";}?>>초대졸</option>
                                <option value="6" <?if($education=='6'){echo "selected";}?>>대졸</option>
                                <option value="7" <?if($education=='7'){echo "selected";}?>>대학원졸</option>
                            </select>
                        </td>
                        <th class="workplace">연령</th>
                        <td><input type="text" name="age" id="age" placeholder="예) 30세 이하, 무관" style="color:#0066FF;" value="<?=$age?>"/></td>
                    </tr>
                    <tr>
                        <th class="workplace">근무예정지</th>
                        <td><input type="text" name="zone" id="zone" style="color:#0066FF;" value="<?=$zone?>"/></td>
                        <th class="workplace">자격면허</th>
                        <td><input type="text" name="license" id="license" placeholder="예) 워드" style="color:#0066FF;" value="<?=$license?>"/></td>
                    </tr>
                    <tr>
                        <th class="workplace">고용형태</th>
                        <td><select name="government" style="color:#0066FF;">
                            	<option value="기간의 정함이 없는 근로계약(상용직)" <?if($government=='기간의 정함이 없는 근로계약(상용직)'){echo "selected";}?>>기간의 정함이 없는 근로계약(상용직)</option>
                            	<option value="기간의 정함이 없는 근로계약(시간제)" <?if($government=='기간의 정함이 없는 근로계약(시간제)'){echo "selected";}?>>기간의 정함이 없는 근로계약(시간제)</option>
                            	<option value="기간의 정함이 있는 근로계약(상용직)" <?if($government=='기간의 정함이 있는 근로계약(상용직)'){echo "selected";}?>>기간의 정함이 있는 근로계약(상용직)</option>
                            	<option value="기간의 정함이 있는 근로계약(시간제)" <?if($government=='기간의 정함이 있는 근로계약(시간제)'){echo "selected";}?>>기간의 정함이 있는 근로계약(시간제)</option>
                            </select></td>
                        <th class="workplace">경력조건</th>
                        <td><input type="text" name="career" id="career" placeholder="예) 5년~10년, 무관" style="color:#0066FF;" value="<?=$career?>"/></td>
                    </tr>
                    <tr>
                        <th class="workplace">모집시작</th>
                        <td><input type="date" name="startDay" id="startDay" style="color:#0066FF;" value="<?=$startDay?>"/><br>규칙 : <?=date("Y-m-d");?></td>
                        <th class="workplace">모집마감</th>
                        <td><input type="date" name="endDay" id="endDay" style="color:#0066FF;" value="<?=$endDay?>"/><br>
						
							<span>채용시까지인 경우 체크해 주세요!&nbsp;&nbsp;</span><INPUT style="width:30px;" TYPE="checkbox" NAME="DayCk" value="1" <?if($DayCk==1){echo "checked";}?>>
						
						</td>
                    </tr>
                    <tr>
                        <th class="workplace">모집상태</th>
                        <td>
							<select name="state" style="color:#0066FF;">
                            	<option value="1" <?if($state=='1'){echo "selected";}?>>진행중</option>
                            	<option value="2" <?if($state=='2'){echo "selected";}?>>모집완료</option>
                            </select>
						</td>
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
                        <td colspan="3"><input type="text" name="jobPay" id="jobPay" placeholder="예) 급여: 250만원" style="color:#0066FF;" value="<?=$jobPay?>"/></td>
                    </tr>
                    <tr>
                        <th class="workplace">근무시간</th>
                        <td colspan="3"><input type="text" name="timeService" id="timeService" placeholder="예) 오전8:40~17:40" style="color:#0066FF;" value="<?=$timeService?>"/> </td>
                    </tr>
                    <tr>
                        <th class="workplace">휴일</th>
                        <td colspan="3"><input type="text" name="holiday" id="holiday" placeholder="예) 주5일 근무" style="color:#0066FF;" value="<?=$holiday?>"/></td>
                    </tr>
                    <tr>
                        <th class="workplace">접수방법</th>
                        <td colspan="3"><input type="text" name="accept" id="accept" placeholder="예) 온라인일자리 박람회 참여업체 센터대행" style="color:#0066FF;" value="<?=$accept?>"/></td>
                    </tr>
                    <tr>
                        <th class="workplace">제출서류</th>
                        <td colspan="3"><input type="text" name="papers" id="papers" placeholder="예) 이력서, 자기소개서" style="color:#0066FF;" value="<?=$papers?>"/></td>
                    </tr>
                </tbody>
            </table>
            <!-- 버튼 --> 
			<?if($getCookieAdId){?>
            <div class="confirm"><span class="btn btn_write clearfix"><a href="#" onclick="javascript:js_recruit(this,'job.ajax');" class="apply_btn lock" id="true_send">등록하기</a></span> </div>
			<?}?>
			</form>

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
                                담당 상담원이 빠른 시일 내에 연락드리겠습니다. (문의 취업지원 : 061-744-9705)
							</p>
							<form name="frm" id="frm" method="post">
								<input type="hidden" name="page_index" id="page_index" value="1">
			                    
						   		<ul>
									<li class="modal_center">
										<div>
											<p class="modal_p" style="margin-bottom:10px">
												<label for="user_name">이름</label>
												<span class="writer br">
													<input type="text" name="user_name" id="user_name"/>
												</span>
											</p>
											<p class="modal_p">
												<label for="ph1">연락처</label>
												<span class="s_input">
													<input type="text" name="ph1" id="ph1" maxlength="3" onKeyup="this.value=this.value.replace(/[^0-9-,]/g,'');"/>&nbsp;-&nbsp; 
													<input type="text" name="ph2" id="ph2" maxlength="4" onKeyup="this.value=this.value.replace(/[^0-9-,]/g,'');"/>&nbsp;-&nbsp;
													<input type="text" name="ph3" id="ph3" maxlength="4" onKeyup="this.value=this.value.replace(/[^0-9-,]/g,'');"/>
												</span>
											</p>
										</div>
									</li>
							   </ul>
						   </form>
						   <div class="lock_confirm">
								<span>
									<a href="#" onclick="applyIt()">등록하기</a>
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
				.modal_box{ position:absolute; left:50%; margin-left:-300px !important;  width:560px; height:450px; margin-top:150px; z-index:999; background:#fff; padding:20px;}
				.apply_popup h2 {font-size: 1.5em; font-weight: 900; padding-bottom: 16px; margin:0;letter-spacing: -0.5px;line-height: 1;}
				.apply_popup ul{ border-top: 2px solid #a09790;}
				.modal_sen{ padding: 20px 25px; background-color: #fffbf9; border: 1px solid #ddd; font-size: 1.1em; line-height: 1.7; margin-bottom: 30px; }
				.apply_popup li{ padding: 10px;text-align: left;border-bottom: 1px solid #c8c8c8;}
				.writer input{ width:80%; height: 36px; border: 1px solid #ddd; padding: 0 5px; margin-left:40px }
				.s_input input{height: 36px; border: 1px solid #ddd;}
				 .b_view{ width:100%}
				 .b_view input{ width:80%; height: 36px; border: 1px solid #ddd; padding: 0 5px; }
				 .b_view select{ width:80%; height: 36px; border: 1px solid #ddd; padding: 0 5px; }
				.lock_confirm{ text-align: center;}
				.lock_confirm span > a { display: inline-block; min-width: 95px; margin-top: 30px; color: #fff; padding: 10px 0; cursor: pointer; }
				.lock_confirm span > a:nth-child(1){ background-color: #fd7a1f; }
				.lock_confirm span > a:nth-child(2){ background-color: #484848; margin-left: 5px; }
				</style>

				<script type="text/javascript">
				function openIt() {
					document.getElementById("modal").style.display = "block";
				}
			
				function closeIt() {
					document.getElementById("modal").style.display = "none";
				}

				function applyIt(){
					alert("지원되었습니다.");
					closeIt();
				}
				</script>
            </div>	
            <div class="btn index_btn clearfix"><a href="./job_01.php?page=<?=$page?>" class="r_btn">목록</a></div>			
        </div>
    </div>
	<!--//실제컨텐츠영역-->	 


	 </div> 
  </div> 
  <!--//Contents -->



<? include $_SERVER["DOCUMENT_ROOT"]."/include/footer.php"; ?>

<script>
function js_recruit(fm,url){
	var mode = document.fmForm.mode.value;
	var getIdx = document.fmForm.getIdx.value;
	var jobNo = document.fmForm.jobNo.value;
	var company = document.fmForm.company.value;
	var charge = document.fmForm.charge.value;  
	var category = document.fmForm.category.value;  
	var insurance = document.fmForm.insurance.value;  
	var jobDetail = document.fmForm.jobDetail.value; 
	var jobType = document.fmForm.jobType.value; 
	var jobPerson = document.fmForm.jobPerson.value; 
	var zone = document.fmForm.zone.value; 
	var jobPay = document.fmForm.jobPay.value; 
	var timeService = document.fmForm.timeService.value; 
	var holiday = document.fmForm.holiday.value;  
	var accept = document.fmForm.accept.value; 
	var papers = document.fmForm.papers.value; 
	var startDay = document.fmForm.startDay.value;  
	var endDay = document.fmForm.endDay.value;  

	var education = document.fmForm.education.value;  
	var age = document.fmForm.age.value;  
	var license = document.fmForm.license.value;  
	var government = document.fmForm.government.value;  
	var career = document.fmForm.career.value;  
	var DayCk = document.fmForm.DayCk.value;   
	var state = document.fmForm.state.value; 

	

	$('#true_send').html('진행중..');
	if(jobNo&&company&&charge&&jobDetail&&zone&&jobPay&&timeService&&holiday&&accept&&papers) {
		$.ajax({
			url: url+".php",
			type: "POST",
			cache: true,
			data: {mode:mode,jobNo:jobNo,company:company,charge:charge,category:category,insurance:insurance,jobDetail:jobDetail,jobType:jobType,jobPerson:jobPerson,zone:zone,jobPay:jobPay,timeService:timeService,holiday:holiday,accept:accept,papers:papers,education:education,age:age,license:license,government:government,career:career,startDay:startDay,endDay:endDay,DayCk:DayCk,state:state,getIdx:getIdx},
			success : function(html){
				if(html==1){
					alert("등록이 완료되었습니다!");
					location.href="job_02_write.php";
					//$('#true_send').html('지원하기');
				}else{
					alert("에러");
					alert(html);
				}
			}
		});
	} else {
		alert('내용을 입력해 주세요.');
		$('#true_send').html('등록하기');
	}
}
</script>

<?if($browser=="Exp"){?>
	<script>
		alert("이 브라우저는 보안 위험에 노출될 수 있습니다. 새로운 브라우저로 업데이트 하세요.");
	</script>
<?}?>
