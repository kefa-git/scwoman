 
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
		if (fm_reg.agree.checked!=true)
		{
			alert('약관에 동의 해 주셔야 회원가입이 정상적으로 이루어집니다');
			fm_reg.agree.focus();
			get_id("true0").innerHTML = "<span style='color:red;'>!약관 및 개인정보수집에 동의합니다.</span>" ;
			return ;
		}else{
			get_id("true0").innerHTML = "약관 및 개인정보수집에 동의합니다." ;
		}

        document.fm_reg.action = url+".php";
        document.fm_reg.submit();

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


			<form name="fm_reg" method="post"  style="margin:0">
 
 
			<h4>신청안내</h4>
			<div class="program_list pd-btm20">
			온라인 신청 접수 후, 참여자는 서류전형을 거쳐서 교육수강이 확정이 되며, 사업장은 컨설팅 적격여부 확인 후 개별 통보예정입니다. </div>

 
			<h4>신청대상</h4>
			<div class="program_list pd-btm20">
			대체인력 및 시간선택제로의 취업을 희망하는 구직자<br>
			대체인력 및 시간선택제를 구인하는 기업</div>


			<h4>신청결과 확인방법</h4>
			<div class="program_list pd-btm20">
			개인정보수집 및 이용 동의 -> 신청서작성 -> 신청결과 확인</div>


			<h4>신청방법</h4>
			<div class="program_list pd-btm50"><img src='/images/program/step.png'> </div>


			
			
			<table border="0" cellspacing="0" cellpadding="0" class="table_style3 pd-btm30">
			<tr>
				<th>개인정보 이용에 대한 동의서</th>
				</tr>
					<td>
				
					1. 지역·산업맞춤형 일자리창출 지원사업 참여에 있어 개인을 고유하게 구별하기 위해 부여된 식별정보(주민등록번호 등)를<br>&nbsp;&nbsp;&nbsp; 포함한 개인정보를 다음과 같이 전산망 등에 수집․관리하고 있습니다. <br><br>
 
					<table style='padding:10px; background-color:#efefef;'>
					<tr>
						<td>◦개인정보의 수집․이용 목적 : 참여자 선정·관리, 개인별 참여이력 관리 및 취업지원, 정부재정지원 활동 지원사업 중복참여 여부, 고용보험 이력 조회, 지역·산업맞춤형 일자리창출 지원사업 실적․성과 평가 등에 활용<br>
					◦수집하는 개인정보 항목 : 성명, 주민등록번호, 연락처, 사업자등록 및 연매출<br>
					◦개인정보의 보유 및 이용기간 : 전산망에서 수집 및 계속 관리<br>
					◦개인정보의 제공 : 타법령 등에 의하여 실시되는 복지 및 일자리 사업의 적절한 대상자 선정과 관리의 목적으로 제공</td>
					</tr>
					</table>
					
					<br><br>

					2. 지역·산업맞춤형 일자리창출 지원사업에 참여하기 위해서는 개인을 고유하게 구별하기 위해 부여된 식별정보<br>&nbsp;&nbsp;&nbsp; (주민등록번호 등)를 포함한 개인정보가 필요하며, 고용노동부, 해당 지차단체 및 수행기관(취업지원 수행기관 포함)은<br>&nbsp;&nbsp;&nbsp;  ｢개인정보보호법｣에 따라 참여자로부터 제공받는 개인정보를 보호합니다.<br><br>
					3. 고용노동부, 해당 지차단체 및 수행기관(취업지원 수행기관 포함)은 개인정보를 처리 목적에 필요한 범위에서<br>&nbsp;&nbsp;&nbsp; 적합하게 처리하고 그 목적 외의 용도로 사용하지 않으며 개인정보를 제공한 참여자는 언제나 자신이 입력한 개인정보의<br>&nbsp;&nbsp;&nbsp; 열람․수정을 신청할 수 있습니다. <br><br>
					4. 지역·산업맞춤형 일자리창출 지원사업 참여결과로 인한 수혜사항(이력)이 타법령 등에 의하여 실시되는 복지 및 활동 지원<br>&nbsp;&nbsp;&nbsp; 사업의 적절한 대상자 선정과 관리의 목적으로 제공될 수 있음에 동의합니다. <br><br>
					5. 본인은 위 1~4의 내용에 따른 지역·산업맞춤형 일자리창출 지원사업 참여·운영을 위해 개인식별정보 (주민등록번호 등)를<br>&nbsp;&nbsp;&nbsp; 제공할 것을 동의합니다.
				
				
				
				</td>
			</tr>
			</table>
			<div style='width:100%; border-collapse:separate; border-spacing:0px; text-align:center; padding:20px 0;'><input type="checkbox" id="agree" name="agree" value="1"><span id="true0">약관 및 개인정보수집에 동의합니다.</span></div>

			<!-- ###실제컨텐츠영역 -->
		<div class="contents_in">  

			<div style='width:100%; border-collapse:separate; border-spacing:0px; text-align:center; padding:120px 0 0 0;'>
			
				<a href="javascript:js_BbsRegist(this,'online03_02');"><img src='/images/program/btn_sel01.png'></a> &nbsp;&nbsp; <a href="javascript:js_BbsRegist(this,'online03_03');"><img src='/images/program/btn_sel02.png'></a>
			
			</div> 
		
		</div>
			</form>
	<!--//실제컨텐츠영역-->	 


			<!-- <div style='width:100%; border-collapse:separate; border-spacing:0px; text-align:center; padding:20px 0;'><a href="online02.php"><img src='/images/program/btn2.png'></a></div> -->

		
		</div>
	<!--//실제컨텐츠영역-->	 


	 </div> 
  </div> 
  <!--//Contents -->



<? include $_SERVER["DOCUMENT_ROOT"]."/include/footer.php"; ?>
    
	