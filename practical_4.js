// var acc = document.getElementsByClassName("ques");
//     var i;
    
//     for (i = 0; i < acc.length; i++) {
//         acc[i].addEventListener("click", function () {
//             this.classList.toggle("active");
//             var ans = this.nextElementSibling;
//             if (ans.style.maxHeight) {
//                 ans.style.maxHeight = null;
//             } else {
//                 ans.style.maxHeight = ans.scrollHeight + "px";
//             }
//         });
//     }

document.addEventListener("DOMContentLoaded", () => {
  const questions = document.querySelectorAll(".ques");

  questions.forEach((button) => {
    button.addEventListener("click", () => {
      const answer = button.nextElementSibling;
      answer.style.display = (answer.style.display === "block") ? "none" : "block";
    });
  });
});


let slideIndex = 1;
showSlide(slideIndex);


function changeSlide(n) {
  showSlide(slideIndex += n);
}


function showSlide(n) {
  const slides = document.getElementsByClassName("slides");

  if (n > slides.length) {
    slideIndex = 1;
  }
  if (n < 1) {
    slideIndex = slides.length;
  }

 
  for (let i = 0; i < slides.length; i++) {
    slides[i].style.display = "none";
  }

  
  slides[slideIndex - 1].style.display = "block";
}