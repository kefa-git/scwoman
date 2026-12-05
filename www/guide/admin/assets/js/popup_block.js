$(document).ready(function(){	   
	//When you click on a link with class of poplight and the href starts with a # 
	$('a.poplight[href^=#]').click(function() {

		var popID = $(this).attr('rel'); //Get Popup Name
		var popURL = $(this).attr('href'); //Get Popup href to define size
		var getIdx = $(this).attr('id');	// 상대방 UID
		//var getQ = $(this).attr('title'); // my q

		//Pull Query & Variables from href URL
		var query= popURL.split('?');
		var dim= query[1].split('&');
		var popWidth = dim[0].split('=')[1]; //Gets the first query string value

		//if(getIdx){
		//	document.fm_coin.getIdx.value = getIdx;
		//}	
		
		/*
		if(getQ){
			get_id("my_q").innerHTML = "<span>"+getQ+"</span>" ;
			get_id("my_aa").innerHTML = "<span><textarea name='reg_a' style='width:100%;height:40px;'></textarea></span>" ;
		}
		*/
		//window.onload = function(){ js_myQ(getQ); }

		//Fade in the Popup and add close button
		$('#' + popID).fadeIn().css({ 'width': Number( popWidth ) }).prepend();
		
		//Define margin for center alignment (vertical + horizontal) - we add 80 to the height/width to accomodate for the padding + border width defined in the css
		var popMargTop = ($('#' + popID).height() + 80) / 2;
		var popMargLeft = ($('#' + popID).width() + 80) / 2;
		
		//Apply Margin to Popup
		$('#' + popID).css({ 
			'margin-top' : -popMargTop,
			'margin-left' : -popMargLeft
		});
		
		//Fade in Background
		$('body').append('<div id="fade"></div>'); //Add the fade layer to bottom of the body tag.
		$('#fade').css({'filter' : 'alpha(opacity=40)'}).fadeIn(); //Fade in the fade layer 
		
		return false;
	});
	//Close Popups and Fade Layer
	$('a.closewin, #fade').live('click', function() { //When clicking on the close or fade layer...
	  	$('#fade , .popup_block').fadeOut(function() {
			//$('#fade, a.closewin').remove();  
	}); //fade them both out
		return false;
	});
});




