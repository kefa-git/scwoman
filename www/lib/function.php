<?
//$exec_agent_ie = eregi('MSIE',$_SERVER['HTTP_USER_AGENT']);
//$exec_agent_ff = eregi('Firefox',$_SERVER['HTTP_USER_AGENT']);
// Modified by Kefa because of php 7.4.x
//$exec_agent_ie = preg_match('MSIE',$_SERVER['HTTP_USER_AGENT']);
//$exec_agent_ff = preg_match('Firefox',$_SERVER['HTTP_USER_AGENT']);
// Modified by Kefa because of php 7.4.x
//$_board[charset] = "euc-kr";

  function _include_plugin($mode) 
  {
    global $_plugin,$_board,$_club,$_blog,$_sec,$club_list_data,$member;
    if(count($_plugin)>0){
      foreach ($_plugin as $key => $nk) {
        if($nk[pl_exec]=='1' && $nk[pl_mode]==$mode){
          if(@file_exists($_board['path']."/plugin/".$nk['pl_name']."/function.php")){
            include $_board['path']."/plugin/".$nk['pl_name']."/function.php";
          }
        }  
      }   
    }
  }



  function _exec_plugin($pl_name) 
  {
    global $_plugin;
    $_plug = 0;
  
    if(!$_plugin) return "0";
  
    for($z=0;$z<count($_plugin);$z++){
      if($pl_name==$_plugin[$z]['pl_name']){
        if($_plugin[$z]['pl_exec']=='1'){
          $_plug=1;
        } else {
          $_plug=0;
        }    
        return $_plug;
      }    
    }  
    return $_plug;
  }


  //회원 레벨
/*
if($_numzlevel['icon_view']==1)
{
  unset($_numzlv);
  for($i=0;$i<50;$i++)
  {
    $_numzlv[$i] = $_numzlevel['basic_value'] * ($i*($_numzlevel['multiple_value']+($i*$_numzlevel['multiple_value'])));
  }  
}
*/
//print_r($_numzlv); //레벨별 포인트값 출력

function _level_calculation($pt) 
{
  global $_numzlv;
  for($i=0;$i<50;$i++)
  {
    if($pt>=$_numzlv[$i]) 
    {
      $result = $i+1;
    }
  }  
  return $result;
}

function _iconv($val) 
{ 
	global $_board;
	if($_board[charset] == 'euc-kr'){
		$res = iconv('utf-8','euc-kr',$val);
		return $res;
	}else{
		return $val;
	}
}	

function _level2member($lv,$clname) {
	if($lv==3) $result="<b>".$clname." 매니저(Lv.3)</b>";
	if($lv==4) $result="<b>".$clname." 부운영자(Lv.4)</b>";
	if($lv==5) $result="<b>".$clname." 특별회원(Lv.5)</b>";
	if($lv==6) $result="<b>".$clname." 정회원(Lv.6)</b>";
	if($lv==7) $result="<b>".$clname." 회원(Lv.7)</b>";
	if($lv==8) $result="<b>".$clname." 대기회원(Lv.8)</b>";
	if($lv==9) $result="<b>홈회원(Lv.9)</b>";
	if($lv==10) $result="<b>비회원(Lv.10)</b>";
	return $result;
}	

function gpcin($str) { 
    if(mysqli_real_escape_string()!=1) $str = addslashes($str);
//    $str = addslashes($str);
    return $str; 
} 

function gpcout($str) { 
    if(mysqli_real_escape_string()!=1) $str = stripslashes($str);
//    $str = stripslashes($str);
    return $str; 
} 



function arr_unique($array){
	foreach ($array as $key=>$value) { 
    $idx = array_search($value, $array); 
    if($idx != $key) 
    { 
    	$del_array[] = $key; 
    	$del_array[] = $value; 
    } 
	} 

	if(count($del_array)>0){
		foreach ($del_array as $value) 
		{ 
  		$array[$value] = NULL; 
		} 
	}	
	return $array;
}

//암호화,복호화 - http://kr2.php.net/manual/kr/function.md5.php - base64 추가
function bytexor($a,$b,$l) 
{ 
	  $c=''; 
  	for($i=0;$i<$l;$i++) { 
    	$c.=$a{$i}^$b{$i}; 
	  } 
	  return($c); 
} 

function binmd5($val) 
{ 
	  return(pack('H*',md5($val))); 
} 

function decrypt_md5($msg,$heslo) 
{ 
	$msg = base64_decode($msg);
  $key=$heslo;$sifra=''; 
  $key1=binmd5($key); 
  while($msg) { 
    $m=substr($msg,0,16); 
    $msg=substr($msg,16); 
    $sifra.=$m=bytexor($m,$key1,16); 
    $key1=binmd5($key.$key1.$m); 
  } 
  return($sifra); 
} 

