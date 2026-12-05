<!DOCTYPE html>
<html lang="ko">
<head>
<meta charset="utf-8" />
<script>
 function get_id(t){	return document.getElementById(t); }
</script>
<?
function getAge($ymd = ''){
       $ymd = preg_replace('/[^0-9]/', '', trim($ymd));
       $ymd = substr($ymd,0,4);
       if (!$ymd || empty($ymd)) { 
           return false;
       }
       $age = 0;
       if (!empty($ymd)) {
           $age = date('Y') - $ymd + 1;
       }
       return $age;
}

$name1       = $_POST[name1];
$name2       = $_POST[name2];
$jumin       = $_POST[year].$_POST[month].$_POST[day];
//echo $jumin;
if(isset($jumin)){
   $age = getAge($jumin);
}
$addr        = $_POST[addr1]."&nbsp;&nbsp;".$_POST[addr2];
$hp          = $_POST[hp];
$email       = $_POST[email];
$school0101     = $_POST[school0101];
$school0102       = $_POST[school0102];
$school0103      = $_POST[school0103];
$school0104      = $_POST[school0104];
$school0201     = $_POST[school0201];
$school0202       = $_POST[school0202];
$school0203      = $_POST[school0203];
$school0301      = $_POST[school0204];
$school0301     = $_POST[school0301];
$school0302       = $_POST[school0302];
$school0303      = $_POST[school0303];
$school0304      = $_POST[school0304];
$school0401     = $_POST[school0401];
$school0402       = $_POST[school0402];
$school0403      = $_POST[school0403];
$school0404      = $_POST[school0404];
$career0101      = $_POST[career0101];
$career0102      = $_POST[career0102];
$career0103      = $_POST[career0103];
$career0104      = $_POST[career0104];
$career0201      = $_POST[career0201];
$career0202      = $_POST[career0202];
$career0203      = $_POST[career0203];
$career0204      = $_POST[career0204];
$career0301      = $_POST[career0301];
$career0302      = $_POST[career0302];
$career0303      = $_POST[career0303];
$career0304      = $_POST[career0304];
$career0401      = $_POST[career0401];
$career0402      = $_POST[career0402];
$career0403      = $_POST[career0403];
$career0404      = $_POST[career0404];
$career0501      = $_POST[career0501];
$career0502      = $_POST[career0502];
$career0503      = $_POST[career0503];
$career0504      = $_POST[career0504];
$qualification1      = $_POST[qualification1];
$qualification2      = $_POST[qualification2];
if($_POST[computer]==1){
	$qualificationtxt = "문서작성";
}else if($_POST[computer]==2){
	$qualificationtxt = "EXCEL";
}else if($_POST[computer]==3){
	$qualificationtxt = "기타 : ".$_POST[computer_etc];
}else{
	echo "<script>alert('컴퓨터활용 여부를 선택해 주세요!'); parent.get_id(\"true10\").innerHTML = '<span style=\"color:red;\">! Error</span>' ;</script>"; exit;
}
$jobs      = $_POST[jobs];  //취업희망직종
$pays      = $_POST[pays];  // 희망급여
if($_POST[types]==1){  //취약계층유형
	$typestxt = "해당없음";
}else if($_POST[types]==2){
	$typestxt = "저소득층";
}else if($_POST[types]==3){
	$typestxt = "만 55세이상 고령자";
}else if($_POST[types]==4){
	$typestxt = "장애인";
}else if($_POST[types]==5){
	$typestxt = "경력단절여성";
}else if($_POST[types]==6){
	$typestxt = "기타";
}else{
	echo "<script>alert('취약계층유형을 선택해 주세요!'); parent.get_id(\"true13\").innerHTML = '<span style=\"color:red;\">! Error</span>';</script>"; exit;
}
if($_POST[urls]==1){  //지원경로
	$urlstxt = "홈페이지";
}else if($_POST[urls]==2){
	$urlstxt = "교차로";
}else if($_POST[urls]==3){
	$urlstxt = "게시판";
}else if($_POST[urls]==4){
	$urlstxt = "전단지";
}else if($_POST[urls]==5){
	$urlstxt = "기타";
}else{
	echo "<script>alert('지원경로를 선택해 주세요!'); parent.get_id(\"true14\").innerHTML = '<span style=\"color:red;\">! Error</span>' ;</script>"; exit;
}
$etcs  = $_POST[etcs];

