<?php

class LbFront{

		function getAtField($FIELD,$TABLE,$WHERE){

			global $conn;
			$sql  = " SELECT {$FIELD} FROM {$TABLE} {$WHERE}" ;
			//echo $sql;
			$result = $conn->query($sql);
			//$result = mysqli_fetch_row($result);
			$row = $result->fetch_row();

			return $row[0];
		}
		/**
			ex) $total_count = $CallLB->getAtRowField("count(a.kidx)","docHospKnow as a",$WHERE); 
		*/

		function getAtFieldSelect($FIELD,$TABLE,$WHERE){

			global $conn;
			$sql  = " SELECT {$FIELD} FROM {$TABLE} {$WHERE}" ;
			//echo $sql;
			$result = $conn->query($sql);

			return $result;
		}


		function getAtRowField($FIELD,$TABLE,$WHERE){     // 숫자 

			global $conn;
			$sql  = " SELECT {$FIELD} as Cn FROM {$TABLE} {$WHERE}" ;
			//echo $sql;
			$result = $conn->query($sql);
			$data = $result->fetch_row();

			return $data[0];
		}

		function getAtObjectField($FIELD,$TABLE,$WHERE){  // 필드명

			global $conn;
			$sql  = " SELECT {$FIELD} FROM {$TABLE} {$WHERE}" ;
			//echo $sql;
			$result = $conn->query($sql);
			$row = $result->fetch_object();

		return $row->$FIELD;
		}


		function getAtUpdateField($FIELD,$TABLE,$WHERE){

			global $conn;
			$sql  = " UPDATE {$TABLE} SET {$FIELD} WHERE {$WHERE}" ; 
			//echo $sql;
			//$result = mysqli_query($conn, $sql);
			$result = $conn->query($sql);

		return $result;
		}

		function getAtInsertField($TABLE,$FIELD,$VALUES){

			global $conn;
			$sql  = " INSERT INTO {$TABLE} ({$FIELD}) VALUES ({$VALUES})" ;
			//echo $sql;
			//$result = mysqli_query($conn, $sql);
			$result = $conn->query($sql);
		return $result;
		}
		/**
		 ex)
			$mysqli = new mysqli('host','user','pass','db');
			if ($result = $mysqli->query("INSERT INTO t (field) VALUES ('value');")) {
				echo 'The ID is: '.$result->insert_id;
			}
		***/
		function getAtInsertFieldID($TABLE,$FIELD,$VALUES){

			global $conn;
			$sql  = " INSERT INTO {$TABLE} ({$FIELD}) VALUES ({$VALUES})" ;
			//echo $sql;
			//$result = mysqli_query($conn,$sql);
			$result = $conn->query($sql);
			$resultId = mysqli_insert_id($conn);

		return $resultId;
		}

		function getAtDeleteField($TABLE,$WHERE){

			global $conn;
			$sql  = " DELETE FROM {$TABLE} WHERE {$WHERE}" ;
			//echo $sql;
			$result = $conn->query($sql);

		return $result;
		}

		function getAtClose(){
			global $conn;
			mysqli_close($conn);
		}

		function alt_msg ($m)     { echo ("<script> alert(\"{$m}\") ; history.go(-1) ; </script>");exit ;}
		function alt_msg2($m)     { echo ("<script> alert(\"{$m}\") ; </script>");exit ; }
		function alt_msg3($m,$url){ echo ("<script> alert(\"{$m}\") ; location.href = \"{$url}\";</script>");exit ; }
		function alt_msg4($m,$url){ echo ("<script> alert(\"{$m}\") ; parent.location.href = \"{$url}\";</script>");exit ; }
		function alt_msg5($m)     { echo ("<script> alert(\"{$m}\") ; </script>");exit ; }
		function alt_msg6($url)   { echo ("<script> parent.location.href = \"{$url}\"; </script>");exit ; }
		function alt_msg6_2($url) { echo ("<script> parent.parent.location.href = \"{$url}\"; </script>");exit ; }
		function alt_msg7($url)   { echo ("<script> location.href = \"{$url}\"; </script>");exit ; }
		function alt_msg8($m,$url){ echo ("<script> alert(\"{$m}\") ; opener.location.href = \"{$url}\"; window.close(); </script>") ;exit ;}
		function alt_msg9($url)   { echo ("<script> opener.location.href = \"{$url}\"; window.close(); </script>") ;exit ;}

