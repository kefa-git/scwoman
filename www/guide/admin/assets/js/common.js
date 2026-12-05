function get_id(t){	return document.getElementById(t); }
function getUrl(url){location.href = url;}
function search_page(page)
{
		document.fm_list.page.value = page;
		document.fm_list.submit();
}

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

function trim(str, chr){
	var chr = '\\'+chr || '\\s';
	var myReg = new RegExp('^'+chr+'+|'+chr+'+$', 'g');
	return str.replace(myReg, '');
}

function isEng(str) { 
	for(var i=0;i<str.length;i++){ 
		achar = str.charCodeAt(i); 
	if( achar > 128 ){ 
		return false; 
		} 
	} 
	return true; 
} 

function search_date(down)
{
		var frm = document.search;

		var sdate_val = get_id("sdate").value ;
		var edate_val = get_id("edate").value ;
		
	/*
		if(sdate_val!="" && edate_val!=""){
		
		}else{
			alert("날짜를 선택하세요");
		}
	*/
		get_id("sdate_submit").value = sdate_val;
		get_id("edate_submit").value = edate_val;


		frm.submit();
}

function search_date_page(page)
{
		var sdate = get_id("sdate").value ;
		var edate = get_id("edate").value ;

		get_id("sdate_next").value = sdate;
		get_id("edate_next").value = edate;

		document.coupon_form.page.value = page;
		document.coupon_form.submit();

}

function toclipboard(str)
{
		str.select();
		var clip = str.createTextRange();
		clip.execCommand('copy');
		//alert(str.value);
		alert ('클립보드에 복사되었습니다. Ctrl+V로 붙히기 하세요');
}

function toclipboards(str,gcode,bno)
{
		str.select();
		var clip = str.createTextRange();
		clip.execCommand('copy');
		//alert(str.value);
		alert ('클립보드에 복사되었습니다. Ctrl+V로 붙히기 하세요');
		CopyCounts(gcode,bno);
}

function CopyCounts(gcode,bno){

		//alert('1');
		document.fm_source.RETURN_FK_G_CODE.value = gcode;
		document.fm_source.RETURN_FK_NO.value = bno;
		document.fm_source.target = "sub_save_if";
		document.fm_source.action = "partner_banner_copy_proc.php";
		document.fm_source.submit();
}


var init_copy = true;

function copyText(txt) 
{
    if(txtbox.value == "") {
        alert("클립보드에 저장할 문자를 입력 하세요.");
        txtbox.focus();
        return;
    }
	if(init_copy == false) 
	{
		init_copy = true;

		var oTag = eval(txt); 
		var oRange = oTag.createTextRange(); 
		oRange.execCommand("Copy"); 
  
		init_copy = false;
	}
	else
	{
		var oTag = eval(txt); 
		var oRange = oTag.createTextRange(); 
		oRange.execCommand("Copy");
	}
	alert("[" + txtbox.value + "]가 클립보드에 저장되었습니다. Ctrl+v를 눌러보세요.");
    txtbox.select();
}


function form_check1(mode,url){

    var fm_reg = document.fm_reg;

	if(!fm_reg.corpNm.value)
	{
		get_id("true_corpNm_chk_div_error").innerHTML = "<span class='comp_msg_red'> * 거래처명을 입력해 주세요!</span>" ;
		return ;
	}else{
		get_id("true_corpNm_chk_div_error").innerHTML = "" ;
	}

    if(fm_reg.dbclick.value == '1'){
	    alert("처리중입니다.");
	    return ;
	}

	fm_reg.dbclick.value = 1;
	fm_reg.mode.value = mode;
	fm_reg.target = "save_if";
	fm_reg.action = url+".php";
	fm_reg.submit();

}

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