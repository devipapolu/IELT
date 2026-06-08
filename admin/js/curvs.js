
curvyCorners.addEvent(window, 'load', initCorners);

  function initCorners() {

	var settings = {
      tl: { radius: 0 },
      tr: { radius: 0 },
      bl: { radius: 10 },
      br: { radius: 10 },
      antiAlias: true
    }
	var settings1 = {
      tl: { radius: 5 },
      tr: { radius: 0 },
      bl: { radius: 5 },
      br: { radius: 0 },
      antiAlias: true
    }
	var settings2 = {
      tl: { radius: 15 },
      tr: { radius: 15 },
      bl: { radius: 15 },
      br: { radius: 15 },
      antiAlias: true
    }
	var settings3 = {
      tl: { radius: 10 },
      tr: { radius: 10 },
      bl: { radius: 10 },
      br: { radius: 10 },
      antiAlias: true
    }
	var settings4 = {
      tl: { radius: 10 },
      tr: { radius: 10 },
      bl: { radius: 0 },
      br: { radius: 0 },
      antiAlias: true
    }
	var settings5 = {
      tl: { radius: 5 },
      tr: { radius: 5 },
      bl: { radius: 0 },
      br: { radius: 0 },
      antiAlias: true
    }
	var settings6 = {
      tl: { radius: 5 },
      tr: { radius: 5 },
      bl: { radius: 5 },
      br: { radius: 5 },
      antiAlias: true
    }
	var settings7 = {
      tl: { radius: 0 },
      tr: { radius: 0 },
      bl: { radius: 5 },
      br: { radius: 5 },
      antiAlias: true
    }
	
	var settings12 = {
      tl: { radius: 7 },
      tr: { radius: 7 },
      bl: { radius: 0 },
      br: { radius: 0 },
      antiAlias: true
    }
	curvyCorners(settings6, ".top_icons");
	curvyCorners(settings7, ".pan_bottom");
	curvyCorners(settings7, ".sidebarmenu_down");
	curvyCorners(settings5, ".sidebarmenu_up");
	curvyCorners(settings4, ".footer");
	curvyCorners(settings6, ".border");
	curvyCorners(settings3, ".searchresult_box");
	curvyCorners(settings4, ".searchresult_box_hedding");
	curvyCorners(settings12, ".page_headding");
	
	
	

	


  }
function MM_jumpMenu(targ,selObj,restore){ //v3.0
  eval(targ+".location='"+selObj.options[selObj.selectedIndex].value+"'");
  if (restore) selObj.selectedIndex=0;
}