		function alt_msg_replace1 ($url)     { echo ("<script> location.replace(\"{$url}\") ; </script>");exit ;}
		function alt_msg_replace2 ($url)     { echo ("<script> parent.location.replace(\"{$url}\") ; </script>");exit ;}

		function alt_msg_reload () { echo ("<script> location.reload(); </script>");exit ;}
		function alt_msg_reload2 () { echo ("<script> parent.location.reload(); </script>");exit ;}
		function alt_msg_reload3 () { echo ("<script> parent.parent.location.reload(); </script>");exit ;}

		function getAtCookieLevelCheck($getParent,$getCookieUid,$returnUrl,$getLevel,$getLevelBlock){

			global $conn;
			$CallLB = new LbFront;
			if($getCookieUid){                         // 쿠키가 존재하고
				if($getLevel > $getLevelBlock){        // 차단 레벨 로직
					if(!$returnUrl){	               // 리턴값이 없으면
						if($getParent==1){             // 현재위치가 자식창이면
							$CallLB->alt_msg6("/");  // 부모창 이동
						}else{                         // 현재위치가 부모창이면
							$CallLB->alt_msg7("/");
						}

					}else{                       // 리턴값이 있으면
						if($getParent==1){       // 현재위치가 자식창이면
							$CallLB->alt_msg6($returnUrl);
						}else{                   // 현재위치가 부모창이면
							$CallLB->alt_msg7($returnUrl);
						}
					}

				}
			
			}else{                               // 쿠키가 없으면
				if($getParent==1){
					$CallLB->alt_msg6($returnUrl);
				}else{
					$CallLB->alt_msg7($returnUrl);
				}
			}
		}


		function getAtCreateThumbnail($file, $dir, $dir_sub, $result_IDX, $img_size, $max_side = false, $fixed = false) { 
			// 1 = GIF, 2 = JPEG, 3 = PNG
			if(!$max_side) $max_side = 500; 
			$file = $dir.$file;             // 원본 이미지
			//echo $file;
			if(file_exists($file)) { 
				$type = getimagesize($file); 
		
				if     (!function_exists('imagegif') && $type[2] == 1)  { $error = 'Filetype not supported. Thumbnail not created.'; } 
				elseif (!function_exists('imagejpeg') && $type[2] == 2) { $error = 'Filetype not supported. Thumbnail not created.'; } 
				elseif (!function_exists('imagepng') && $type[2] == 3)  { $error = 'Filetype not supported. Thumbnail not created.'; } 
				else { 
					// create the initial copy from the original file 
					if    ($type[2] == 1) { $image = imagecreatefromgif($file);  } 
					elseif($type[2] == 2) { $image = imagecreatefromjpeg($file); } 
					elseif($type[2] == 3) { $image = imagecreatefrompng($file);  } 
			 
					if(function_exists('imageantialias')) imageantialias($image, TRUE); 
	
					$image_attr = getimagesize($file); 
					// figure out the longest side 
					$image_width = $image_attr[0]; 
					$image_height = $image_attr[1]; 
								
					if($fixed) { 
						$image_new_width  = $max_side; 
						$image_new_height = (int)($max_side * 3 / 4); 
						// 4:3 ratio 
					} else { 
						$image_new_width = $max_side; 
						$image_ratio = $image_width / $image_new_width; 
						$image_new_height = (int) ($image_height / $image_ratio); 
					} 
	
					$thumbnail = imagecreatetruecolor($image_new_width, $image_new_height); 
					@imagecopyresampled($thumbnail, $image, 0, 0, 0, 0, $image_new_width, $image_new_height, $image_attr[0], $image_attr[1]); 
			 
					//$thumb = basename($file);
					//$destpath = dirname(__FILE__)."../../../../"."/img_file/thumb/";
					$dbpath = "/nData/thumb/".$dir_sub."/";
					$destpath = $_SERVER[DOCUMENT_ROOT]."/nData/thumb/".$dir_sub."/";
					if(!is_dir($destpath)){
						mkdir($destpath, 0777);
					} 
					$thumb = substr($file, strrpos($file, '/') + 1);
					$thumbpath = $destpath.$thumb;
					// move the thumbnail to it's final destination 
					if($type[2] == 1) { 
						if (!imagegif($thumbnail, $thumbpath,100)) { 
							$error = 'Thumbnail path invalid'; 
						} 
					} 
					elseif($type[2] == 2) { 
						if (!imagejpeg($thumbnail, $thumbpath,100)) { 
							$error = 'Thumbnail path invalid'; 
						} 
					}   
					elseif($type[2] == 3) { 
						if (!imagepng($thumbnail, $thumbpath,100)) { 
							$error = 'Thumbnail path invalid'; 
						} 
					}    
					## 줄어든 용량정보를 서버에 업데이트
					global $conn;
					$sql  = " UPDATE docHospKnowFiles SET ffolder='{$dbpath}',fsize={$img_size}, fw={$image_new_width},fh={$image_new_height} WHERE fidx = ".$result_IDX ;
					//echo $sql;
					$result = $conn->query($sql);

				} 
			} else { 
				$error = 'Source File not found'; 
			} 
			if(!empty($error)) { 
				die($error); 
			} else { 
				return $thumbpath; 
			} 
		}  // end function

