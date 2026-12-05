function login(url){
	var f = document.login_form ;
	if( trim(f.id.value," ") == ""){
		alert("아이디를 입력하세요") ;
		f.id.value = "" ;
		f.id.focus() ;
		return ;
	}
	else if( trim(f.pass.value," ") == "" )
	{
		alert("비밀번호를 입력하세요") ;
		f.pass.value = "" ;
		f.pass.focus() ;
		return ;
	}
	f.target = "save_if";
	f.action = url+".php";
	f.submit() ;
}

function partner_login(url){
	var f = document.login_form ;
	if( trim(f.id.value," ") == ""){
		alert("아이디를 입력하세요") ;
		f.id.value = "" ;
		f.id.focus() ;
		return ;
	}
	else if( trim(f.pass.value," ") == "" )
	{
		alert("주민번호를 입력하세요") ;
		f.pass.value = "" ;
		f.pass.focus() ;
		return ;
	}
	f.target = "save_if";
	f.action = url+".php";
	f.submit() ;
}

function form_check(fm_reg){

        var fm_reg = document.fm_reg;

		if(!fm_reg.cp_company.value) 
		{
			//alert("이름을 입력하십시오.");
			fm_reg.cp_company.focus();
			get_id("true_name_chk_div_error").innerHTML = "<span class='comp_msg_red'>* 이름을 입력하십시오</span>" ;
			return false;
		}else{
			get_id("true_name_chk_div_error").innerHTML = "" ;
		}
		if(!fm_reg.cp_id.value)
		{
			fm_reg.cp_id.focus();
			get_id("true_id_chk_div_error").innerHTML = "<span class='comp_msg_red'>* 계정을 입력하십시오.</span>" ;
			return false;
		}else{
		    get_id("true_id_chk_div_error").innerHTML = "" ;
		}
		if(!fm_reg.cp_pw.value)
		{
			fm_reg.cp_pw.focus();
			//alert('1');
			get_id("true_pw_chk_div_error").innerHTML = "<span class='comp_msg_red'>* 접속비번을 입력하십시오.</span>" ;
			return false;
		}else{
		    get_id("true_pw_chk_div_error").innerHTML = "" ;
		}
		if(!fm_reg.cp_tel1.value)
		{
			fm_reg.cp_tel1.focus();
			get_id("true_tel_chk_div_error").innerHTML = "<span class='comp_msg_red'>* 휴대폰번호를 입력하십시오.</span>" ;
			return false;
		}else{
		    get_id("true_tel_chk_div_error").innerHTML = "" ;
		}
		if(!fm_reg.cp_tel2.value)
		{
			fm_reg.cp_tel2.focus();
			get_id("true_tel_chk_div_error").innerHTML = "<span class='comp_msg_red'>* 휴대폰번호를 입력하십시오.</span>" ;
			return false;
		}else{
		    get_id("true_tel_chk_div_error").innerHTML = "" ;
		}
		if(!fm_reg.cp_tel3.value)
		{
			fm_reg.cp_tel3.focus();
			get_id("true_tel_chk_div_error").innerHTML = "<span class='comp_msg_red'>* 휴대폰번호를 입력하십시오.</span>" ;
			return false;
		}else{
		    get_id("true_tel_chk_div_error").innerHTML = "" ;
		}
        document.fm_reg.target = "save_if";
        document.fm_reg.action = "get.reg.php";
        document.fm_reg.submit();
}