$table = '
			<h4>신청서(참여자)</h4>
			<table border="0" cellspacing="0" cellpadding="0" style="width:100%; border-collapse:separate; border-spacing:0px; border:1px solid #333;"> 
			<tr>
				<th style="background-color:#E8E8E8;border-right:1px solid #e9e9e9; text-align:center;height:40px;width:160px;">성명</th> 
				<td style="padding-left:10px;">(한자) : '.$name1.' (한글) : '.$name2.'</td>
			</tr>
			<tr>
				<th style="background-color:#E8E8E8;border-right:1px solid #e9e9e9; text-align:center;height:40px;">나이</th> 
				<td style="padding-left:10px;">'.$age.'세</td>
			</tr> 
			<tr>
				<th style="background-color:#E8E8E8;border-right:1px solid #e9e9e9; text-align:center;height:40px;">주민등록번호</th> 
				<td style="padding-left:10px;">'.$jumin.'</td>
			</tr> 
			<tr>
				<th style="background-color:#E8E8E8;border-right:1px solid #e9e9e9; text-align:center;height:40px;">주소</th> 
				<td style="padding-left:10px;">'.$addr.'</td>
			</tr> 
			<tr>
				<th style="background-color:#E8E8E8;border-right:1px solid #e9e9e9; text-align:center;height:40px;">휴대폰번호</th> 
				<td style="padding-left:10px;">'.$hp.'</td>
			</tr> 
			<tr>
				<th style="background-color:#E8E8E8;border-right:1px solid #e9e9e9; text-align:center;height:40px;">E-mail</th> 
				<td style="padding-left:10px;">'.$email.'</td> 
			</tr> 
			<tr>
				<th style="background-color:#E8E8E8;border-right:1px solid #e9e9e9; text-align:center;height:40px;">학력</th> 
				<td style="padding-left:10px;">
				
						<table border="0" cellspacing="0" cellpadding="0" style="width:60%; border-collapse:separate; border-spacing:0px; border-top:1px solid #333;"> 
						<tr>
							<th style="background-color:#E8E8E8;border-right:1px solid #e9e9e9; text-align:center;height:40px;">학교명</th> 
							<th style="background-color:#E8E8E8;border-right:1px solid #e9e9e9; text-align:center;height:40px;">재학기간</th> 
							<th style="background-color:#E8E8E8;border-right:1px solid #e9e9e9; text-align:center;height:40px;">전공</th> 
							<th style="background-color:#E8E8E8;">학위</th>  
						</tr>
						<tr>
							<td style="border-right:1px solid #e9e9e9; text-align:center;height:40px;">'.$school0101.'</td> 
							<td style="border-right:1px solid #e9e9e9; text-align:center;height:40px;">'.$school0102.'</td> 
							<td style="border-right:1px solid #e9e9e9; text-align:center;height:40px;">'.$school0103.'</td> 
							<td>'.$school0104.'</td> 
						</tr> 
						<tr>
							<td style="border-right:1px solid #e9e9e9; text-align:center;height:40px;">'.$school0201.'</td> 
							<td style="border-right:1px solid #e9e9e9; text-align:center;height:40px;">'.$school0202.'</td> 
							<td style="border-right:1px solid #e9e9e9; text-align:center;height:40px;">'.$school0203.'</td> 
							<td>'.$school0204.'</td> 
						</tr>  
						<tr>
							<td style="border-right:1px solid #e9e9e9; text-align:center;height:40px;">'.$school0301.'</td> 
							<td style="border-right:1px solid #e9e9e9; text-align:center;height:40px;">'.$school0302.'</td> 
							<td style="border-right:1px solid #e9e9e9; text-align:center;height:40px;">'.$school0303.'</td> 
							<td>'.$school0304.'</td> 
						</tr> 
						<tr>
							<td style="border-right:1px solid #e9e9e9; text-align:center;height:40px;">'.$school0401.'</td> 
							<td style="border-right:1px solid #e9e9e9; text-align:center;height:40px;">'.$school0402.'</td> 
							<td style="border-right:1px solid #e9e9e9; text-align:center;height:40px;">'.$school0403.'</td> 
							<td>'.$school0404.'</td> 
						</tr> 
						</table>
				
				
				</td>
			</tr> 
			<tr>
				<th style="background-color:#E8E8E8;border-right:1px solid #e9e9e9; text-align:center;height:40px;">경력</th> 
				<td style="padding-left:10px;">
				
						<table border="0" cellspacing="0" cellpadding="0" style="width:60%; border-collapse:separate; border-spacing:0px; border-top:1px solid #333;"> 
						<tr>
							<th style="background-color:#E8E8E8;border-right:1px solid #e9e9e9; text-align:center;height:40px;">직장명</th> 
							<th style="background-color:#E8E8E8;border-right:1px solid #e9e9e9; text-align:center;height:40px;">근무기간</th> 
							<th style="background-color:#E8E8E8;border-right:1px solid #e9e9e9; text-align:center;height:40px;">최종직위</th> 
							<th style="background-color:#E8E8E8;">담당직무</th>  
						</tr>
						<tr>
							<td style="border-right:1px solid #e9e9e9; text-align:center;height:40px;">'.$career0101.'</td> 
							<td style="border-right:1px solid #e9e9e9; text-align:center;height:40px;">'.$career0102.'</td> 
							<td style="border-right:1px solid #e9e9e9; text-align:center;height:40px;">'.$career0103.'</td> 
							<td>'.$career0104.'</td> 
						</tr> 
						<tr>
							<td style="border-right:1px solid #e9e9e9; text-align:center;height:40px;">'.$career0201.'</td> 
							<td style="border-right:1px solid #e9e9e9; text-align:center;height:40px;">'.$career0202.'</td> 
							<td style="border-right:1px solid #e9e9e9; text-align:center;height:40px;">'.$career0203.'</td> 
							<td>'.$career0204.'</td> 
						</tr> 
						<tr>
							<td style="border-right:1px solid #e9e9e9; text-align:center;height:40px;">'.$career0301.'</td> 
							<td style="border-right:1px solid #e9e9e9; text-align:center;height:40px;">'.$career0302.'</td> 
							<td style="border-right:1px solid #e9e9e9; text-align:center;height:40px;">'.$career0303.'</td> 
							<td>'.$career0304.'</td> 
						</tr> 
						<tr>
							<td style="border-right:1px solid #e9e9e9; text-align:center;height:40px;">'.$career0401.'</td> 
							<td style="border-right:1px solid #e9e9e9; text-align:center;height:40px;">'.$career0402.'</td> 
							<td style="border-right:1px solid #e9e9e9; text-align:center;height:40px;">'.$career0403.'</td> 
							<td>'.$career0404.'</td> 
						</tr> 
						<tr>
							<td style="border-right:1px solid #e9e9e9; text-align:center;height:40px;">'.$career0501.'</td> 
							<td style="border-right:1px solid #e9e9e9; text-align:center;height:40px;">'.$career0502.'</td> 
							<td style="border-right:1px solid #e9e9e9; text-align:center;height:40px;">'.$career0503.'</td> 
							<td>'.$career0504.'</td> 
						</tr> 
						</table>
				
				
				</td>
			</tr> 
			<tr>
				<th style="background-color:#E8E8E8;border-right:1px solid #e9e9e9; text-align:center;height:40px;">자격면허</th> 
				<td style="padding-left:10px;">
					'.$qualification1.' <br>
					'.$qualification2.'
				</td>
			</tr> 
			<tr>
				<th style="background-color:#E8E8E8;border-right:1px solid #e9e9e9; text-align:center;height:40px;">컴퓨터활용</th> 
				<td style="padding-left:10px;">'.$qualificationtxt.'</td>
			</tr> 
			<tr>
				<th style="background-color:#E8E8E8;border-right:1px solid #e9e9e9; text-align:center;height:40px;">취업희망직종</th> 
				<td style="padding-left:10px;">'.$jobs.'</td>
			</tr> 
			<tr>
				<th style="background-color:#E8E8E8;border-right:1px solid #e9e9e9; text-align:center;height:40px;">희망급여</th> 
				<td style="padding-left:10px;">'.$pays.'만원 </td>
			</tr> 
			<tr>
				<th style="background-color:#E8E8E8;border-right:1px solid #e9e9e9; text-align:center;height:40px;">취약계층유형</th> 
				<td style="padding-left:10px;">'.$typestxt.'</td>
			</tr> 
			<tr>
				<th style="background-color:#E8E8E8;border-right:1px solid #e9e9e9; text-align:center;height:40px;">지원경로</th> 
				<td style="padding-left:10px;">'.$urlstxt.'</td>
			</tr>
			<tr>
				<th style="background-color:#E8E8E8;border-right:1px solid #e9e9e9; text-align:center;height:40px;">자기소개</th> 
				<td style="padding-left:10px;">'.$etcs.'</td>
			</tr> 
			</table>

';


echo $table;

$uname   = "YMCA";

//$uemail  = "soho098@naver.com";
$uemail = "sywoman06@naver.com";
$from    = "=?UTF-8?B?".base64_encode($name1)."?=<$email>\r\n";
$headers = 'MIME-Version: 1.0' . "\r\n";
$headers.= 'Content-type: text/html; charset=UTF-8' . "\r\n";
$headers.= 'From:  '.$from. "\r\n";
$to      = $uemail;
$subject = "빈 일자리 경력채움 지원사업 온라인 신청 (일반)";
$subject = "=?UTF-8?B?".base64_encode($subject)."?="; //제목이 깨지는 현상으로 인해 인코딩함

$msg    .= "<p>".$table."</p>";
$msg    .= "<br>\n";
					   
$result_mail = mail($to,$subject,$msg,$headers);   // 메일보내기 실행

if ($result_mail) { 
	$m = "빈 일자리 경력채움 지원사업 온라인 신청이 완료되었습니다! (1차 서류전형) 감사합니다.";
	$url = "/";
	echo ("<script> alert(\"{$m}\") ; parent.location.href = \"{$url}\";</script>");
}

?>