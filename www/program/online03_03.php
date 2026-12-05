 
<? include $_SERVER["DOCUMENT_ROOT"]."/include/comm.php"; ?>
<? include $_SERVER["DOCUMENT_ROOT"]."/include/header.php"; ?>
	 

	 <!-- Visual -->
	<!-- <div id="visual" class="subtop_introduce">  -->
	<!-- </div>  -->
	<!--//Visual -->


<script>
 function get_id(t){	return document.getElementById(t); }

 function js_BbsRegist(fm_reg,url){

		var fm_reg = document.fm_reg;

		if(!fm_reg.company.value)
		{   
			fm_reg.company.focus();
			get_id("true1").innerHTML = "<span style='color:red;'>! Error</span>" ;
			return;
		}else{
			get_id("true1").innerHTML = "" ;
		}
		if(!fm_reg.companyno.value)
		{
			fm_reg.companyno.focus();
			get_id("true2").innerHTML = "<span style='color:red;'>! Error</span>" ;
			return;
		}else{
			get_id("true2").innerHTML = "" ;
		}
		if(!fm_reg.boss.value)
		{
			fm_reg.boss.focus();
			get_id("true3").innerHTML = "<span style='color:red;'>! Error</span>" ;
			return;
		}else{
			get_id("true3").innerHTML = "" ;
		}

		if(!fm_reg.kind.value)
		{
			fm_reg.kind.focus();
			get_id("true4").innerHTML = "<span style='color:red;'>! Error</span>" ;
			return;
		}else{
			get_id("true4").innerHTML = "" ;
		}
		if(!fm_reg.staff.value)
		{
			fm_reg.staff.focus();
			get_id("true5").innerHTML = "<span style='color:red;'>! Error</span>" ;
			return;
		}else{
			get_id("true5").innerHTML = "" ;
		}
		if(!fm_reg.hp.value)
		{
			fm_reg.hp.focus();
			get_id("true6").innerHTML = "<span style='color:red;'>! Error</span>" ;
			return;
		}else{
			get_id("true6").innerHTML = "" ;
		}

		mail_check(fm_reg.email.value);

		if(!fm_reg.addr1.value)
		{
			get_id("true8").innerHTML = "<span style='color:red;'>! Error</span>" ;
			return;
		}else{
			get_id("true8").innerHTML = "" ;
		}
		if(!fm_reg.charge_name.value)
		{
			fm_reg.charge_name.focus();
			get_id("true12").innerHTML = "<span style='color:red;'>! Error</span>" ;
			return;
		}else{
			get_id("true12").innerHTML = "" ;
		}
		if(!fm_reg.charge_hp.value)
		{
			fm_reg.charge_hp.focus();
			get_id("true13").innerHTML = "<span style='color:red;'>! Error</span>" ;
			return;
		}else{
			get_id("true13").innerHTML = "" ;
		}

		mail_check2(fm_reg.charge_email.value);

        document.fm_reg.target = "hiddenifr";
        document.fm_reg.action = url+".php";
        document.fm_reg.submit();

}
function mail_check(v) {

	var regEmail = /[\w\-]{2,}[@][\w\-]{2,}([.]([\w\-]{2,})){1,3}$/;

	if(!regEmail.test(v)) {

		alert('이메일주소를 정확히 입력해 주세요!');
		fm_reg.email.focus();
		get_id("true7").innerHTML = "<span style='color:red;'>! Error</span>" ;

		return false;

	}

	get_id("true7").innerHTML = "" ;
	return true;

}
function mail_check2(v) {

	var regEmail = /[\w\-]{2,}[@][\w\-]{2,}([.]([\w\-]{2,})){1,3}$/;

	if(!regEmail.test(v)) {

		alert('이메일주소를 정확히 입력해 주세요!');
		fm_reg.charge_email.focus();
		get_id("true14").innerHTML = "<span style='color:red;'>! Error</span>" ;

		return false;

	}

	get_id("true14").innerHTML = "" ;
	return true;

}
</script>

