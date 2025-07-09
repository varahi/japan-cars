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


// Backcall modal
var backcall_modal = document.getElementById("backcall_modal");
var backcall_btn = document.getElementById("backcall");
var backcall_btn_footer = document.getElementById("backcall_footer");
var backcall_span = document.getElementsByClassName("backcall_close")[0];

backcall_btn.onclick = function() {
  backcall_modal.style.display = "block";
}

backcall_btn_footer.onclick = function() {
    backcall_modal.style.display = "block";
}

backcall_span.onclick = function() {
  backcall_modal.style.display = "none";
}

window.onclick = function(event) {
  if (event.target == backcall_modal) {
    backcall_modal.style.display = "none";
  }
}

// Request on the main page
var request_modal = document.getElementById("request_modal");
var request_btn = document.getElementById("request");
var request_span = document.getElementsByClassName("request_close")[0];

if (request_btn) {
    request_btn.onclick = function() {
        request_modal.style.display = "block";
    }
}

if(request_span) {
    request_span.onclick = function() {
        request_modal.style.display = "none";
    }
}

window.onclick = function(event) {
  if (event.target == request_modal) {
    request_modal.style.display = "none";
  }
}

// Request transportation on https://narodnyyavto.ru/pages/dostavka-avto-po-rf
var request_transportation_modal = document.getElementById("request_transportation_modal");
var request_transportation_btn = document.getElementById("request_transportation_btn");
var request_transportation_span = document.getElementsByClassName("request_transportation_close")[0];

if (request_transportation_btn) {
    request_transportation_btn.onclick = function() {
        request_transportation_modal.style.display = "block";
    }
}

if(request_transportation_span) {
    request_transportation_span.onclick = function() {
        request_transportation_modal.style.display = "none";
    }
}

window.onclick = function(event) {
    if (event.target == request_transportation_modal) {
        request_transportation_modal.style.display = "none";
    }
}

// Calculate on the main page
var calculate_modal = document.getElementById("calculate_modal");
var calculate_btn = document.getElementById("calculate");
var calculate_span = document.getElementsByClassName("calculate_close")[0];

if(calculate_btn) {
    calculate_btn.onclick = function() {
        calculate_modal.style.display = "block";
    }
}
if(calculate_span) {
    calculate_span.onclick = function() {
        calculate_modal.style.display = "none";
    }
}
window.onclick = function(event) {
  if (event.target == calculate_modal) {
    calculate_modal.style.display = "none";
  }
}

// Calculate on footer
var calculate_modal_footer = document.getElementById("calculate_modal_footer");
var calculate_btn_footer = document.getElementById("calculate_footer");
var calculate_span_footer = document.getElementsByClassName("calculate_close_footer")[0];

if(calculate_btn_footer) {
    calculate_btn_footer.onclick = function() {
        calculate_modal_footer.style.display = "block";
    }
}
if(calculate_span_footer) {
    calculate_span_footer.onclick = function() {
        calculate_modal_footer.style.display = "none";
    }
}
window.onclick = function(event) {
    if (event.target == calculate_modal_footer) {
        calculate_modal_footer.style.display = "none";
    }
}

var currencies_modal = document.getElementById("currencies_modal");
var currencies_btn = document.getElementById("currencies");
var currencies_span = document.getElementsByClassName("currencies_close")[0];

if(currencies_modal) {
    currencies_btn.onclick = function() {
        currencies_modal.style.display = "block";
    }
}

if(currencies_span) {
    currencies_span.onclick = function() {
        currencies_modal.style.display = "none";
    }
}

window.onclick = function(event) {
  if (event.target == currencies_modal) {
    currencies_modal.style.display = "none";
  }
}

$('.input-file input[type=file]').on('change', function(){
    let file = this.files[0];
    $(this).next().html(file.name);
});


const maskedInputs = document.querySelectorAll('.phone-input');
maskedInputs.forEach(input => {
    Inputmask("+7 (999) 999-99-99").mask(input); // Example for a date mask
});


// Open the Modal
function openModal() {
  document.getElementById("myModal").style.display = "block";
}

// Close the Modal
function closeModal() {
  document.getElementById("myModal").style.display = "none";
}

var slideIndex = 1;
showSlides(slideIndex);

// Next/previous controls
function plusSlides(n) {
  showSlides(slideIndex += n);
}

// Thumbnail image controls
function currentSlide(n) {
  showSlides(slideIndex = n);
}


function showSlides(n) {
  var i;
  var slides = document.getElementsByClassName("mySlides");
  var dots = document.getElementsByClassName("demo");
  var captionText = document.getElementById("caption");
  if (n > slides.length) {slideIndex = 1}
  if (n < 1) {slideIndex = slides.length}
  for (i = 0; i < slides.length; i++) {
    slides[i].style.display = "none";
  }
  for (i = 0; i < dots.length; i++) {
    dots[i].className = dots[i].className.replace(" active", "");
  }
  slides[slideIndex-1].style.display = "block";
  dots[slideIndex-1].className += " active";
  captionText.innerHTML = dots[slideIndex-1].alt;
}




const images = document.querySelectorAll(".gallery__item img");
let imgIndex
let imgSrc;
// get images src onclick
images.forEach((img, i) => {
    img.addEventListener("click", (e) => {
        imgSrc = e.target.src;
        //run modal function
        imgModal(imgSrc);
        //index of the next image
        imgIndex = i;
    });
});
//creating the modal
let imgModal = (src) => {
    const modal = document.createElement("div");
    modal.setAttribute("class", "modal2");
    //add modal to the parent element 
    document.querySelector(".main_gallery").append(modal);
    //adding image to modal
    const newImage = document.createElement("img");
    newImage.setAttribute("src", src);
    //creating the close button
    const closeBtn = document.createElement("i");
    closeBtn.setAttribute("class", "fas fa-times closeBtn");
    //close function
    closeBtn.onclick = () => {
        modal.remove();
    };
//next and previous buttons
const nextBtn = document.createElement("i");
nextBtn.setAttribute("class", "fas fa-angle-right nextBtn");
// change the src of current image to the src of next image
nextBtn.onclick = () => {
    newImage.setAttribute("src", nextImg())
};
const prevBtn = document.createElement("i");
prevBtn.setAttribute("class", "fas fa-angle-left prevBtn");
// change the src of current image to the src of pevious image
prevBtn.onclick = () => {
    newImage.setAttribute("src", prevImg())
}
modal.append(newImage, closeBtn, nextBtn, prevBtn);
};

//next image function
let nextImg = () => {
    imgIndex++;
    //check if it is the the last image
    if (imgIndex >= images.length) {
        imgIndex = 0
    }
    //return src of the new image
    return images[imgIndex].src;
};
//previous image function
let prevImg = () => {
    imgIndex--;
    console.log(imgIndex);
    //check if it is the first image
    if (imgIndex < 0) {
        imgIndex = images.length - 1
    }
    //return src of previous image
    return images[imgIndex].src
}