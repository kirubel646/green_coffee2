"use strict";

// Fixed Navbar on Scroll
const header = document.querySelector('header');

function fixedNavbar() {
    header.classList.toggle('scrolled', window.pageYOffset > 0);
}
fixedNavbar();
window.addEventListener('scroll', fixedNavbar);

// Toggle Menu (for mobile)
const menu = document.querySelector('#menu-btn');
menu.addEventListener('click', function () {
    const nav = document.querySelector('.navbar');
    nav.classList.toggle('active');
});

// Toggle User Box (login/logout/register)
const userBtn = document.querySelector('#user-btn');
userBtn.addEventListener('click', function () {
    const userBox = document.querySelector('.user-box'); 
    userBox.classList.toggle('active');
});

/* ------------------- Home Page Slider -------------------- */
const leftArrow = document.querySelector('.left-arrow .bxs-left-arrow'),
    rightArrow = document.querySelector('.right-arrow .bxs-right-arrow'),
    slider = document.querySelector('.slider');

function scrollRight() {
    if (slider.scrollWidth - slider.clientWidth === slider.scrollLeft) {
        slider.scrollTo({
            left: 0,
            behavior: "smooth"
        });
    } else {
        slider.scrollBy({
            left: window.innerWidth,
            behavior: "smooth"
        });
    }
}

function scrollLeft() {
    slider.scrollBy({
        left: -window.innerWidth,
        behavior: "smooth"
    });
}

let timeId = setInterval(scrollRight, 7000);

function resetTimer() {
    clearInterval(timeId);
    timeId = setInterval(scrollRight, 7000);
}

// Handle Arrow Clicks
slider.addEventListener('click', function (ev) {
    if (ev.target === leftArrow) {
        scrollLeft();
        resetTimer();
    } else if (ev.target === rightArrow) {
        scrollRight();
        resetTimer();
    }
});

/* ------------------- Testimonial Slider -------------------- */
const slides = document.querySelectorAll('.testimonial-items'); // Ensure this class exists on each item
let index = 0;

function nextSlide() {
    slides[index].classList.remove('active');
    index = (index + 1) % slides.length;
    slides[index].classList.add('active');
}

function prevSlide() {
    slides[index].classList.remove('active');
    index = (index - 1 + slides.length) % slides.length;
    slides[index].classList.add('active');
}