<!-- Contents -->
<div id="contents">

    <? 
		$stNum="02"; 
		$mNum="02_02";
	?>
	<!-- lnb --> 
	<? include $_SERVER["DOCUMENT_ROOT"]."/include/lnb_program.php";  ?>  
		 
	<!-- lnb 끝 -->   





 
	
	<div class="contentArea">

	    <!-- tit_area -->
		<div class="tit_area">
			<p class="location"><img src="/images/comm/shome.gif"><a href="/" >HOME</a><img src="/images/comm/sarrow.gif"><a href=01.php class=here_link>프로그램소개</a><img src="/images/comm/sarrow.gif">일자리 사업</p>

			<h3 class="title">빈 일자리 경력채움 지원사업 온라인 신청</h3>
		</div>
	 <!--//tit_area -->
	 

	 <!-- ###실제컨텐츠영역 -->
		<div class="contents_in">  


			<h4>신청서(사업장)</h4>

			<form name="fm_reg" id="fm_reg" method="post"  style="margin:0">
			
			<table border="0" cellspacing="0" cellpadding="0" class="table_program pd-btm30"> 
			<tr>
				<th class="bor_l" width=140>사업체명</th> 
				<td ><input type="text" name="company"> <span id="true1"></span></td>
			</tr>
			<tr>
				<th class="bor_l">사업자등록번호<br>(고유번호)</th> 
				<td ><input type="text" name="companyno" placeholder="123-12-12345"> <span id="true2"></span></td>
			</tr> 
			<tr>
				<th class="bor_l">대표자</th> 
				<td ><input type="text" name="boss" maxlength="10"> <span id="true3"></span></td>
			</tr> 
			<tr>
				<th class="bor_l">업태(업종)</th> 
				<td ><input type="text" name="kind" maxlength="5"> <span id="true4"></span></td>
			</tr> 
			<tr>
				<th class="bor_l">근로자수</th> 
				<td ><input type="text" name="staff">(명) <span id="true5"></span></td>
			</tr> 
			<tr>
				<th class="bor_l">휴대폰번호</th> 
				<td ><input type="text" name="hp" placeholder="010-1234-5678" maxlength="14"> <span id="true6"></span></td>
			</tr> 
			<tr>
				<th class="bor_l">팩스번호</th> 
				<td ><input type="text" name="fax" placeholder="02-1234-5678" maxlength="14"></td>
			</tr> 

			<tr>
				<th class="bor_l">E-mail</th> 
				<td ><input type="text" name="email" id="email" placeholder="email@email.com"> <span id="true7"></span></td> 
			</tr> 
			<tr>
				<th class="bor_l">주소</th> 
				<td ><input type="text" name="addr1" style="width:500px;">
				<input type="text" name="addr2" style="width:500px;"> <span id="true8"></span></td>
			</tr> 
			<tr>
				<th class="bor_l">컨설팅 요청 내용</th> 
				<td ><input type="checkbox" name="consult" value="1"> 출산용아기 대체인력 지원금&nbsp; <input type="checkbox" name="consult" value="2"> 대체인력 채용지원 서비스&nbsp; <input type="checkbox" name="consult" value="3"> 시간선택제 일자리 지원  <input type="checkbox" name="consult" value="4"> 기타 <span id="true9"></span></td>
			</tr>   
			<tr>
				<th class="bor_l">컨설팅 희망 시간대</th> 
				<td ><input type="checkbox" name="times" value="10:00~12:00"> 10:00~12:00&nbsp; <input type="checkbox" name="times" value="14:00~16:00"> 14:00~16:00 <span id="true10"></span></td>
			</tr>

			<tr>
				<th class="bor_l">대체인력 및<br>시간선택제 채용계획</th> 
				<td ><input type="checkbox" name="timeproject" value="y"> 있음( <input type="text" name="timeproject_num"> 명)&nbsp; <input type="checkbox" name="timeproject" value="n"> 없음 <span id="true11"></span></td>
			</tr> 

			<tr>
				<th class="bor_l">채용담당자 성명</th> 
				<td ><input type="text" name="charge_name"  maxlength="10"> <span id="true12"></span></td>
			</tr> 
			<tr>
				<th class="bor_l">채용담당자 연락처</th> 
				<td ><input type="text" name="charge_hp" placeholder="010-1234-5678" maxlength="14"> <span id="true13"></span></td>
			</tr> 
			<tr>
				<th class="bor_l">E-mail</th> 
				<td ><input type="text" name="charge_email" placeholder="email@email.com"> <span id="true14"></span></td> 
			</tr> 
			</table>
			<div style='width:100%; border-collapse:separate; border-spacing:0px; text-align:center; padding:20px 0;'><a href="javascript:js_BbsRegist(this,'result2');"><img src='/images/program/btn_ok.png'> </a></div>



			</form>
			</div> 
		
		</div>
	<!--//실제컨텐츠영역-->	 


	 </div> 
  </div> 
  <!--//Contents -->
<div style="display:none">  
	<iframe id="hiddenifr" name="hiddenifr" style="width:1000;height:200" marginwidth=0 marginheight=0 scrolling='auto' frameborder="1"></iframe>
</div>


<? include $_SERVER["DOCUMENT_ROOT"]."/include/footer.php"; ?>
    
	