$(document).ready(function(){
    const slider = $("#slider_news").owlCarousel({
        loop:true,
        margin:30,
        nav:true,
autoplay:false,
autoplayTimeout:5000,
smartSpeed:250,
        responsive:{
            0:{
                items:1
            },
            600:{
                items:3
            },
            1000:{
                items:3
            }
        }
    });
});


$(document).ready(function(){
    const slider = $("#slider_reviews").owlCarousel({
        loop:true,
        margin:30,
        nav:true,
autoplay:false,
autoplayTimeout:5000,
smartSpeed:250,
        responsive:{
            0:{
                items:1
            },
            600:{
                items:1
            },
            1000:{
                items:1
            }
        }
    });
});



var acc_faq = document.getElementsByClassName("accordion_faq");
var i_faq;

for (i_faq = 0; i_faq < acc_faq.length; i_faq++) {
  acc_faq[i_faq].addEventListener("click", function() {
    this.classList.toggle("active_faq");
    var panel_faq = this.nextElementSibling;
    if (panel_faq.style.maxHeight) {
      panel_faq.style.maxHeight = null;
    } else {
      panel_faq.style.maxHeight = panel_faq.scrollHeight + "px";
    }
  });
}

$(function() {
    $(document).on("click", ".mobile_menu_container .parent", function(e) {
        e.preventDefault();
        $(".mobile_menu_container .activity").removeClass("activity");
        $(this).siblings("ul").addClass("loaded").addClass("activity");
    });
    $(document).on("click", ".mobile_menu_container .back", function(e) {
        e.preventDefault();
        $(".mobile_menu_container .activity").removeClass("activity");
        $(this).parent().parent().removeClass("loaded");
        $(this).parent().parent().parent().parent().addClass("activity");
    });
    $(document).on("click", ".mobile_menu", function(e) {
        e.preventDefault();
        $(".mobile_menu_container").addClass("loaded");
        $(".mobile_menu_overlay").fadeIn();
    });
    $(document).on("click", ".mobile_menu_overlay", function(e) {
        $(".mobile_menu_container").removeClass("loaded");
        $(this).fadeOut(function() {
            $(".mobile_menu_container .loaded").removeClass("loaded");
            $(".mobile_menu_container .activity").removeClass("activity");
        });
    });
})