function handlePreloader() {
    if($('.preloader').length){
        $('.preloader').delay(200).fadeOut(500);
    }
}

$(window).on('load', function() {
    handlePreloader();
    TM_Pricing_Switcher_Smart();
  TM_Pricing_Switcher_Btn();
});	