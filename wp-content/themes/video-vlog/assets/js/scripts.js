(function ($) {
  "use strict";

  //document ready function
  jQuery(document).ready(function ($) {
    $("#video-vlog-menu").myPorfolioAccessDropdown();
  }); // end document ready

  $.fn.myPorfolioAccessDropdown = function () {
    var el = $(this);

    /* Make dropdown menus keyboard accessible */
    $("a", el)
      .focus(function () {
        $(this).parents("li").addClass("hover");
      })
      .blur(function () {
        $(this).parents("li").removeClass("hover");
      });
  };
})(jQuery);

document.addEventListener("DOMContentLoaded", function () {
    "use strict";

    const addClassButton = document.getElementById("miSearch");
    const removeClassButton = document.getElementById("miRSearch");
    const myElement = document.getElementById("vhSearch");

    if (addClassButton && removeClassButton && myElement) {
        addClassButton.addEventListener("click", function() {
            myElement.classList.add("highlight");
        });

        addClassButton.addEventListener('keyup', function(event) {
            if (event.key === 'Enter' || event.key === ' ') {
                event.preventDefault();
                addClassButton.click();
            }
        });

        removeClassButton.addEventListener('keyup', function(event) {
            if (event.key === 'Enter' || event.key === ' ') {
                event.preventDefault();
                removeClassButton.click();
            }
        });

        removeClassButton.addEventListener("click", function() {
            myElement.classList.remove("highlight");
        });
        
        removeClassButton.addEventListener("blur", function() {
            myElement.classList.remove("highlight");
        });
    }

    // Enable smooth scrolling for the entire page
    document.documentElement.style.scrollBehavior = "smooth";

    // Get reference to the header element
    const header = document.getElementById("masthead");

    if (header) {
        // Calculate the desired scroll distance (e.g., 10% of the viewport height)
        const scrollDistance = window.innerHeight * 0.1; // Adjust this value as needed

        // Add a scroll event listener to the window
        window.addEventListener("scroll", function () {
            // Check if the user has scrolled down the calculated distance
            if (window.scrollY > scrollDistance) {
                // Add a class to the header to make it fixed
                header.classList.add("myport-hfixed");
            } else {
                // Remove the class to make the header return to its original position
                header.classList.remove("myport-hfixed");
            }
        });
    }
});
