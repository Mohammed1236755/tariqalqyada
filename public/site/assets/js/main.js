/*$*/
$(function () {
    
    'use strict';

    // $(window).scroll(function(){

    //     if ($(window).scrollTop() >= 50) {
    //         $('body').addClass('fixed-header');
    //     }
    //     else {
    //         $('body').removeClass('fixed-header');
    //     }

    // });

    /* Toggle Navbar Menu - Small Screen */

    var clicked = false;
    var $header = $('.main-header'),
        $mobileMenu = $('#m-menu');
    $header.find('.toggle-nav').click(function () {
        var $this = $(this);
        $this.toggleClass('active');
        if (!clicked) {
            clicked = true;
            $mobileMenu.toggleClass('active');
            setTimeout(function () {
                clicked = false;
            });
        }
    });

    var clicked = false;
    var $mobileMenuu = $('#m-menu');
    $mobileMenuu.find('.toggle-nav').click(function () {
        var $this = $(this);
        $this.addClass('active');
        if (!clicked) {
            clicked = true;
            $mobileMenuu.toggleClass('active');
            setTimeout(function () {
                clicked = false;
            });
        }
    });
 

    $('#m-menu .nav-items li a').on('click', function() {
        $('#m-menu').removeClass('active');
    })
    
    
});

$(document).ready(function() {
    $(".toggle-password").click(function() {

        // $(this).removeClass('fe-eye-off field-icon toggle-password').toggleClass("fe-eye fe-eye-off field-icon toggle-password");
        var input = $($(this).attr("toggle"));
        if (input.attr("type") == "password") {
        input.attr("type", "text");
        } else {
        input.attr("type", "password");
        }
    });


    $('a[href*="#"]')
    // Remove links that don't actually link to anything
      .not('[href="#"]')
      .not('[href="#0"]')
      .click(function(event) {
          // On-page links
          if (
          location.pathname.replace(/^\//, '') == this.pathname.replace(/^\//, '') 
          && 
          location.hostname == this.hostname
          ) {
          // Figure out element to scroll to
          var target = $(this.hash);
          target = target.length ? target : $('[name=' + this.hash.slice(1) + ']');
          // Does a scroll target exist?
          if (target.length) {
              // Only prevent default if animation is actually gonna happen
              event.preventDefault();
              $('html, body').animate({
              scrollTop: target.offset().top - 90
              }, 700);
          }
          }
      });
})