function crypt_md5($msg,$heslo) 
{ 
  $key=$heslo;$sifra=''; 
  $key1=binmd5($key); 
  while($msg) { 
    $m=substr($msg,0,16); 
    $msg=substr($msg,16); 
    $sifra.=bytexor($m,$key1,16); 
    $key1=binmd5($key.$key1.$m); 
  } 
	$sifra = base64_encode($sifra);
  return($sifra); 
} 

function _read_file($fname) {
	if(!file_exists($fname)) return '';

	$f = fopen($fname,'r');
	$str = fread($f,filesize($fname));
	fclose($f);
	return $str;
}

function chk_replace($val)
{
	$val = str_replace('&', '&amp;', $val);
  $val = str_replace('<', '&lt; ', $val);
  $val = str_replace('>', '&gt; ', $val);
  return $val;
}

function chk_replace2($val)
{
	$val = str_replace('&nbsp;','',$val);
  $val = str_replace('&lt;','<',$val);
  $val = str_replace('&gt;','>',$val);
  return $val;
}

/*
function REFERER_check() {
	global $bbs_url,$club_url,$blog_url,$server_url;
   //이전 경로 체크
  $Referer = explode('/',preg_replace('/http:\/\//','',$_SERVER[HTTP_REFERER]));
  $ref_http= 'http://'.$Referer[0];
  if ($ref_http<>$bbs_url&&$ref_http<>$club_url&&$ref_http<>$blog_url&&$ref_http<>$server_url) {
    db_close();
    echo'
			<script language=\'JavaScript\' type=\'text/JavaScript\'>
				alert(\'Bad Request\');
				window.close();
			</script>
		  ';
		  exit;
  }
}
*/

	
	function err($str) { //에러 표시
	   global $_club,$_main,$_board,$server_url;
		echo "<html>\n
			<head>\n
			<meta http-equiv=Content-Type content='text/html; charset='EUC-KR;'>\n
			<title></title>\n
			</head>\n
			";

			echo "<div align=center style='padding:100px 0px 0px 0px;'><div style='width:420px;background-color:#ffffff;padding:2px;border:3px solid #ededed;'>";
	    echo "<div style='padding:5px;background-color:#ededed;'><font color=#616161 size=2><b>알려드립니다.</b></font></div>";
	    echo "<div style='padding:30px 10px 30px 10px;'><font color=#404040 size=2>".$str."</font></div>";
//      echo "<div align=center style='padding:10px;' style='font-size:9pt;'><img src=".$_board[url]."/images/dot_blue.gif align=absmiddle> <a href='javascript:history.back();'><b>뒤로 이동</b></a>&nbsp;&nbsp; <img src=".$_board[url]."/images/dot_blue.gif align=absmiddle> <a href=".$server_url." target=_parent><b>HOME</b></a></div>";
			echo	"</div>";
			echo "</div>";
     db_close();
     exit;
	}

	function err_back($str) { //에러 표시
	  global $_club,$_main;
    db_close();
    echo '<script language=\'JavaScript\' type=\'text/JavaScript\'>';
    if($str) echo ' alert(\''.$str.'\'); ';
    echo ' history.back(); </script>';
		exit;
	}

	function err_close($str) { //에러 표시
	   global $_club,$_main;
     db_close();
     echo '<script language=\'JavaScript\' type=\'text/JavaScript\'>';
     if($str) echo 'alert(\''.$str.'\');';
     echo ' window.close(); </script>';
     exit;
	}

	// 게시판의 생성유무 검사
	function TableExists($str, $dbname='') {
	  global $connect;
		$result = mysql_list_tables($dbname,$connect) ;
		$i=0;
		while ($i < mysql_num_rows($result)) {
			if($str==mysql_tablename ($result, $i)) return 1;
			$i++;
		}
		return 0;
	}

	// HTML Tag를 제거하는 함수
	function del_html( $str ) {
		$str = str_replace( '>', '&gt;',$str );
		$str = str_replace( '<', '&lt;',$str );
		return $str;
	}

	// 주민등록번호 검사
	function chk_jumin($jumin) { 
		$weight = '234567892345'; // 자리수 weight 지정 
		$len = strlen($jumin); 
		$sum = 0; 

		if ($len <> 13) return false;

		for ($i = 0; $i < 12; $i++) { 
			$sum = $sum + (substr($jumin,$i,1)*substr($weight,$i,1)); 
		} 

		$rst = $sum%11; 
		$result = 11 - $rst; 

		if ($result == 10) $result = 0;
		else if ($result == 11) $result = 1;

		$ju13 = substr($jumin,12,1); 

		if ($result <> $ju13) return false;
		return true; 
	} 

	function autolink($str) {
		$pattern = "/([^\"\'\=\>])(mms|http|HTTP|ftp|FTP|telnet|TELNET)\:\/\/(.[^ \n\<\"\']+)/";
		$str = preg_replace($pattern,"\\1<a href=\\2://\\3 target=_blank>\\2://\\3</a>", " ".$str);
		return $str;
	}

  if(!function_exists('str_ireplace')) 
  {
    function str_ireplace($search,$replace,$subject) 
    {
      $search = preg_quote($search, "/");
      return preg_replace("/".$search."/i", $replace, $subject); 
    } 
  } 

    //ash 파일 사이즈 변환
	function GetFileSize($file_size) {
     if($file_size == 0){ $return_val='0'; 
     }elseif($file_size < 1024){ $return_val=$file_size.'B'; 
     }elseif( $file_size > 1024 && $file_size < 1024*1024) {$return_val = sprintf('%0.1f KB', $file_size / 1024); 
     }else{ $return_val = sprintf('%0.2f MB', $file_size / (1024*1024)); }
     
     return $return_val;
  }     


	// 문자열 끊기 
