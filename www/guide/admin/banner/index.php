<?php
include('../../../_commonA.php');
include('../../../lib/sc.Class.php');

$CallLB = new LbFront; 
//echo $getCookieCorpUid;
//$CallLB->getCookieCheck($getCookieAdUid,1,$returnUrl,2);

$strPageNo = 4;

$getIdx = $_REQUEST[getIdx];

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
		$sample_Thumb2= $bDir2.$bFile2;
	}
	
	$strSubTitle = "정보 수정";
	$mode = "Edit";
}else{
	$strSubTitle = "정보 등록";
	$mode = "Regi";
}
$pcTextA = "(2000px X 410px)";
$pcTextB = "(608px X 307px)";
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta charset="UTF-8">
<title><?=$getAdTitle?></title>
<link href="../assets/css/ad_global.css" rel="stylesheet" type="text/css" />
<script src="../assets/js/common.js" type="text/javascript"></script>
<script src="http://code.jquery.com/jquery-latest.js"></script>

<!-- 익스6 png 핵 - (div 내에서 배경png 적용시에 사용, 태그내에 a 링크 사용가능) -->
<!--[if IE 6]>
<script type="text/javascript" src="../../js/DD_belatedPNG.js"></script>
<script type="text/javascript">
 DD_belatedPNG.fix('img, #lnb');
</script>
<![endif]-->

</head>
<body>
<div id="wrap">
	<!-- 상단영역 -->
	<?INCLUDE("$_SERVER[DOCUMENT_ROOT]/guide/admin/layout_top.php");?>
	<!-- // 상단영역 -->
	
	<!-- 메뉴 -->
	<div id="topline"></div>
	<!-- //메뉴 -->
	
	<div id="sub_body">
		<!-- 왼쪽메뉴 -->
		<?INCLUDE("$_SERVER[DOCUMENT_ROOT]/guide/admin/layout_left.php");?>
		<!-- //왼쪽메뉴 -->
		
		<!-- 본문영역 -->
		<div id="article">
			<div class="container">
				<div class="stitle">
					<h2><?php echo $strSubTitle?></h2>
					<p class="location">Home >  <strong>배너관리</strong></p>							
				</div>
				<div class="contents">
					<h3 class="h3S1">배너관리<span class="stxt">(<strong class="star">*</strong>) 는 필수입력 사항입니다.</span></h3> 
					<form id="myform" name="myform" style="margin:0" method="post" accept-charset="utf-8" enctype="multipart/form-data">
					<input type="hidden" name="mode">
					<input type="hidden" name="getIdx" value="<?php echo $getIdx?>">
					<div class="tableStyle2">
						<table>
							<colgroup>
								<col width="15%">
								<col />
							</colgroup>
							<tbody>	

							<INPUT TYPE="hidden" NAME="dbclick">
								<tr>
									<th>배너영역<strong class="star">*</strong></th>
									<td>
										<select name="getArea">
											<option value="A" <?php if(!$bArea||$bArea=='A') echo "selected";?>>A 영역 <?php echo $pcTextA?>
											<option value="B" <?php if($bArea=='B') echo "selected";?>>B 영역 <?php echo $pcTextB?>
										</select>
									</td>
								</tr>
								<tr>
									<th>배너이미지<strong class="star">*</strong></th>
									<td>
										<input type="file" class="form-file-input form-control" name="image" id="image" accept="image/*" onchange="readURL(this);">
										<div class="input-group mb-3">
											<div><img id="preview" src="<?php echo $sample_Thumb?>" style="max-width:86px;"></div>
										</div>
									</td>
								</tr>

								<tr>
									<th>PDF 또는 이미지파일</th>
									<td>
										<input type="file" class="form-file-input form-control" name="image2" id="image2" accept="application/pdf, image/*"> 선택 시 배너링크가 교정됩니다. (PDF 새 탭 브라우저)<!--  / 이미지 파일은 새 창 -->
										<div class="input-group mb-3">
<?php
						if($sample_Thumb2){ 

							$exploded_file = explode(".", $sample_Thumb2);
							$file_extension = array_pop($exploded_file);

							if($file_extension=='pdf'||$file_extension=='PDF'){
?>
											<div><?php echo $bFile2?> <INPUT TYPE="button" value="삭제" onclick="javascript:jsFileDelete('_getDelete');"></div>
<?php
							}else{
?>
											<div><img src="<?php echo $sample_Thumb2?>" style="max-width:86px;">  <INPUT TYPE="button" value="삭제" onclick="javascript:jsFileDelete('_getDelete');"></div>
											<div><?php echo $sample_Thumb2?></div>
<?php
							}
						}
