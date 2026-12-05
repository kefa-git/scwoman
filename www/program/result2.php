<!DOCTYPE html>
<html lang="ko">
<head>
<meta charset="utf-8" />
<?

$company       = $_POST[company];
$companyno       = $_POST[companyno];
$boss       = $_POST[boss];
$kind       = $_POST[kind];
$staff       = $_POST[staff];
$hp       = $_POST[hp];
$fax       = $_POST[fax];
$email       = $_POST[email];
$addr       = $_POST[addr1]."&nbsp;&nbsp;".$_POST[addr2];
$times      = $_POST[times];
if($_POST[consult]==1){
	$consulttxt = "출산용아기 대체인력 지원금";
}else if($_POST[consult]==2){
	$consulttxt = "대체인력 채용지원 서비스";
}else if($_POST[consult]==3){
	$consulttxt = "시간선택제 일자리 지원";
}else if($_POST[consult]==4){
	$consulttxt = "기타";
}else{
	echo "<script>alert('컨설팅 요청 내용을 선택해 주세요!'); parent.get_id(\"true9\").innerHTML = '<span style=\"color:red;\">! Error</span>' ;</script>"; exit;
}	
if($times==""){
	echo "<script>alert('컨설팅 희망 시간대를 선택해 주세요!'); parent.get_id(\"true10\").innerHTML = '<span style=\"color:red;\">! Error</span>' ;</script>"; exit;
}	
if($_POST[timeproject]=='y'){
	$timeproject_num = $_POST[timeproject_num];
	if($timeproject_num==""){
		echo "<script>alert('대체인력 및 시간선택제 채용계획의 인원을 입력해 주세요'); parent.get_id(\"true11\").innerHTML = '<span style=\"color:red;\">! Error</span>' ;</script>"; exit;
	}
	$timeproject_num_txt = $timeproject_num." 명";
}else if($_POST[timeproject]=='n'){
	$timeproject_num_txt = "없음";
}else{
	echo "<script>alert('대체인력 및 시간선택제 채용계획을 선택해 주세요!'); parent.get_id(\"true11\").innerHTML = '<span style=\"color:red;\">! Error</span>' ;</script>"; exit;
}

$charge_name       = $_POST[charge_name];
$charge_hp       = $_POST[charge_hp];
$charge_email       = $_POST[charge_email];


$table = '
			<h4>신청서(사업장)</h4>
			<table border="0" cellspacing="0" cellpadding="0" style="width:100%; border-collapse:separate; border-spacing:0px; border:1px solid #333;"> 
			<tr>
				<th style="background-color:#E8E8E8;border-right:1px solid #e9e9e9; text-align:center;height:40px;width:160px;">사업체명</th> 
				<td style="padding-left:10px;">'.$company.'</td>
			</tr>
			<tr>
				<th style="background-color:#E8E8E8;border-right:1px solid #e9e9e9; text-align:center;height:40px;">사업자등록번호<br>(고유번호)</th> 
				<td style="padding-left:10px;">'.$companyno.'</td>
			</tr> 
			<tr>
				<th style="background-color:#E8E8E8;border-right:1px solid #e9e9e9; text-align:center;height:40px;">대표자</th> 
				<td style="padding-left:10px;">'.$boss.'</td>
			</tr> 
			<tr>
				<th style="background-color:#E8E8E8;border-right:1px solid #e9e9e9; text-align:center;height:40px;">업태(업종)</th> 
				<td style="padding-left:10px;">'.$kind.'</td>
			</tr> 
			<tr>
				<th style="background-color:#E8E8E8;border-right:1px solid #e9e9e9; text-align:center;height:40px;">근로자수</th> 
				<td style="padding-left:10px;">'.$staff.' 명</td>
			</tr> 
			<tr>
				<th style="background-color:#E8E8E8;border-right:1px solid #e9e9e9; text-align:center;height:40px;">휴대폰번호</th> 
				<td style="padding-left:10px;">'.$hp.'</td> 
			</tr> 
			<tr>
				<th style="background-color:#E8E8E8;border-right:1px solid #e9e9e9; text-align:center;height:40px;">팩스번호</th> 
				<td style="padding-left:10px;">'.$fax.'</td>
			</tr> 
			<tr>
				<th style="background-color:#E8E8E8;border-right:1px solid #e9e9e9; text-align:center;height:40px;">E-mail</th> 
				<td style="padding-left:10px;">'.$email.'</td>
			</tr> 
			<tr>
				<th style="background-color:#E8E8E8;border-right:1px solid #e9e9e9; text-align:center;height:40px;">주소</th> 
				<td style="padding-left:10px;">'.$addr.'</td>
			</tr> 
			<tr>
				<th style="background-color:#E8E8E8;border-right:1px solid #e9e9e9; text-align:center;height:40px;">컨설팅 요청 내용</th> 
				<td style="padding-left:10px;">'.$consulttxt.'</td>
			</tr> 
			<tr>
				<th style="background-color:#E8E8E8;border-right:1px solid #e9e9e9; text-align:center;height:40px;">컨설팅 희망 시간대</th> 
				<td style="padding-left:10px;">'.$times.'</td>
			</tr>
			<tr>
				<th style="background-color:#E8E8E8;border-right:1px solid #e9e9e9; text-align:center;height:40px;">대체인력 및<br>시간선택제 채용계획	</th> 
				<td style="padding-left:10px;">'.$timeproject_num_txt.'</td>
			</tr> 
			<tr>
				<th style="background-color:#E8E8E8;border-right:1px solid #e9e9e9; text-align:center;height:40px;">채용담당자 성명</th> 
				<td style="padding-left:10px;">'.$charge_name.'</td>
			</tr>
			<tr>
				<th style="background-color:#E8E8E8;border-right:1px solid #e9e9e9; text-align:center;height:40px;">채용담당자 연락처</th> 
				<td style="padding-left:10px;">'.$charge_hp.'</td>
			</tr>
			<tr>
				<th style="background-color:#E8E8E8;border-right:1px solid #e9e9e9; text-align:center;height:40px;">채용담당자 E-mail</th> 
				<td style="padding-left:10px;">'.$charge_email.'</td>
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
$subject = "빈 일자리 경력채움 지원사업 온라인 신청 (사업장)";
$subject = "=?UTF-8?B?".base64_encode($subject)."?="; //제목이 깨지는 현상으로 인해 인코딩함

$msg    .= "<p>".$table."</p>";
$msg    .= "<br>\n";
					   
$result_mail = mail($to,$subject,$msg,$headers);   // 메일보내기 실행

if ($result_mail) { 
	$m = "빈 일자리 경력채움 지원사업 온라인 신청이 완료되었습니다! (사업장) 감사합니다.";
	$url = "/";
	echo ("<script> alert(\"{$m}\") ; parent.location.href = \"{$url}\";</script>");
}

?>