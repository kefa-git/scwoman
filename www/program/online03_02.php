 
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

		if(!fm_reg.name1.value)
		{   
			fm_reg.name1.focus();
			get_id("true1").innerHTML = "<span style='color:red;'>!</span>" ;
			return;
		}else{
			get_id("true1").innerHTML = "" ;
		}

		if(!fm_reg.name2.value)
		{
			fm_reg.name2.focus();
			get_id("true1").innerHTML = "<span style='color:red;'>!</span>" ;
			return;
		}else{
			get_id("true1").innerHTML = "" ;
		}
		if(!fm_reg.year.value)
		{
			fm_reg.year.focus();
			get_id("true3").innerHTML = "<span style='color:red;'>!</span>" ;
			return;
		}else{
			get_id("true3").innerHTML = "" ;
		}
		if(!fm_reg.month.value)
		{
			fm_reg.month.focus();
			get_id("true3").innerHTML = "<span style='color:red;'>!</span>" ;
			return;
		}else{
			get_id("true3").innerHTML = "" ;
		}
		if(!fm_reg.day.value)
		{
			fm_reg.day.focus();
			get_id("true3").innerHTML = "<span style='color:red;'>!</span>" ;
			return;
		}else{
			get_id("true3").innerHTML = "" ;
		}
		if(!fm_reg.addr1.value)
		{
			fm_reg.addr1.focus();
			get_id("true4").innerHTML = "<span style='color:red;'>!</span>" ;
			return;
		}else{
			get_id("true4").innerHTML = "" ;
		}
		if(!fm_reg.hp.value)
		{
			fm_reg.hp.focus();
			get_id("true5").innerHTML = "<span style='color:red;'>!</span>" ;
			return;
		}else{
			get_id("true5").innerHTML = "" ;
		}

		mail_check(fm_reg.email.value);


		if(!fm_reg.school0101.value||!fm_reg.school0102.value||!fm_reg.school0103.value||!fm_reg.school0104.value)
		{
			get_id("true7").innerHTML = "<span style='color:red;'>! Error</span>" ;
			return;
		}else{
			get_id("true7").innerHTML = "" ;
		}

		if(!fm_reg.career0101.value||!fm_reg.career0102.value||!fm_reg.career0103.value||!fm_reg.career0104.value)
		{
			get_id("true8").innerHTML = "<span style='color:red;'>! Error</span>" ;
			return;
		}else{
			get_id("true8").innerHTML = "" ;
		}
		if(!fm_reg.jobs.value)
		{
			fm_reg.jobs.focus();
			get_id("true11").innerHTML = "<span style='color:red;'>! Error</span>" ;
			return;
		}else{
			get_id("true11").innerHTML = "" ;
		}
		if(!fm_reg.pays.value)
		{
			fm_reg.pays.focus();
			get_id("true12").innerHTML = "<span style='color:red;'>! Error</span>" ;
			return;
		}else{
			get_id("true12").innerHTML = "" ;
		}
		if(!fm_reg.etcs.value)
		{
			fm_reg.etcs.focus();
			get_id("true15").innerHTML = "<span style='color:red;'>! Error</span>" ;
			return;
		}else{
			get_id("true15").innerHTML = "" ;
		}

        document.fm_reg.target = "hiddenifr";
        document.fm_reg.action = url+".php";
        document.fm_reg.submit();

}
function mail_check(v) {

	var regEmail = /[\w\-]{2,}[@][\w\-]{2,}([.]([\w\-]{2,})){1,3}$/;

	if(!regEmail.test(v)) {

		alert('이메일주소를 정확히 입력해 주세요!');
		fm_reg.email.focus();
		get_id("true6").innerHTML = "<span style='color:red;'>! Error</span>" ;

		return;

	}

	get_id("true6").innerHTML = "" ;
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

			<form name="fm_reg" id="fm_reg" method="post"  style="margin:0" target="hiddenifr">

			<h4>신청서(참여자)</h4>
			
			
			<table border="0" cellspacing="0" cellpadding="0" class="table_program pd-btm30"> 
			<tr>
				<th class="bor_l" width=140>성명</th> 
				<td >한자 <input type="text" name="name1"> 한글 <input type="text" name="name2">  <span id="true1"></span></td>
			</tr>
			<tr>
				<th class="bor_l">생년월일</th> 
				<td > 
				
                     <select name="year" id="year" style="border:#e4e4e4 solid 1px; width:70px;">
                                    <option value="">::::</option>
                                    <?                                  
									for ($i = 2000; $i>=1950; $i--)
									{
                                  	?>
                                  	<option value="<?= $i ?>"><?= $i ?></option>
                                  	<?
									}
                                  ?>
                     </select>년
				
                     <select name="month" id="month" style="border:#e4e4e4 solid 1px; width:50px;">
                                  	<option value="">::</option>
                                  <?                                  
                                  for ($i = 1; $i<= 12; $i++)
								  {                                  	
                                  	if ($i < 10)
									{
                                  		$iStr = "0" . $i;
									}
                                  	else 
									{
                                  		$iStr = "" . $i;
									}                                  	
                                  	?>
                                  	<option value="<?= $iStr ?>"><?= $iStr ?></option>
                                  	<?
                              	  }
                                  ?>
                    </select>월

                    <select name="day" id="" style="border:#e4e4e4 solid 1px; width:50px;">
                                  <option value="">::</option>
                                  <?                                  
                                  for ($i = 1; $i<= 31; $i++)
								  {                                  	
                                  	if ($i < 10)
									{ 
                                  		$iStr = "0" . $i;
									}
                                  	else 
									{
                                  		$iStr = "" . $i;
                                  	}
                                  	?>
                                  	<option value="<?= $iStr ?>"><?= $iStr ?></option>
                                  	<?
                              	  }
                                  ?>
                                  
                    </select>


					<span id="true3"></span>
				</td>
			</tr> 
			<tr>
				<th class="bor_l">주소</th> 
				<td ><input type="text" name="addr1" style="width:500px;" placeholder="기본주소"> <span id="true4"></span><br>
				<input type="text" name="addr2" style="width:500px;" placeholder="나머지 주소"></td>
			</tr> 
			<tr>
				<th class="bor_l">휴대폰번호</th> 
				<td ><input type="text" name="hp" placeholder="010-1234-5678" maxlength="14"> <span id="true5"></span></td>
			</tr> 
			<tr>
				<th class="bor_l">E-mail</th> 
				<td ><input type="text" id="email" name="email" placeholder="email@email.com"> <span id="true6"></span></td> 
			</tr> 
			<tr>
				<th class="bor_l">학력  <span id="true7"></span></th> 
				<td >
				
						<table border="0" cellspacing="0" cellpadding="0" class="table_program_in"> 
						<tr>
							<th class="bor_l">학교명</th> 
							<th class="bor_l">재학기간</th> 
							<th class="bor_l">전공</th> 
							<th>학위</th>  
						</tr>
						<tr>
							<td class="bor_l"><input type="text" name="school0101"></td> 
							<td class="bor_l"><input type="text" name="school0102"></td> 
							<td class="bor_l"><input type="text" name="school0103"></td> 
							<td><input type="text" name="school0104"></td> 
						</tr> 
						<tr>
							<td class="bor_l"><input type="text" name="school0201"></td> 
							<td class="bor_l"><input type="text" name="school0202"></td> 
							<td class="bor_l"><input type="text" name="school0203"></td> 
							<td><input type="text" name="school0204"></td> 
						</tr> 
						<tr>
							<td class="bor_l"><input type="text" name="school0301"></td> 
							<td class="bor_l"><input type="text" name="school0302"></td> 
							<td class="bor_l"><input type="text" name="school0303"></td> 
							<td><input type="text" name="school0304"></td> 
						</tr> 
						<tr>
							<td class="bor_l"><input type="text" name="school0401"></td> 
							<td class="bor_l"><input type="text" name="school0402"></td> 
							<td class="bor_l"><input type="text" name="school0403"></td> 
							<td><input type="text" name="school0404"></td> 
						</tr>
						</table>
				
				
				</td>
			</tr> 
			<tr>
				<th class="bor_l">경력  <span id="true8"></span></th> 
				<td >
				
						<table border="0" cellspacing="0" cellpadding="0" class="table_program_in"> 
						<tr>
							<th class="bor_l">직장명</th> 
							<th class="bor_l">근무기간</th> 
							<th class="bor_l">최종직위</th> 
							<th>담당직무</th>  
						</tr>
						<tr>
							<td class="bor_l"><input type="text" name="career0101"></td> 
							<td class="bor_l"><input type="text" name="career0102" placeholder="2000.08.10~2003.09.01"></td> 
							<td class="bor_l"><input type="text" name="career0103"></td> 
							<td><input type="text" name="career0104"></td> 
						</tr> 
						<tr>
							<td class="bor_l"><input type="text" name="career0201"></td> 
							<td class="bor_l"><input type="text" name="career0202" placeholder="2000.08.10~2003.09.01"></td> 
							<td class="bor_l"><input type="text" name="career0203"></td> 
							<td><input type="text" name="career0204"></td> 
						</tr> 
						<tr>
							<td class="bor_l"><input type="text" name="career0301"></td> 
							<td class="bor_l"><input type="text" name="career0302" placeholder="2000.08.10~2003.09.01"></td> 
							<td class="bor_l"><input type="text" name="career0303"></td> 
							<td><input type="text" name="career0304"></td> 
						</tr> 
						<tr>
							<td class="bor_l"><input type="text" name="career0401"></td> 
							<td class="bor_l"><input type="text" name="career0402" placeholder="2000.08.10~2003.09.01"></td> 
							<td class="bor_l"><input type="text" name="career0403"></td> 
							<td><input type="text" name="career0404"></td>  
						</tr>
						<tr>
							<td class="bor_l"><input type="text" name="career0501"></td> 
							<td class="bor_l"><input type="text" name="career0502" placeholder="2000.08.10~2003.09.01"></td> 
							<td class="bor_l"><input type="text" name="career0503"></td> 
							<td><input type="text" name="career0504"></td>  
						</tr>
						</table>
				
				
				</td>
			</tr> 
			<tr>
				<th class="bor_l">자격면허</th> 
				<td ><input type="text" name="qualification1" style="width:500px;"><br><input type="text" name="qualification2" style="width:500px;"> <span id="true9"></span></td>
			</tr> 
			<tr>
				<th class="bor_l">컴퓨터활용</th> 
				<td ><input type="checkbox" name="computer" value="1"> 문서작성&nbsp; <input type="checkbox" name="computer" value="2"> EXCEL&nbsp; <input type="checkbox" name="computer" value="3"> 기타 <input type="text" name="computer_etc">  <span id="true10"></span></td>
			</tr> 
			<tr>
				<th class="bor_l">취업희망직종</th> 
				<td ><input type="text" name="jobs" style="width:500px;"> <span id="true11"></span></td>
			</tr> 
			<tr>
				<th class="bor_l">희망급여</th> 
				<td ><input type="text" name="pays" maxlength="3">만원 <font class="stxt_red">*희망급여는 만원 단위로 입력하세요. 예)월3,000,000원 -> 300</font>  <span id="true12"></span></td>
			</tr> 
			<tr>
				<th class="bor_l">취약계층유형</th> 
				<td ><input type="checkbox" name="types" value="1"> 해당없음&nbsp; <input type="checkbox" name="types" value="2"> 저소득층&nbsp; <input type="checkbox" name="types" value="3"> 만 55세이상 고령자&nbsp; <input type="checkbox" name="types" value="4"> 장애인&nbsp; <input type="checkbox" name="types" value="5"> 경력단절여성&nbsp; <input type="checkbox" name="types" value="6"> 기타  <span id="true13"></span></td>
			</tr> 
			<tr>
				<th class="bor_l">지원경로</th> 
				<td ><input type="checkbox" name="urls" value="1"> 홈페이지&nbsp; <input type="checkbox" name="urls" value="2"> 교차로&nbsp; <input type="checkbox" name="urls" value="3"> 게시판&nbsp; <input type="checkbox" name="urls" value="4"> 전단지&nbsp; <input type="checkbox" name="urls" value="5"> 기타  <span id="true14"></span></td>
			</tr>
			<tr>
				<th class="bor_l">자기소개</th> 
				<td ><textarea name="etcs" rows="8" cols="90"></textarea><br><font class="stxt_red">*자기소개는 1차 서류전형의 중요한 기준이 될 수 있으니 성실히 작성하여 주시기 바랍니다.</font>  <span id="true15"></span></td>
			</tr> 
			</table>
			<div style='width:100%; border-collapse:separate; border-spacing:0px; text-align:center; padding:20px 0;'><a href="javascript:js_BbsRegist(this,'result1');"><img src='/images/program/btn_ok.png'></a></div>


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
    