function cut_str1($msg,$cut_size,$end_mark) {
		global $_board;
		if($cut_size<=0){
		  return $msg;
		}

		if($_board[charset]=='utf-8'){
			$msg = iconv('utf-8','euc-kr',$msg);	
		}	

		if(ereg('\[re\]',$msg)) $cut_size=$cut_size+4;
		for($i=0;$i<$cut_size;$i++) if(ord($msg[$i])>127) $han++; else $eng++;
		$cut_size=$cut_size+(int)$han*0.6;
		$point=1;
		for ($i=0;$i<strlen($msg);$i++) {
			if ($point>$cut_size){ 
			  $pointtmp =$pointtmp.$end_mark;
				if($_board[charset]=='utf-8'){
					$pointtmp = iconv('euc-kr','utf-8',$pointtmp);	
				}	
			  return $pointtmp;
			}  
			if (ord($msg[$i])<=127) {
				$pointtmp.= $msg[$i];
				if ($point%$cut_size==0){
			    $pointtmp =$pointtmp.$end_mark;
					if($_board[charset]=='utf-8'){
						$pointtmp = iconv('euc-kr','utf-8',$pointtmp);	
					}	
			    return $pointtmp;
				}   
			} else {
				if ($point%$cut_size==0){
			    $pointtmp =$pointtmp.$end_mark;
					if($_board[charset]=='utf-8'){
						$pointtmp = iconv('euc-kr','utf-8',$pointtmp);	
					}	
			    return $pointtmp;
				}   
				$pointtmp.=$msg[$i].$msg[++$i];
				$point++;
			}
			$point++;
		}
		
		if($_board[charset]=='utf-8'){
			$pointtmp = iconv('euc-kr','utf-8',$pointtmp);	
		}	
		return $pointtmp;
}



	// 문자열 끊기 
/*
function cut_str($msg,$cut_size,$end_mark) {
		global $_board;
		mb_internal_encoding($_board[charset]); 		
		
		if(strlen(trim($msg))==0 || !$msg){
				return false;
			}	

		if($cut_size<=0){
		  return $msg;
			}

//		$cut_size -=4;

		if($cut_size>=strlen($msg)){
		  return $msg;
		}	
		$msg = mb_substr($msg,0,$cut_size);
		return $msg.$end_mark;
}*/


	// byte가 아닌 순수 문자 갯수 알아내기
function str_cnt($msg) {
		global $_board;
		
		if(trim(strlen($msg))==0 || !$msg){
				return false;
			}	
		
		$cnt = mb_strlen($msg,$_board[charset]);
		return $cnt;
}


// 마지막 문자열 리턴
function Cut_last($String,$Length)
{
       // 자를필요없으면 리턴
       if( strlen( $String ) <= $Length ) return $String;
       return substr( $String, strlen($String)-$Length, $Length );              
}

// 마지막 문자열 치환 
function Cut_last_str($String,$Cut_String)
{
       $Length=strlen($Cut_String);   
          //마지막 문자를 $String 에서 $Cut_String 길이 만큼뽑아내고,,,
       $Temp_A_Str=substr( $String,strlen($String)-$Length,$Length);
          //문자가 같다면... 잘라내고, 다르다면 원본 그대로 리턴
       if ($Temp_A_Str==$Cut_String){
          return substr( $String,0,strlen($String)-$Length);            
       }else{
          return $String;       
       }
}

