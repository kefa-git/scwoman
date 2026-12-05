<? include $_SERVER["DOCUMENT_ROOT"]."/include/global_html.php"; ?>
<? include $_SERVER["DOCUMENT_ROOT"]."/include/global_common.php"; ?>
<?
	include_once "./_common.php";
	require "./lib/function.php";
$g4_path = "./board";
include_once("$g4_path/common.php");
include_once("$g4[path]/lib/latest.lib.php");
include_once("$g4[path]/lib/outlogin.lib.php");

?>

<body>
<div id="AllWrapper">
<? include $_SERVER["DOCUMENT_ROOT"]."/include/Header.php"; ?>
<? include $_SERVER["DOCUMENT_ROOT"]."/include/Left.php"; ?>
<div id="indexVisual">
	<div class="visual"><img src="images/index/index_img01.jpg" alt="" /></div>
	<div class="btn_prev"><a href="#"><img src="images/index/btn_prev.png" alt="" class="png24" /></a></div>
	<div class="btn_next"><a href="#"><img src="images/index/btn_next.png" alt="" class="png24" /></a></div>
	<div class="num_wrap">
		<ul class="num_list">
			<li><a href="sub/sub08.php"><img src="images/index/num01_on.gif" alt="" /></a></li>
			<li><a href="sub/sub09.php"><img src="images/index/num02_off.gif" alt="" class="auto_over" /></a></li>
			<li><a href="sub/sub10.php"><img src="images/index/num03_off.gif" alt="" class="auto_over" /></a></li>
			<li><a href="sub/sub11.php"><img src="images/index/num04_off.gif" alt="" class="auto_over" /></a></li>
			<li><a href="sub/sub12.php"><img src="images/index/num05_off.gif" alt="" class="auto_over" /></a></li>
			<li><a href="sub/sub13.php"><img src="images/index/num06_off.gif" alt="" class="auto_over" /></a></li>
			<li><a href="sub/sub14.php"><img src="images/index/num07_off.gif" alt="" class="auto_over" /></a></li>
			<li><a href="sub/sub15.php"><img src="images/index/num08_off.gif" alt="" class="auto_over" /></a></li>
		</ul>
	</div>
</div>

