 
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
		$stNum="03"; 
		$mNum="03_03";
	?>
	<!-- lnb --> 
	<? include $_SERVER["DOCUMENT_ROOT"]."/include/lnb_guide.php";  ?>  
		 
	<!-- lnb 끝 -->   





 
	
	<div class="contentArea">

	    <!-- tit_area -->
		<div class="tit_area">
			<p class="location"><img src="/images/comm/shome.gif"><a href="/" >HOME</a><img src="/images/comm/sarrow.gif"><a href=01.php class=here_link>커뮤니티</a><img src="/images/comm/sarrow.gif">구인정보(일자리정보)</p>
			<h3 class="title">구인정보(일자리정보)</h3>
		</div>
	 <!--//tit_area -->
	 

	 <!-- ###실제컨텐츠영역 -->
		<div class="contents_in">
        	<style>.btn_job a{ 	display: inline-block; width: 150px; text-align: center; color: #fff; font-weight: 400; padding: 5px 0; border-radius: 2px; background:#03C}</style>
        	<div class="btn_job"><a href="job_01.php">구인신청</a></div>

			 <iframe src="/board/bbs/board.php?bo_table=job&amp;wr_id=<?=$wr_id?>"  name="myframe" width="100%" marginwidth="0" height="100%" marginheight="0" scrolling="No" frameborder="no" id="myframe" allowtransparency="true" onload="doResize(this)"></iframe>




		
		</div>
	<!--//실제컨텐츠영역-->	 


	 </div> 
  </div> 
  <!--//Contents -->



<? include $_SERVER["DOCUMENT_ROOT"]."/include/footer.php"; ?>
    
	