		function getAtCreateThumbnailHealth($file, $dir, $dir_sub, $result_IDX, $getCookieUid, $SBID_CK, $img_size, $max_side = false, $fixed = false) { 

			// 1 = GIF, 2 = JPEG, 3 = PNG
			if(!$max_side) $max_side = 500; 
			$file = $dir.$file;             // 원본 이미지
			//echo $file;
			if(file_exists($file)) { 
				$type = getimagesize($file); 
		
				if     (!function_exists('imagegif') && $type[2] == 1)  { $error = 'Filetype not supported. Thumbnail not created.'; } 
				elseif (!function_exists('imagejpeg') && $type[2] == 2) { $error = 'Filetype not supported. Thumbnail not created.'; } 
				elseif (!function_exists('imagepng') && $type[2] == 3)  { $error = 'Filetype not supported. Thumbnail not created.'; } 
				else { 
					// create the initial copy from the original file 
					if    ($type[2] == 1) { $image = imagecreatefromgif($file);  } 
					elseif($type[2] == 2) { $image = imagecreatefromjpeg($file); } 
					elseif($type[2] == 3) { $image = imagecreatefrompng($file);  } 
			 
					if(function_exists('imageantialias')) imageantialias($image, TRUE); 
	
					$image_attr = getimagesize($file); 
					// figure out the longest side 
					$image_width = $image_attr[0]; 
					$image_height = $image_attr[1]; 
								
					if($fixed) { 
						$image_new_width  = $max_side; 
						$image_new_height = (int)($max_side * 3 / 4); 
						// 4:3 ratio 
					} else { 
						$image_new_width = $max_side; 
						$image_ratio = $image_width / $image_new_width; 
						$image_new_height = (int) ($image_height / $image_ratio); 
					} 
	
					$thumbnail = imagecreatetruecolor($image_new_width, $image_new_height); 
					@imagecopyresampled($thumbnail, $image, 0, 0, 0, 0, $image_new_width, $image_new_height, $image_attr[0], $image_attr[1]); 
			 
					//$thumb = basename($file);
					//$destpath = dirname(__FILE__)."../../../../"."/img_file/thumb/";
					$dbpath = "/nData/thumb/".$dir_sub."/";
					$destpath = $_SERVER[DOCUMENT_ROOT]."/nData/thumb/".$dir_sub."/";

					if(!is_dir($destpath)){
						mkdir($destpath, 0777);
					} 
					$thumb = substr($file, strrpos($file, '/') + 1);
					$thumbpath = $destpath.$thumb;
					// move the thumbnail to it's final destination 
					if($type[2] == 1) { 
						if (!imagegif($thumbnail, $thumbpath,100)) { 
							$error = 'Thumbnail path invalid'; 
						} 
					} 
					elseif($type[2] == 2) { 
						if (!imagejpeg($thumbnail, $thumbpath,100)) { 
							$error = 'Thumbnail path invalid'; 
						} 
					}   
					elseif($type[2] == 3) { 
						if (!imagepng($thumbnail, $thumbpath,100)) { 
							$error = 'Thumbnail path invalid'; 
						} 
					}    

					## 줄어든 용량정보를 서버에 업데이트
					global $conn;
					$sql  = " UPDATE docBbsHFile SET ffolder='{$dbpath}',fsize={$img_size}, fw={$image_new_width},fh={$image_new_height} WHERE fidx = ".$result_IDX ;
					//echo $sql;
					$result = $conn->query($sql);

				} 
			} else { 
				$error = 'Source File not found'; 
			} 
			if(!empty($error)) { 
				die($error); 
			} else { 
				return $thumbpath; 
			} 
		}  // end function

