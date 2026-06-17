$(window).scroll(function navbarScroll(){
    if ( $(window).scrollTop() > 282 && document.documentElement.clientWidth > 1000){
        $("#navbar").css("position", "fixed");
        $("#navbar").css("top", "0px");
        $("#navbar").css("width", "94.5vw");
        
        
        $("body").css("margin-top" , "90px");
        
        $("#navbar li").css("padding-top","10px");
        $("#navbar li").css("padding-bottom","10px");
    } else {
        $("#navbar").css("position", "static");
        $("body").css("margin-top" , "0px");
        
        $("#navbar").css("width", "initial");
        
        $("#navbar li").css("padding-top","27.5px");
        $("#navbar li").css("padding-bottom","27.5px");
    }
});