function get_member_data() {
	global $_COOKIE,$_SESSION,$_board,$member;

  if($member['no']>0) return $member;    
	if(!$_SESSION['log_no'] && $_COOKIE['uid'] && $_COOKIE['upw']) {
	    $autologin_id = decrypt_md5($_COOKIE['uid'],$_board['crypt_word']);
    	$que="select * from ash_member where `id` ='".$autologin_id."' and `password` ='".$_COOKIE['upw']."'";
    	$member=sql_fetch_array(_query($que));

      if(!$member) {
        unset($member);
        $member['level'] = 10;
        $member['admin_level'] = 10;
        if($_SESSION['log_nick_name']) $member[nick_name]= $_SESSION['log_nick_name']; else $member[nick_name]="손님";
				$_SESSION['log_no']='';
        $_SESSION['log_nick_name']= '';
    		$_SESSION['log_ip'] = '';
    		$_SESSION['log_time'] = '';
      }else{
  			$member['nick_name'] = gpcout($member['nick_name']);
	  		$member['name'] = gpcout($member['name']);
		  	$member['id'] = gpcout($member['id']);
			  $member['email'] = gpcout($member['email']);
				$_SESSION['log_nick_name'] = $member[nick_name];
				$_SESSION['log_no'] = $member['no'];
  		  $_SESSION['log_ip'] = $_SERVER['REMOTE_ADDR'];
	  	  $_SESSION['log_time'] = time();
      	$que="update ash_member set last_visit='".time()."' where `id` ='".$autologin_id."'";
      	_query($que);
      }  
	}else{  
		if($_SESSION['log_no']) {
    	$member=sql_fetch_array(_query('select * from ash_member where no =\''.$_SESSION['log_no'].'\''));

			$member['nick_name'] = gpcout($member['nick_name']);
			$member['name'] = gpcout($member['name']);
			$member['id'] = gpcout($member['id']);
			$member['email'] = gpcout($member['email']);

      if(!$member['no']) {
        unset($member);
        $member['level'] = 10;
        $member['admin_level'] = 10;
        if($_SESSION['log_nick_name']) $member[nick_name]= $_SESSION['log_nick_name']; else $member[nick_name]="손님";
				$_SESSION['log_no']='';
        $_SESSION['log_nick_name']= '';
    		$_SESSION['log_ip'] = '';
    		$_SESSION['log_time'] = '';
      }else{
				$_SESSION['log_nick_name'] =$member['nick_name'];
      }  
      
    }else{
        unset($member);
        $member['level'] = 10;
        $member['admin_level'] = 10;
        if($_SESSION['log_nick_name']) $member[nick_name]= $_SESSION['log_nick_name']; else $member[nick_name]="손님";
				$_SESSION['log_no']='';
        $_SESSION['log_nick_name']= '';
    		$_SESSION['log_ip'] = '';
    		$_SESSION['log_time'] = '';
    }
  }  
 return $member;
}

function getmicrotime() 
{ 
   list($usec, $sec) = explode(' ', microtime()); 
   return ((float)$usec + (float)$sec); 
} 

   //파일 확장자 알아내기
function get_ext($file) 
{ 
	//$file=eregi_replace('^.+\.([^\.]{1,})$','\\1',$file);
	// modified by Kefa because of php version 7.4.x
	$file=preg_replace('^.+\.([^\.]{1,})$','\\1',$file);
	return strtolower($file); 
} 


function go_url($url) {
 	db_close();
  echo'<script language=\'JavaScript\' type=\'text/JavaScript\'>   location.replace(\''.$url.'\');  </script> ';		
	exit;
}

function go_back() {
 	db_close();
  echo '<script language=\'JavaScript\' type=\'text/JavaScript\'>   history.back();  </script> ';		
	exit;
}


   //메일 보내기
function form_sendmail($type, $to, $to_name, $from, $from_name, $subject, $comment) {
	global $_board;
		
	if($_board[charset]=="utf-8"){
		$to = iconv("utf-8","euc-kr",$to);	
		$to_name = iconv("utf-8","euc-kr",$to_name);	
		$from = iconv("utf-8","euc-kr",$from);	
		$from_name = iconv("utf-8","euc-kr",$from_name);	
		$subject = iconv("utf-8","euc-kr",$subject);	
		$comment = iconv("utf-8","euc-kr",$comment);	
	}	

	$recipient = $to_name." <$to>";
	if($type==1) $comment = nl2br($comment);

	$headers = "From: ".$from_name." <".$from.">\n";
	$headers .= "X-Sender: <".$from.">\n";
	$headers .= "X-Mailer: PHP ".phpversion()."\n";
	$headers .= "X-Priority: 1\n";
	$headers .= "Return-Path: <".$from.">\n";

	if(!$type) $headers .= "Content-Type: text/plain; ";
	else $headers .= "Content-Type: text/html; ";
	$headers .= "charset=euc-kr\n";

	$comment = gpcout($comment);
	$comment = str_replace("\n\r","\n", $comment);
	return mail($recipient , $subject , $comment , $headers);
}

function get_dirinfo($path) {
	$handle=@opendir($path);
	while($info = readdir($handle)) {
		if($info != '.' && $info != '..') {
			$dir[] = $info;
		}
	}
	closedir($handle);
	return $dir;
}


?>
