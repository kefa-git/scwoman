<?php
class db_info{
    const db_url = "localhost";
    const user_id = "sywoman";
    const passwd = "Sy406289**";
    const db = "sywoman";

}

// MySQL DBMS 서버 접속
$conn = new mysqli(db_info::db_url, db_info::user_id, db_info::passwd, db_info::db);
$conn->query("set names utf8");
mysqli_query($conn, "set session character_set_connection=utf8;");
mysqli_query($conn, "set session character_set_results=utf8;");
mysqli_query($conn, "set session character_set_client=utf8;");


if($conn->connect_errno){
    //echo "falid to connect to MySQL : ".$conn->connect_error;
}
if (!$conn->set_charset("utf8")) {
	printf("utf8 문자 세트를 가져오다가 에러가 났습니다 : %s\n", $conn->error);
} else {
	//printf("현재 문자 세트 : %s\n", $mysqli->character_set_name());
	//위 코드를 분석해 보면 알겠지만, character_set_name()은 PHP가 DB 인코딩을 뭘로 이해하고 있는지 가져오는 메서드다.
}


?>