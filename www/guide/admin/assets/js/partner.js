
function get_id(t){	return document.getElementById(t); }

function f_bank(n){
   if(n==0){
            bangof.style.display = 'none';
   }else{
            bangof.style.display = 'block';
   }
}


function ctrl_field(val)
{
	if (val) copy_field();
	else clear_field();
}

function clear_field()
{
	var form = document.fm_edit;
	form.getman.value = "";
	form.mobile01_2.value = "";
	form.mobile02_2.value = "";
	form.mobile03_2.value = "";
}

function form_check(fm_reg){

//alert('1');
        var fm_reg = document.fm_reg;

		if(!fm_reg.cp_company.value)
		{
			//alert("이름을 입력하십시오.");
			fm_reg.cp_company.focus();
			get_id("true_name_chk_div_error").innerHTML = "<span class='comp_msg_red'>* 이름을 입력해주세요 (수정불가)</span>" ;
			return false;
		}else{
			get_id("true_name_chk_div_error").innerHTML = "" ;
		}

		if(!fm_reg.cp_id.value)
		{
			fm_reg.cp_id.focus();
			get_id("true_id_chk_div_error").innerHTML = "<span class='comp_msg_red'>* 파트너 제휴아이디를 입력해주세요 (수정불가)</span>" ;
			return false;
		}else{
		    get_id("true_id_chk_div_error").innerHTML = "" ;
		}
		if(!fm_reg.cp_pw.value)
		{
			fm_reg.cp_pw.focus();
			//alert('1');
			get_id("true_pw_chk_div_error").innerHTML = "<span class='comp_msg_red'>* 리포트 페이지에 접속할 비밀번호를 입력해주세요</span>" ;
			return false;
		}else{
		    get_id("true_pw_chk_div_error").innerHTML = "" ;
		}
		/* 버즈몬에서는 커미션을 파트너마다 설정하지 않고 상품마다 설정함
		if(!fm_reg.cp_commission.value)
		{   
			fm_reg.cp_commission.focus();
			get_id("true_commission_chk_div_error").innerHTML = "<span class='comp_msg_red'>* 커미션을 입력해 주세요!.</span>" ;
			return false;
		}else{
		    get_id("true_commission_chk_div_error").innerHTML = "" ;
		}  버즈몬에서 사용하지 않음 - 버즈몬 자체 닉네임*/
		if(!fm_reg.cp_nickname.value)
		{
			fm_reg.cp_nickname.focus();
			get_id("true_nickname_chk_div_error").innerHTML = "<span class='comp_msg_red'>* 닉네임을 입력하십시오.</span>" ;
			return false;
		}else{
		    get_id("true_nickname_chk_div_error").innerHTML = "" ;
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
		if(!fm_reg.cp_email.value)
		{
			fm_reg.cp_email.focus();
			get_id("true_email_chk_div_error").innerHTML = "<span class='comp_msg_red'>* 이메일을 입력하십시오.</span>" ;
			return false;
		}else{
		    get_id("true_email_chk_div_error").innerHTML = "" ;
		}
        /*
        if(!fm_reg.dbclick.value == '1'){
		    alert("처리중입니다.");
            return false;
		}
        */
        //document.fm_reg.target = "sub_save_if";
	    //document.getElementById('SetBT').src = "/market/img/btn_ing.gif";
	    //document.getElementById('SetBT').onclick = '';
	    //document.getElementById('SetBT').style.cursor = 'none';
		//dbclick = 1;
		//return true;

        document.fm_reg.target = "sub_save_if";
        document.fm_reg.action = "partner_proc.php";
        document.fm_reg.submit();

}


function form_info_check(fm_reg){

//alert('1');
        var fm_reg = document.fm_reg;

		if(!fm_reg.cp_pw.value)
		{
			fm_reg.cp_pw.focus();
			//alert('1');
			get_id("true_pw_chk_div_error").innerHTML = "<span class='comp_msg_red'>* 수정하시려면 현재의 비밀번호를 입력하십시오.</span>" ;
			return false;
		}else{
		    get_id("true_pw_chk_div_error").innerHTML = "* 정보를 수정하시려면 비밀번호를 입력해 주세요. " ;
		}
		if(fm_reg.cp_pw_new.value){

			if(!fm_reg.cp_pw_re.value){
				fm_reg.cp_pw_re.focus();
				get_id("true_pw_re_chk_div_error").innerHTML = "<span class='comp_msg_red'>* 변경할 비밀번호를 다시한번 입력하십시오.</span>" ;
				return false;
			}else{
				get_id("true_pw_re_chk_div_error").innerHTML = "* 변경할 비밀번호를 다시한번 입력하십시오. " ;
			}

			if(fm_reg.cp_pw_new.value != fm_reg.cp_pw_re.value){
				get_id("true_pw_re_chk_div_error").innerHTML = "<span class='comp_msg_red'>* 변경하시려는 비밀번호와 일치하지 않습니다.</span>" ;
			}else{
				get_id("true_pw_re_chk_div_error").innerHTML = "* 변경하시려는 비밀번호와 일치합니다. " ;
			}

		}else{
		    get_id("true_pw_new_chk_div_error").innerHTML = "* 비밀번호 변경시에만 입력하십시오.  " ;
		}

		if(!fm_reg.cp_tel.value)
		{
			fm_reg.cp_tel.focus();
			get_id("true_tel_chk_div_error").innerHTML = "<span class='comp_msg_red'>* 휴대폰번호를 입력하십시오.</span>" ;
			return false;
		}else{
		    get_id("true_tel_chk_div_error").innerHTML = "* 연락가능한 휴대폰번호를 입력해 주세요. " ;
		}

		if(!fm_reg.cp_email.value)
		{
			fm_reg.cp_email.focus();
			get_id("true_email_chk_div_error").innerHTML = "<span class='comp_msg_red'>* 이메일을 입력하십시오.</span>" ;
			return false;
		}else{
		    get_id("true_email_chk_div_error").innerHTML = "* 연락가능한 이메일을 입력해 주세요" ;
		}
        /*
        if(!fm_reg.dbclick.value == '1'){
		    alert("처리중입니다.");
            return false;
		}
        */
        //document.fm_reg.target = "sub_save_if";
	    //document.getElementById('SetBT').src = "/market/img/btn_ing.gif";
	    //document.getElementById('SetBT').onclick = '';
	    //document.getElementById('SetBT').style.cursor = 'none';
		//dbclick = 1;
		//return true;

        document.fm_reg.target = "sub_save_if";
        document.fm_reg.action = "partner_info_proc.php";
        document.fm_reg.submit();

}