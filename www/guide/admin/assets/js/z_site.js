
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


function form_url(fm_reg){

//alert('1');
        var fm_reg = document.fm_url;

		if(!fm_reg.site_url.value)
		{
			//alert("이름을 입력하십시오.");
			fm_reg.site_url.focus();
			get_id("true_siteurl_chk_div_error").innerHTML = "<span class='comp_msg_red'> * 접속허용 도메인을 입력해 주세요!</span>" ;
			return false;
		}else{
			get_id("true_siteurl_chk_div_error").innerHTML = "" ;
		}

		//alert('1');
        if(!fm_reg.dbclick.value == '1'){
		    alert("처리중입니다.");
            return false;
		}

	    document.getElementById('SetBT').src = "/images/joinevent/bt_ok_l_ing.gif";
	    document.getElementById('SetBT').onclick = '';
	    //document.getElementById('SetBT').style.cursor = 'none';

		dbclick = 1;
		return true;

}