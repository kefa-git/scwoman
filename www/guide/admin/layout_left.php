<?php
if ($strPageNo==1) {
    $styleDepth1 = "depth1_on";
}else {
    $styleDepth1 = "depth1";
	$subDepth1 = "depth2";
}
if ($strPageNo==2) {
    $styleDepth2 = "depth1_on";
}else {
    $styleDepth2 = "depth1";
}
if ($strPageNo==3) {
    $styleDepth3 = "depth1_on";
}else {
    $styleDepth3 = "depth1";
}
if ($strPageNo==4) {
    $styleDepth4 = "depth1_on";
}else {
    $styleDepth4 = "depth1";
}

?>
		<!-- 왼쪽메뉴 -->
		<div id="sidebar">
			<h2>사이트 관리<span>Administrator</span></h2>
			<div class="navbar">
				<ul>
<?php if($getCookieAdLevel=='A') { ?>
					<li>
						<a href="<?=$getAdDirMenu?>/mentor" class="<?=$styleDepth1?>">멘토링관리</a>
					</li>
					<li>
						<a href="<?=$getAdDirMenu?>/counsel" class="<?=$styleDepth2?>">상담관리</a>
					</li>
<?php } ?>
<?php if($getCookieAdLevel=='B') { ?>
					<li>
						<a href="<?=$getAdDirMenu?>/banner" class="<?=$styleDepth4?>">배너관리</a>
					</li>
<?php } ?>
					<li>
						<a href="<?=$getAdDirMenu?>/account" class="<?=$styleDepth3?>">관리자계정</a>
					</li>
				</ul>
			</div>
		</div>
		<!-- //왼쪽메뉴 -->
		