<div id="indexContainer">
	<div class="indexboard f_left">
		
		<!-- 입금자 -->
		<div id="board1" style="display:'';">
			<div class="menu"><a href="#" onmouseover="indexboard(1)"><img src="images/index/board01_tab01_on.gif" alt="입금자확인" /></a><a href="#" onmouseover="indexboard(2)"><img src="images/index/board01_tab02_off.gif" alt="공지사항" class="auto_over" /></a></div>
			<div class="more"><a href="#"><img src="images/index/board_more.gif" alt="more" /></a></div>
			<table border="0" cellspacing="0" cellpadding="0" class="list">
				<tr>
					<td class="title">[무료책장] 3월 무료책장 업데 3/11(화)~...</td>
					<td class="date">2008-03-14</td>
				</tr>
				<tr>
					<td class="title">[무료책장] 3월 무료책장 업데 3/11(화)~...</td>
					<td class="date">2008-03-14</td>
				</tr>
				<tr>
					<td class="title">[무료책장] 3월 무료책장 업데 3/11(화)~...</td>
					<td class="date">2008-03-14</td>
				</tr>
				<tr>
					<td class="title">[무료책장] 3월 무료책장 업데 3/11(화)~...</td>
					<td class="date">2008-03-14</td>
				</tr>
				<tr>
					<td class="title">[무료책장] 3월 무료책장 업데 3/11(화)~...</td>
					<td class="date">2008-03-14</td>
				</tr>
				<tr>
					<td class="title">[무료책장] 3월 무료책장 업데 3/11(화)~...</td>
					<td class="date">2008-03-14</td>
				</tr>
				<tr>
					<td class="title">[무료책장] 3월 무료책장 업데 3/11(화)~...</td>
					<td class="date">2008-03-14</td>
				</tr>
				<tr>
					<td class="title">[무료책장] 3월 무료책장 업데 3/11(화)~...</td>
					<td class="date">2008-03-14</td>
				</tr>
			</table>
		</div>
		<!-- // 입금자 -->

		<!-- 공지사항 -->
		<div id="board2" style="display:none;">
			<div class="menu"><a href="#" onmouseover="indexboard(1)"><img src="images/index/board01_tab01_off.gif" alt="입금자확인" class="auto_over" /></a><a href="/sub/sub03.php" onmouseover="indexboard(2)"><img src="images/index/board01_tab02_on.gif" alt="공지사항" /></a></div>
			<div class="more"><a href="/sub/sub03.php"><img src="images/index/board_more.gif" alt="more" /></a></div>
			<table border="0" cellspacing="0" cellpadding="0" class="list">
				<!-- <tr>
					<td class="title">[무료책장] 3월 무료책장 업데 </td>
					<td class="date">2008-03-14</td>
				</tr>
				<tr>
					<td class="title">[무료책장] 3월 무료책장 업데 3/11(화)~...</td>
					<td class="date">2008-03-14</td>
				</tr>
				<tr>
					<td class="title">[무료책장] 3월 무료책장 업데 3/11(화)~...</td>
					<td class="date">2008-03-14</td>
				</tr>
				<tr>
					<td class="title">[무료책장] 3월 무료책장 업데 3/11(화)~...</td>
					<td class="date">2008-03-14</td>
				</tr>
				<tr>
					<td class="title">[무료책장] 3월 무료책장 업데 3/11(화)~...</td>
					<td class="date">2008-03-14</td>
				</tr>
				<tr>
					<td class="title">[무료책장] 3월 무료책장 업데 3/11(화)~...</td>
					<td class="date">2008-03-14</td>
				</tr>
				<tr>
					<td class="title">[무료책장] 3월 무료책장 업데 3/11(화)~...</td>
					<td class="date">2008-03-14</td>
				</tr>
				<tr>
					<td class="title">[무료책장] 3월 무료책장 업데 3/11(화)~...</td>
					<td class="date">2008-03-14</td>
				</tr> -->
			</table>
		</div>
		<!-- // 공지사항 -->
	</div>



	<div class="indexboard f_right">
		<!-- 묻고답하기 -->
		<!--  <div id="qna1" style="display:'';">
			<div class="menu"><a href="/sub/sub03.php" onmouseover="indexqna(1)"><img src="images/index/board02_tab01_on.gif" alt="묻고답하기" /></a><a href="/sub/sub01.php" onmouseover="indexqna(2)"><img src="images/index/board02_tab02_off.gif" alt="시안교정보기" class="auto_over" /></a></div>
			<div class="more"><a href="/sub/sub03.php"><img src="images/index/board_more.gif" alt="more" /></a></div>-->
			<table border="0" cellspacing="0" cellpadding="0" class="list">