?>                                          
										</div>
									</td>
								</tr>


								<tr>
									<th>배너링크</th>
									<td>
										<input type="text" name="getLink" id="getLink" placeholder="예) http://" style="color:#0066FF;width:300px;" value="<?=$bLink?>"/>
									</td>
								</tr>	
								<tr>
									<th>타겟</th>
									<td>
										<select name="getTarget">
											<option value="_self" <?php if(!$bTarget||$bTarget=='_self') echo "selected";?>>_self(기존창)
											<option value="_blank" <?php if($bTarget=='_blank') echo "selected";?>>_blank(새 창)
											<!-- <option value="popup" <?php if($bTarget=='popup') echo "selected";?>>popup(팝업 창) -->
										</select>
										 PDF파일일 경우 새 탭 웹브라우저에서 동작
									</td>
								</tr>
							</tbody>							
						</table>
					</div>
					<div class="btnCenter">
						<span style="comp_msg_red" id="true_error"></span>
					<?php
					if($getIdx){
					?>
						<input type="button" value="목록으로" class="btnS1_4"  onclick="javascript:location.href='./';"> 
					<?php
					}	
					?>
						<input type="button" id="SetBT" value="<?php echo $strSubTitle?>" class="btnS1_1" style="width:100px;" onclick="javascript:onSave('<?=$mode?>','_getBanner');">

					</div>



					</form>



					<br><br>
					<div class="tableStyle1">									
						<table>
							<colgroup>
								<col>
								<col>
								<col>
								<col>
								<col>
								<col width="100">
								<col width="100">
							</colgroup>
							<thead>
								<tr>
									<td scope="col">배너위치</td>
									<td scope="col">배너이미지</td>
									<td scope="col">링크정보</td>
									<td scope="col">링크타겟</td>
									<td scope="col">등록일</td>
									<td scope="col">수정</td>
									<td scope="col">삭제</td>
								</tr>
							</thead>
							<tbody>	
<?php
		$strFields = " a.* ";
		$strWheres = " WHERE a.idx > 0 ";
		$strOrders = " ORDER BY a.bArea, a.idx DESC ";
		$results = $CallLB->getAtFieldSelect($strFields,"sc_banner as a",$strWheres.$strOrders);
		if($results){
			for($i = 0; $rows = $results->fetch_object(); $i++){ 

				$idx     = $rows->idx;
				$bArea   = $rows->bArea;            // 노출영역
				$bBanner = $rows->bDir.$rows->bFile; // 배너 이미지 경로
				$bLink   = $rows->bLink;            // 링크
				$bTarget = $rows->bTarget;          // 링크 타겟
				$regdate = substr($rows->regdate, 0, 10);

				switch ($rows->bArea) {
					case 'A': $btn_Area = "<span class=\"ing1\">A영역</span>"; break;
					case 'B': $btn_Area = "<span class=\"ing2\">B영역</span>"; break;
				}
?>
								<tr>
									<th><?php echo $btn_Area?></th>
									<td><img src="<?php echo $bBanner?>" style="max-height: 60px;"></td>
									<td>
<?php
					if($bLink){
?>
										<a href="<?php echo $bLink?>" target="<?php echo $bLink?>" style='color:blue;'>
											<?php echo $bLink?>
										</a>
<?php
					}
?>
									</td>
									<td><?php echo $bTarget?></td>
									<td><?php echo $regdate?></td>
									<td><input type="button" value="수정" class="btnS1_1" onclick="javascript:onForm(<?php echo $idx?>);"></td>
									<td><input type="button" value="삭제" class="btnS1_5" onclick="javascript:onDel(<?php echo $idx?>,'Dele','_getBanner');"></td>
								</tr>
<?php
			}
		}
?>
							</tbody>							
						</table>
					</div>	




				</div>
			</div>
		</div>
		<!-- //본문영역 -->
	</div>	
	<div class="copy">Copyright ⓒ scwoman All Rights Reserved.</div>		
</div>
</body>
</html>
<form name="frmPage" method="post">
<input type="hidden" name="mode">
<input type="hidden" name="getIdx">
</form>
<iframe name="hframe" style="display:none;"></iframe>

<script src="http://code.jquery.com/jquery.min.js"></script>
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
		location.href = "./?getIdx="+getIdx;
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

	function jsFileDelete(url){

		var msg = "삭제 하겠습니까?";
		if(confirm(msg)){
			var form = document.myform;
			var getIdx = form.getIdx.value;
			alert(url);
			$.ajax({
				url : url+'.php',
				data:{getIdx:getIdx},
				type : "POST",
				dataType : "json",
				success : function(data, textStatus, jqXHR) {
					console.log(data);
					setFileDeleteIndex(data);
				},
				error : function(jqXHR, textStatus, errorThrown) {
					console.log(textStatus);
					alert('getOurItmes : ' + textStatus);
				}
			});
		}
	}

	function setFileDeleteIndex(data) {
		//alert(data[0].result);
		if(data[0].result = true) {
			location.reload();
		}
	}

</script>
