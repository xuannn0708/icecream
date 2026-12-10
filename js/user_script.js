const userbtn = document.querySelector('#user-btn');
userbtn.addEventListener('click', function(){
    const userbox = document.querySelector('.profile-detail');
    userbox.classList.toggle('active');
    menubar.classList.remove('active');
    searchForm.classList.remove('active');

    
})

let searchForm = document.querySelector('.header .flex .search-form');
document.querySelector('#search-btn').onclick = () =>{
    searchForm.classList.toggle('active');
    menubar.classList.remove('active');
   
   
}

let menubar = document.querySelector('.header .flex .navbar');
document.querySelector('#menu-btn').onclick = () =>{
    menubar.classList.toggle('active');
    searchForm.classList.remove('active');
   
   
}

// let profile = document.querySelector('.header .profile-detail');
// document.querySelector('#user-btn').onclick = () =>{
//     profile.classList.toggle('active');
   
// }

//home

const imgBox = document.querySelector('.slider-container');
const slides = document.getElementsByClassName('slideBox');
var i = 0;

function nextSlide(){
    slides[i].classList.remove('active');
    i = (i + 1) % slides.length;
    slides[i].classList.add('active');
}

function prevSlide(){
    slides[i].classList.remove('active');
    i = (i - 1 + slides.length) % slides.length;
    slides[i].classList.add('active');
}
