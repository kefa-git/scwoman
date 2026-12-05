<?php
include('../_commonA.php');
include('../lib/sc.Class.php');

$CallLB = new LbFront; 

if($_REQUEST[getCode]){
	$getCode = $_REQUEST[getCode];
}else{
	$getCode = 1;
}

switch ($getCode) {
case 1: $mCode = "보건의료 서비스"; break;
case 2: $mCode = "사무회계 서비스"; break;
case 3: $mCode = "사회복지 서비스"; break;
case 4: $mCode = "기타 서비스(교육/생산)"; break;
case 5: $mCode = "홍보마케팅 서비스"; break;
case 6: $mCode = "창업분야"; break;
}
?>


						<div style="margin-top: 30px"></div>
						<h4><?php echo $mCode;?></h4>
						<div style="margin-top: -20px"></div>
							<div class="mento_list_wrap extension">		
<?php
		$strFields = " a.* ";
		$strWheres = " WHERE a.m_code = ".$getCode;
		$strOrders = " ORDER BY a.midx DESC ";
		$results = $CallLB->getAtFieldSelect($strFields,"sc_mentor as a",$strWheres.$strOrders);
		if($results){
			for($i = 0; $rows = $results->fetch_object(); $i++){ 
				switch ($rows->m_code) {
				case 1: $mCode = "보건의료 서비스"; break;
				case 2: $mCode = "사무회계 서비스"; break;
				case 3: $mCode = "사회복지 서비스"; break;
				case 4: $mCode = "기타 서비스(교육/생산)"; break;
				case 5: $mCode = "홍보마케팅 서비스"; break;
				case 6: $mCode = "창업분야"; break;
				}
?>							
								<div class="item n0">	
									<div class="detail">
										<div class="Minfo">					
											<span class="name"><?=$rows->m_name?></span>
											<!-- <span class="area">지역 : 강진군 / 고흥군 / 곡성군</span> -->
										</div>
									</div>
									<div class="Mfield">
										<span class="Mfield_title"><?php echo $mCode?></span><br/>
										<span class="Mfield_detail"><?php echo $rows->m_profile?></span>
									</div>
								</div>
<?php
			}
		}
?>
							</div>