		function getPagingUser($page, $total_page, $page_scale, $js_link){#e9ecef

			// 10. 페이징을 출력할 변수 초기화
			$paging_str = "";

			// 11. 처음 페이지 링크 만들기
			$paging_str .= "<ul class=\"pagination\">";
			if ($page > 1) {
				$paging_str .= "<li class=\"first\"><a href='$js_link(1)'>first</a></li>"; 
			}

			// 12. 페이징에 표시될 시작 페이지 구하기
			$start_page = ( (ceil( $page / $page_scale ) - 1) * $page_scale ) + 1;

			// 13. 페이징에 표시될 마지막 페이지 구하기
			$end_page = $start_page + $page_scale - 1;
			if ($end_page >= $total_page) $end_page = $total_page;

			// 14. 이전 페이징 영역으로 가는 링크 만들기
			if ($start_page > 1){
				$paging_str .= "<li class=\"prev\"><a href='' href='$js_link(".($start_page - 1).")'>prev</a></li>";
			}

			// 15. 페이지들 출력 부분 링크 만들기
			if ($total_page > 1) {
				for ($i=$start_page;$i<=$end_page;$i++) {
					// 현재 페이지가 아니면 링크 걸기
					if ($page != $i){
						$paging_str .= "<li><a href='$js_link($i)'>$i</a></li>";
					// 현재페이지면 굵게 표시하기
					}else{
						$paging_str .= "<li class=\"active\"><a href='#'><strong>$i</strong></a></li>";
					}
				}
			}

			// 16. 다음 페이징 영역으로 가는 링크 만들기
			if ($total_page > $end_page){
				$paging_str .= "<li class=\"next\"><a href='$js_link(".($end_page + 1).")'>next</a></li>";
			}

			// 17. 마지막 페이지 링크 만들기
			if ($page < $total_page) {
				$paging_str .= "<li class=\"last\"><a href='$js_link($total_page);'>last</a></li>";
			}
			$paging_str .= "</ul>";

			return $paging_str;
		}