<tr>
	<td width="" valign="top"><?
	$qry    = "SELECT wr_id, wr_num, wr_subject, wr_datetime FROM g4_write_qna WHERE wr_comment = '0' ORDER BY wr_id DESC LIMIT 5 ";
	$result = mysql_query($qry) or die(mysql_error());
	$total_record = mysql_num_rows($result);

	while($row = mysql_fetch_array($result, MYSQL_ASSOC)) {
		$idx        = $row[wr_id];
		$brd_num    = $row[wr_num];
		$my_subject = $row[wr_subject];
		$my_subject = stripslashes($my_subject);

		$my_signdate = date("Y.m.d", strtotime($row[wr_datetime]));

		$date_diff = time() - strtotime($row[wr_datetime]);
		$time_limit = 86400;
		
		if ($date_diff < $time_limit) {
			$new_img = "<img src='new_btn_2.gif' border=0> ";
		} else {
			$new_img = "";
		}

		##### 원칙상 제목에는 HTML 태그를 허용하지 않는다.
		$my_subject = htmlspecialchars($my_subject);
		//$my_subject = mb_strimwidth($my_subject, 0, 50, '...', 'UTF-8');
		$my_subject = cut_str($my_subject, 50);
?>
                     
					<div id="qna1" style="display:'';">
			<div class="menu"><a href="/sub/sub03.php" onmouseover="indexqna(1)"><img src="images/index/board02_tab01_on.gif" alt="묻고답하기" /></a><a href="/sub/sub01.php" onmouseover="indexqna(2)"><img src="images/index/board02_tab02_off.gif" alt="시안교정보기" class="auto_over" /></a></div>
			<div class="more"><a href="/sub/sub03.php"><img src="images/index/board_more.gif" alt="more" /></a></div>
	
	
	
           
           
          
	
	</td></tr>
					  <tr>
                        <td class="padding03" width="200px"><a href="/sub/sub01.php?bo_table=qna&wr_id=<?=$idx?>"><?=$my_subject?></a></td>
                        <td width="10px" style="text-align:right">[<?=$my_signdate?>]</td>
                      </tr>
<?
	}
	
	if ($total_record == 0) {
?>
	  <tr>
        <td height="22" colspan="2" class="padding03" width="200px">내용이 없습니다.</td>
      </tr>
<?
	}
?></td>


	
	
	</tr>















				<!-- <tr>
					<td class="title">[무료책장] 3월 무료책장 업데 3/11(화)~...</td>
					<td class="date">2008-03-14</td>
				</tr>
				<tr>
					<td class="title">[무료책장] 3월 무료책장 업데 3/11(화)~...</td>
					<td class="date">2008-03-14</td>
				</tr>
				<tr>
					<td class="title">[무료책장] 3월 무료책장 업데 3/11(화)~...</td>
					<td class="date">2008-03-14</td>
				</tr>
				<tr>
					<td class="title">[무료책장] 3월 무료책장 업데 3/11(화)~...</td>
					<td class="date">2008-03-14</td>
				</tr>
				<tr>
					<td class="title">[무료책장] 3월 무료책장 업데 3/11(화)~...</td>
					<td class="date">2008-03-14</td>
				</tr>
				<tr>
					<td class="title">[무료책장] 3월 무료책장 업데 3/11(화)~...</td>
					<td class="date">2008-03-14</td>
				</tr>
				<tr>
					<td class="title">[무료책장] 3월 무료책장 업데 3/11(화)~...</td>
					<td class="date">2008-03-14</td>
				</tr>
				<tr>
					<td class="title">[무료책장] 3월 무료책장 업데 3/11(화)~...</td>
					<td class="date">2008-03-14</td>
				</tr> -->
			</table>
		</div>
		<!-- // 묻고답하기 -->

		<!-- 시안교정보기 -->
		<!--  <div id="qna2" style="display:none;">
			<div class="menu"><a href="/sub/sub03.php" onmouseover="indexqna(1)"><img src="images/index/board02_tab01_off.gif" alt="묻고답하기" class="auto_over" /></a><a href="/sub/sub01.php" onmouseover="indexqna(2)"><img src="images/index/board02_tab02_on.gif" alt="시안교정보기" /></a></div>
			<div class="more"><a href="/sub/sub01.php"><img src="images/index/board_more.gif" alt="more" /></a></div>-->
			<table border="0" cellspacing="0" cellpadding="0" class="list">
				
				
				<tr>
	<td width="" valign="top"><?
	$qry    = "SELECT wr_id, wr_num, wr_subject, wr_datetime FROM g4_write_sian WHERE wr_comment = '0' ORDER BY wr_id DESC LIMIT 5 ";
	$result = mysql_query($qry) or die(mysql_error());
	$total_record = mysql_num_rows($result);

	while($row = mysql_fetch_array($result, MYSQL_ASSOC)) {
		$idx        = $row[wr_id];
		$brd_num    = $row[wr_num];
		$my_subject = $row[wr_subject];
		$my_subject = stripslashes($my_subject);

		$my_signdate = date("Y.m.d", strtotime($row[wr_datetime]));

		$date_diff = time() - strtotime($row[wr_datetime]);
		$time_limit = 86400;
		
		if ($date_diff < $time_limit) {
			$new_img = "<img src='new_btn_2.gif' border=0> ";
		} else {
			$new_img = "";
		}

		##### 원칙상 제목에는 HTML 태그를 허용하지 않는다.
		$my_subject = htmlspecialchars($my_subject);
		//$my_subject = mb_strimwidth($my_subject, 0, 50, '...', 'UTF-8');
		$my_subject = cut_str($my_subject, 50);
?>
                     
					 <div id="qna2" style="display:none;">
			<div class="menu"><a href="/sub/sub03.php" onmouseover="indexqna(1)"><img src="images/index/board02_tab01_off.gif" alt="묻고답하기" class="auto_over" /></a><a href="/sub/sub01.php" onmouseover="indexqna(2)"><img src="images/index/board02_tab02_on.gif" alt="시안교정보기" /></a></div>
			<div class="more"><a href="/sub/sub01.php"><img src="images/index/board_more.gif" alt="more" /></a></div>
	
	
	
           
           
          
	
	</td></tr>
					  <tr>
                        <td class="padding03" width="200px"><a href="/sub/sub01.php?bo_table=sian&wr_id=<?=$idx?>"><?=$my_subject?></a></td>
                        <td width="10px" style="text-align:right">[<?=$my_signdate?>]</td>
                      </tr>
<?
	}
	
	if ($total_record == 0) {
?>
	  <tr>
        <td height="22" colspan="2" class="padding03" width="200px">내용이 없습니다.</td>
      </tr>
<?
	}
