 
<? include $_SERVER["DOCUMENT_ROOT"]."/include/comm.php"; ?>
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
	 

	 <!-- Visual -->
	<!-- <div id="visual" class="subtop_introduce">  -->
	<!-- </div>  -->
	<!--//Visual -->




<!-- Contents -->
<div id="contents">

    <? 
		$stNum="02"; 
		$mNum="02_06";
	?>
	<!-- lnb --> 
	<? include $_SERVER["DOCUMENT_ROOT"]."/include/lnb_program.php";  ?>  
		 
	<!-- lnb 끝 -->   





 
	
	<div class="contentArea">

	    <!-- tit_area -->
		<div class="tit_area">
			<p class="location"><img src="/images/comm/shome.gif"><a href="/" >HOME</a><img src="/images/comm/sarrow.gif"><a href=01.php class=here_link>커뮤니티</a><img src="/images/comm/sarrow.gif">프로그램 제안</p>
			<h3 class="title">프로그램 제안</h3>
		</div>
	 <!--//tit_area -->
	 

	 <!-- ###실제컨텐츠영역 -->
		<div class="contents_in">

			<iframe src="/board/bbs/board.php?bo_table=free&amp;wr_id=<?=$wr_id?>"  name="myframe" width="100%" marginwidth="0" height="100%" marginheight="0" scrolling="No" frameborder="no" id="myframe" allowtransparency="true" onload="doResize(this)"></iframe>




		
		</div>
	<!--//실제컨텐츠영역--> 


	 </div> 
  </div> 
  <!--//Contents -->



<? include $_SERVER["DOCUMENT_ROOT"]."/include/footer.php"; ?>
    
	