		function getPaging($page, $total_page, $page_scale, $js_link){#e9ecef

			// 10. 페이징을 출력할 변수 초기화
			$paging_str = "";

			// 11. 처음 페이지 링크 만들기
			$paging_str .= "<div class=\"page\">";
            $paging_str .= "	<ul>";

			if ($page > 1) {
				$paging_str .= "<li><a href='$js_link(1)' class='page_btn first_page'><img src=\"/images/guide/btn_first.png\" class='fas fa-angle-double-left'></a></li>"; 
			}

			// 12. 페이징에 표시될 시작 페이지 구하기
			$start_page = ( (ceil( $page / $page_scale ) - 1) * $page_scale ) + 1;

			// 13. 페이징에 표시될 마지막 페이지 구하기
			$end_page = $start_page + $page_scale - 1;
			if ($end_page >= $total_page) $end_page = $total_page;

			// 14. 이전 페이징 영역으로 가는 링크 만들기
			if ($start_page > 1){
				$paging_str .= "<li><a href='' href='$js_link(".($start_page - 1).")' class='page_btn first_page'><img src=\"/images/guide/btn_before.png\" class='fas fa-angle-double-left'></i></a></li>";
			}

			// 15. 페이지들 출력 부분 링크 만들기
			if ($total_page > 1) {
				for ($i=$start_page;$i<=$end_page;$i++) {
					// 현재 페이지가 아니면 링크 걸기
					if ($page != $i){
						$paging_str .= "<li class='page-item'><a class='page-link' href='$js_link($i)'>$i</a></li>";
					// 현재페이지면 굵게 표시하기
					}else{
						$paging_str .= "<li><a href='#' class='page_num on'>$i</a></li>";
					}
				}
			}

			// 16. 다음 페이징 영역으로 가는 링크 만들기
			if ($total_page > $end_page){
				$paging_str .= "<li><a href='$js_link(".($end_page + 1).")' class='page_btn next_page'><img src=\"/images/guide/btn_atter.png\" class='fas fa-angle-right'></a></li>";
			}

			// 17. 마지막 페이지 링크 만들기
			if ($page < $total_page) {
				$paging_str .= "<li><a href='$js_link($total_page);' class='page_btn last_page'><img src=\"/images/guide/btn_next.png\" class='fas fa-angle-double-right'></a></li>";
			}

            $paging_str .= "	</ul>";
			$paging_str .= "</div>";
			return $paging_str;
		}

		function getPagingAdm($page, $total_page, $page_scale, $js_link){

			// 10. 페이징을 출력할 변수 초기화
			$paging_str = "";

			// 11. 처음 페이지 링크 만들기
			$paging_str .= "<div class='paging'>";
			$paging_str .= "<strong>";
			if ($page > 1) {
				$paging_str .= "<a href='$js_link(1)'><img src='/guide/admin/assets/img/btn_first.gif' alt='처음' /></a>";
			}

			// 12. 페이징에 표시될 시작 페이지 구하기
			$start_page = ( (ceil( $page / $page_scale ) - 1) * $page_scale ) + 1;

			// 13. 페이징에 표시될 마지막 페이지 구하기
			$end_page = $start_page + $page_scale - 1;
			if ($end_page >= $total_page) $end_page = $total_page;

			// 14. 이전 페이징 영역으로 가는 링크 만들기
			if ($start_page > 1){
				$paging_str .= " &nbsp;<a href='$js_link(".($start_page - 1).")'><img src='/guide/admin/assets/img/btn_front.gif' alt='이전' /></a>";
			}
			$paging_str .= " </strong>";
			$paging_str .= " <span>";
			// 15. 페이지들 출력 부분 링크 만들기
			if ($total_page > 1) {
				for ($i=$start_page;$i<=$end_page;$i++) {
					// 현재 페이지가 아니면 링크 걸기
					if ($page != $i){
						$paging_str .= " <a href='$js_link($i)' class='pageNo'>$i</a>";
					// 현재페이지면 굵게 표시하기
					}else{
						$paging_str .= " <a href='#' class='pageNo on'>$i</a> ";
					}
				}
			}
			$paging_str .= " </span>";
			$paging_str .= " <strong>";
			// 16. 다음 페이징 영역으로 가는 링크 만들기
			if ($total_page > $end_page){
				$paging_str .= " &nbsp;<a href='$js_link(".($end_page + 1).")'><img src='/guide/admin/assets/img/btn_next.gif' alt='다음' /></a>";
			}

			// 17. 마지막 페이지 링크 만들기
			if ($page < $total_page) {
				$paging_str .= " &nbsp;<a href='$js_link($total_page);'><img src='/guide/admin/assets/img/btn_end.gif' alt='마지막' /></a>";
			}
			$paging_str .= " </strong>";
			$paging_str .= " </div>";
			return $paging_str;
		}