?></td>


	
	
	</tr>
				
				
				
				
				
				
				
				
				
				
				
				
				
				
				
				
				
				
				
				
				
				
				
			<!--  	<tr>
					<td class="title">[무료책장] 3월 무료책장 업데 </td>
					<td class="date">2008-03-14</td>
				</tr>
				<tr>
					<td class="title">[무료책장] 3월 무료책장 업데 3/11(화)~...</td>
					<td class="date">2008-03-14</td>
				</tr>
				<tr>
					<td class="title">[무료책장] 3월 무료책장 업데 3/11(화)~...</td>
					<td class="date">2008-03-14</td>
				</tr>
				<tr>
					<td class="title">[무료책장] 3월 무료책장 업데 3/11(화)~...</td>
					<td class="date">2008-03-14</td>
				</tr>
				<tr>
					<td class="title">[무료책장] 3월 무료책장 업데 3/11(화)~...</td>
					<td class="date">2008-03-14</td>
				</tr>
				<tr>
					<td class="title">[무료책장] 3월 무료책장 업데 3/11(화)~...</td>
					<td class="date">2008-03-14</td>
				</tr>
				<tr>
					<td class="title">[무료책장] 3월 무료책장 업데 3/11(화)~...</td>
					<td class="date">2008-03-14</td>
				</tr>
				<tr>
					<td class="title">[무료책장] 3월 무료책장 업데 3/11(화)~...</td>
					<td class="date">2008-03-14</td>
				</tr>-->
			</table>
		</div>
		<!-- // 시안교정보기 -->
	</div>



	<ul class="botbanner">
		<li><a href="/sub/sub08.php"><img src="images/index/bot_banner01.jpg" alt="" /></a></li>
		<li><a href="/sub/sub11.php"><img src="images/index/bot_banner02.jpg" alt="" /></a></li>
		<li><a href="/sub/sub10.php"><img src="images/index/bot_banner03.jpg" alt="" /></a></li>
	</ul>

</div>

<? include $_SERVER["DOCUMENT_ROOT"]."/include/Footer.php"; ?>
</div>
</body>
</html>
