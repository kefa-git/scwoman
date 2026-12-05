$(document).ready(function(){
    prevent_a();
    gnb_UI();
});

function gnb_UI() {
    $('#gnb > li > a').on('mouseenter focus', function(){
		$('#gnb > li > a').css({'padding':'30px 0','border-bottom':'none'});	//이전 오버값 지움
        $('#gnb ul').css({'display':'none'});									//이전 서브메뉴 지움
        $('#header div.bg').css({'display':'none'});							//서브배경 지움
        $(this).css({'padding':'30px 0 24px 0','border-bottom':'5px solid #025fb5'});	//메뉴 오버값 표시
		$(this).next().css({'display':'block'});										//오버된 서브메뉴 표시
        $('#header div.bg').css({'display':'block'});									//서브배경 표시
    });
    $('#header').on('mouseleave', function(){
		$('#gnb > li > a').css({'padding':'30px 0','border-bottom':'none'});
        $('#gnb ul').css({'display':'none'});
        $('#header div.bg').css({'display':'none'});
    });
}

//a 태그 클릭시 이동하지 않도록
function prevent_a() {
	$(document).on('click', 'a[href="#"]', function(e){
	    e.preventDefault();
	});
}


//롤오버 스크립트

function MM_swapImgRestore() { //v3.0

  var i,x,a=document.MM_sr; for(i=0;a&&i<a.length&&(x=a[i])&&x.oSrc;i++) x.src=x.oSrc;

}



function MM_preloadImages() { //v3.0

  var d=document; if(d.images){ if(!d.MM_p) d.MM_p=new Array();

    var i,j=d.MM_p.length,a=MM_preloadImages.arguments; for(i=0; i<a.length; i++)

    if (a[i].indexOf("#")!=0){ d.MM_p[j]=new Image; d.MM_p[j++].src=a[i];}}

}



function MM_findObj(n, d) { //v4.01

  var p,i,x;  if(!d) d=document; if((p=n.indexOf("?"))>0&&parent.frames.length) {

    d=parent.frames[n.substring(p+1)].document; n=n.substring(0,p);}

  if(!(x=d[n])&&d.all) x=d.all[n]; for (i=0;!x&&i<d.forms.length;i++) x=d.forms[i][n];

  for(i=0;!x&&d.layers&&i<d.layers.length;i++) x=MM_findObj(n,d.layers[i].document);

  if(!x && d.getElementById) x=d.getElementById(n); return x;

}



function MM_swapImage() { //v3.0

  var i,j=0,x,a=MM_swapImage.arguments; document.MM_sr=new Array; for(i=0;i<(a.length-2);i+=3)

   if ((x=MM_findObj(a[i]))!=null){document.MM_sr[j++]=x; if(!x.oSrc) x.oSrc=x.src; x.src=a[i+2];}

}

//


	


// 새창띄우기

function openwin(theURL,winName,features) { 

  window.open(theURL,winName,features);

}
//



//png코딩



    function setPng24(obj) {

        obj.width=obj.height=1;

        obj.className=obj.className.replace(/\bpng24\b/i,'');

        obj.style.filter =

        "progid:DXImageTransform.Microsoft.AlphaImageLoader(src='"+ obj.src +"',sizingMethod='image');"

        obj.src='';

        return '';

    }


//관련 사이트 등 셀렉트폼 관련

function MM_jumpMenu(URL){ //v3.0

  if(URL!="") {

    window.open(URL);

  }

}

//


//풀다운메뉴
function menu(formname) {
var target='_blank' // 타겟
if (formname.value==''){
alert ("메뉴를 선택해주세요."); // 메뉴를 선택하지않고 버튼 클릭시 이벤트
}
else {
window.open(document.flink.url.value,target);
// 새창 옵션
// width : 폭
// height : 높이
// status : 상태바
// toolbar : 도구모음
// resizable : 최대화단추
// scrollbars : 스크롤바
document.flink.url.selectedIndex=0; // 새창을 띄우고 풀다운메뉴 선택해제
}
}
//

