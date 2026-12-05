 
<? include $_SERVER["DOCUMENT_ROOT"]."/include/comm.php"; ?>
<? include $_SERVER["DOCUMENT_ROOT"]."/community/com.php"; ?>
<?php
if(!$_COOKIE['COOKIE_ADID']) EXIT;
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
<? include $_SERVER["DOCUMENT_ROOT"]."/include/header.php"; ?>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8">

	 <!-- Visual -->
	<!-- <div id="visual" class="subtop_introduce">  -->
	<!-- </div>  -->
	<!--//Visual -->
<style>
.big_div{height:60px; padding: 20px 25px; background-color:#ECEBE4; border: 1px solid #ddd; line-height: 1.7; margin-bottom: 30px;}
</style>
<!-- Contents -->
<div id="contents">

    <?php
		$stNum="03"; 
		$mNum="03_05";
	?>
	<!-- lnb --> 
	<? include $_SERVER["DOCUMENT_ROOT"]."/include/lnb_guide.php";  ?>  
		 
	<!-- lnb 끝 -->   
	
	<div class="contentArea">

	    <!-- tit_area -->
		<div class="tit_area">
			<p class="location"><img src="/images/comm/shome.gif"><a href="/" >HOME</a><img src="/images/comm/sarrow.gif"><a href="#" class="here_link">배너관리</a></p><h3 class="title">배너관리</h3>
		</div>
	 <!--//tit_area -->


	 <!-- ###실제컨텐츠영역 -->
		<div class="contents_in box">
			<h4 class="tit">
				메인화면 배너관리 영역입니다.
            </h4>
			<div class="big_div">
				<ul class="job_notice">
					<li><img src="/images/guide/sub_title.png"> <b>A영역</b><span>메인 중앙 배너관리</span></li>
                    <li><img src="/images/guide/sub_title.png"> <b>B영역</b><span>우측 하단 배너관리</span></li>
                </ul>
            </div>
<?php
include ("../lib/class.db.php");
include ("../lib/sc.Class.php");

$CallLB = new LbFront; 

$resultCn = $CallLB->getAtField("count(*)","sc_banner","");

$getIdx = $_REQUEST["getIdx"];

if($getIdx){

	$strTable = " sc_banner as a";
	$strField = " a.* ";
	$strWhere.= " WHERE a.idx = {$getIdx}";
	$result = $CallLB->getAtFieldSelect($strField,$strTable,$strWhere);
	if($result){
		$row = $result->fetch_object();
		$bArea   = $row->bArea;
		$bDir    = $row->bDir;
		$bFile   = $row->bFile;
		$bDir2   = $row->bDir2;
		$bFile2  = $row->bFile2;
		$bLink   = $row->bLink;
		$bTarget = $row->bTarget;
		$sample_Thumb = $bDir.$bFile;
		$sample_Thumb2 = $bDir2.$bFile2;
	}
	$mode = "Edit";
	$strBtnTxt = "수정하기";
}else{
	$mode = "Regi";
	$strBtnTxt = "저장하기";
}
$pcTextA = "(2000px X 410px)";
$pcTextB = "(608px X 307px)";

?>
            <div class="clearfix">
                <div class="total">
                    <p>총 배너 <span class="point"><?=$resultCn?></span>건  &nbsp;&nbsp;&nbsp;&nbsp;
					<?if($getCookieAdId){?>
						<a href="com_login.php?mode=out">[로그아웃]</a>
					<?}?>
					</p>
                </div>
            </div>
		</div>

		<div class="contents_in box">

            <h4 class="tit"><i class="fas fa-dot-circle"></i>배너등록 <!-- <span class="ing_tit">모집중</span> <span class="end_tit">모집완료</span> --></h4>

			<form id="myform" name="myform" style="margin:0" method="post" accept-charset="utf-8" enctype="multipart/form-data">
			<INPUT TYPE="hidden" NAME="mode" value="<?=$mode?>">
			<INPUT TYPE="hidden" NAME="getIdx" value="<?=$getIdx?>">

            <table class="b_view">
                <caption></caption>
                <colgroup>
                    <col width="20%">
                    <col width="80%">
                </colgroup>
                <thead>
                    <th colspan="2" class="txt_center">배너등록</th>
                </thead>
                <tbody>
                    <tr>
                        <th class="workplace">배너구역</th>
                        <td>
							<select name="getArea">
								<option value="A" <?php if(!$bArea||$bArea=='A') echo "selected";?>>A 구역 <?php echo $pcTextA?>
								<option value="B" <?php if($bArea=='B') echo "selected";?>>B 구역 <?php echo $pcTextB?>
							</select>
						</td>
                    </tr>
                    <tr>
                        <th class="workplace">배너이미지 * </th>
                        <td>
							<input type="file" class="form-file-input form-control" name="image" id="image" accept="image/*" onchange="readURL(this);">
							<div class="input-group mb-3">
								<div><img id="preview" src="<?php echo $sample_Thumb?>" style="max-width:86px;"></div>
							</div>
						</td>
                    </tr>
                    <tr>
                        <th class="workplace">배너링크</th>
                        <td><input type="text" name="getLink" id="getLink" placeholder="예) http://" style="color:#0066FF;width:300px;" value="<?=$bLink?>"/> <span class="styleMsg" id="ture_link_chk_div_error"></span></td>
                    </tr>


                    <tr>
                        <th class="workplace">PDF 또는 이미지파일 </th>
                        <td>
							<input type="file" class="form-file-input form-control" name="image2" id="image2" accept="application/pdf, image/*">
							<div class="input-group mb-3">
<?php
						if($sample_Thumb2){ 
							$fileEx = dirname($sample_Thumb2);
							if($fileEx=='pdf'||$fileEx=='PDF'){
?>
								<div><?php echo $sample_Thumb2?> <INPUT TYPE="button" value="삭제" onclick="javascript:;"></div>
<?php
							}else{
?>
								<div><img id="preview" src="<?php echo $sample_Thumb?>" style="max-width:86px;"></div>
<?php
							}
						}
?>
							</div>
						</td>
                    </tr>


                    <tr>
                        <th class="workplace">타겟</th>
                        <td>
							<select name="getTarget">
								<option value="_self" <?php if(!$bTarget||$bTarget=='_self') echo "selected";?>>_self(기존창)
								<option value="_blank" <?php if($bTarget=='_blank') echo "selected";?>>_blank(새 창)
							</select>
						</td>
                    </tr>
                </tbody>
            </table>
			<span style="comp_msg_red" id="true_error"></span>
			<div class="confirm"><span class="btn btn_write clearfix"><a href="javascript:onSave('<?php echo $mode?>','_getBanner');" class="apply_btn lock" id="true_send"><?php echo $strBtnTxt?></a></span> </div>

			</form>


            <h4 class="tit"><i class="fas fa-dot-circle"></i>배너 목록 <!-- <span class="ing_tit">모집중</span> <span class="end_tit">모집완료</span> --></h4>


            <table class="b_list "><!-- job_board -->
				<caption>배너관리</caption>
				<colgroup>
					<col/>
					<col/>
					<col/>
					<col/>
					<col/>
					<col/>
				</colgroup>
				<thead>
					<tr>
						<th>배너위치</th>
						<th>배너이미지</th>
						<th width="">링크정보</th>
						<th width="">링크타겟</th>
						<th width="">등록일</th>
						<th width="100">상태</th>
					</tr>
				</thead>
				<tbody>
				<form name="fm_list" method="get">	
				<input type="hidden" name="page" value="<?=$page?>">
<?php

		$sql = " select a.* ";
		$sql.= " from sc_banner as a ";
		$sql.= " where a.idx > 0 ";
		$sql.= " order by bArea, idx desc ";
		$sql.= " limit 100 ";
		//echo $sql;

		$result = $conn->query($sql);
		if($result){
			for($i = 0; $row = $result->fetch_object(); $i++){ 

				$idx     = $row->idx;
				$bArea   = $row->bArea;            // 노출영역
				$bBanner = $row->bDir.$row->bFile; // 배너 이미지 경로
				$bLink   = $row->bLink;            // 링크
				$bTarget = $row->bTarget;          // 링크 타겟
				$regdate = substr($row->regdate,0, 10);
				/*
				if($state==1){
					$btn_state = "<span class=\"ing1\">모집중</span>";
				}else{
					$btn_state = "<span class=\"end\">모집완료</span>";
				}
				*/
				if($bArea=='A'){
					$btn_Area = "<span class=\"ing1\">A영역</span>";
				}else if($bArea=='B'){
					$btn_Area = "<span class=\"ing2\">B영역</span>";
				}else{
					$btn_Area = "-";
				}
?>
					<tr>
						<td style="font-size:11px;"><?php echo $btn_Area?></td>
						<td>
							<a href="<?php echo $bLink?>" target="<?php echo $bLink?>" style='color:blue;'>
								<img src="<?php echo $bBanner?>" style="max-height: 60px;">
							</a>
						</td> 
						<td style="font-size:11px;"><?=$bLink?></td>
						<td style="font-size:11px;"><?=$bTarget?></td>
						<td><?=$regdate?></td>
						<td class="condition">
							<INPUT TYPE="button" class="ing1" value="수정" onclick="javascript:onForm(<?php echo $idx?>);">
							<INPUT TYPE="button" class="ing1" value="삭제" onclick="javascript:onDel(<?php echo $idx?>,'Dele','_getBanner');">
						</td>
					</tr>
<?php
			}
		}
?>
				</form>
				</tbody>
			</table>
			
		</div>
	<!--//실제컨텐츠영역-->	 


	 </div> 
  </div> 
  <!--//Contents -->



<? include $_SERVER["DOCUMENT_ROOT"]."/include/footer.php"; ?>
<form name="frmPage" method="post">
<input type="hidden" name="mode">
<input type="hidden" name="getIdx">
</form>
<iframe name="hframe" style="display:none;"></iframe>

<script>
	function readURL(input) {

		if (input.files && input.files[0]) {
			var reader = new FileReader();
			reader.onload = function(e) {
				document.getElementById('preview').src = e.target.result;
			};
			reader.readAsDataURL(input.files[0]);
		} else {
			document.getElementById('preview').src = "";
		}
	}

	function onForm(getIdx){
		location.href = "banner.php?getIdx="+getIdx;
	}

	function onDel(getIdx,mode,url){
		var form = document.frmPage;
		var msg = "삭제 하겠습니까?";
		if(confirm(msg)){
			form.mode.value = mode;
			form.getIdx.value = getIdx;
			form.method = "POST";
			form.target = "hframe";
			form.action = url+'.php';
			form.submit();
		}
		return;
	}

	function onSave(mode,url){

		var form = document.myform;

		var msg = "업데이트 하겠습니까?";
		if(confirm(msg)){
			form.mode.value = mode;
			form.method = "POST";
			form.target = "hframe";
			form.action = url+'.php';
			form.submit();
		}
		return;
	}

</script>