		function getAtRepassword($email){

			global $conn;
			$sql = " SELECT mb_no FROM docMember WHERE mb_email = '{$email}' ";
			//echo "<br>".$SQL."<Br>";
			$result = $conn->query($sql);
			$row = mysqli_fetch_row($result);
			//echo $row[0]."<br>";
			//echo $email."<br>";
			if($row[0]){  
				##$SERIAL_MAKE = "abcdefghijklmnopqrstuvwxhz0123456789"; // 시리얼 번호 생성 
				//$SERIAL_MAKE = "abc0123456789";
				$SERIAL_MAKE = "0123456789";
				SRAND((DOUBLE)MICROTIME()*1000000); 
				for($i=0; $i<6; $i++){ 
				$SERIACODEMAKE  .= $SERIAL_MAKE[RAND()%STRLEN($SERIAL_MAKE)]; 
				UNIQID($SERIACODE);} 
				$SERIACODE = $SERIACODEMAKE; //// 신규발급
				$RETURNPW = MD5($SERIACODEMAKE); //// 신규발급
				$_SQLUP = " UPDATE docMember SET mb_password='{$RETURNPW}' WHERE mb_email = '{$email}'" ;
				echo $_SQLUP;
				$_RESULTUP = $conn->query($_SQLUP);
				//echo $_SQLUP."<Br>";
				//echo $_RESULTUP."<Br>";
			}

		return $SERIACODE;
		} // end function

		function getAtAskContent($getIdx,$getUid){

			global $conn;
			$sql  = " select k.nSubject, k.nOper, k.nAddr1, k.nAddr2, k.nAge, k.nSex, k.nTitle, k.nContent, k.nFiles ";
			$sql .= " from docHospKnow as k ";
			$sql .= " where k.kidx = {$getIdx} ";
			$sql .= " and   k.fk_mb_no = {$getUid} ";

			//echo $sql; 
			$result = $conn->query($sql);

		return $result; 
		}  // end function

		function getAtHospKnowFilesCheck($getIdx){

			global $conn;
			$sql  = " SELECT f.fidx, f.ffolder, f.fname, f.fhname  ";
			$sql .= " FROM docHospKnowFiles AS f WHERE f.fk_kidx = {$getIdx} " ;
			$sql .= " ORDER BY f.fidx ASC ";
			//echo $sql;
			if ($result = $conn->query($sql)) {
				while ($row = $result->fetch_object()) {
					$ffolder = $row->ffolder;
					$fname = $row->fname;
					$fhname = $row->fhname;
					?>
					&nbsp;첨부된 이미지 : &nbsp;<a href='https://www.doctor-friend.com<?=$ffolder.$fhname?>' target='_blank'><?=$fname?></a> &nbsp;&nbsp;&nbsp;
					<input type="checkbox" name="getFileDel" id="md_checkbox_21" value="1"/>
					<label for="md_checkbox_21">삭제</label>	
					<?
				}
			}
		}

		function getAtBbsRegisterFile($mode,$sort_bbsId,$inpath,$img_file_name,$picture_file_name_tmp,$img_size,$SBID_CK,$W,$H,$ext){

			global $conn;
			$regdate = date('Y-m-d H:i:s');
			$sql  = " insert into docBbsHFile (fk_bbsId,fext,ffolder,fname,fhname,fsize,fw,fh,fstate,regdate) VALUES ";
			$sql .= " (0, '$ext', '$inpath', '$img_file_name', '$picture_file_name_tmp', $img_size, $W, $H, 0, '$regdate')";
			//echo $sql;
			$result = $conn->query($sql);

		return $result;
		}  // end function


		function getAtMyIsNull($getUid){

			global $conn;
			$sql  = " select nState, count(*) as Cn ";
			$sql .= " from docMemberHosp ";
			$sql .= " where fk_mb_no = {$getUid} ";
			//echo $sql; 
			$result = $conn->query($sql);

		return $result; 
		} 

		function getAtHospSearch($WHERE,$WHERE_SERCH,$Limit1,$Limit2){

			global $conn;
			$sql  = " SELECT a.idx, a.yadmNm, a.addr, a.telno ";
			$sql .= " FROM getHospBasisList AS a {$WHERE} {$WHERE_SERCH}";
			$sql .= " ORDER BY a.yadmNm DESC Limit {$Limit1}, {$Limit2} ";
			//echo $sql;
			$result = $conn->query($sql);

		return $result; 
		}
}
?>