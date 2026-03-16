    // Get all slide elements
    let slides = document.querySelectorAll(".slide");
    let index = 0;

    // Show the current slide and hide others
    function showSlide() {
        slides.forEach((slide, i) => {
            slide.classList.remove("active"); // Hide all slides
            if (i === index) slide.classList.add("active"); // Show current slide
        });
        index = (index + 1) % slides.length; // Move to next slide
    }

    // Change slide every 3 seconds
    setInterval(showSlide, 3000);
    showSlide(); // Show first slide on page load

    // Profile dropdown toggle
    const userIcon = document.getElementById("userIcon");
    const userDropdown = document.getElementById("userDropdown");

    if (userIcon && userDropdown) {
        // Show/hide dropdown when user icon is clicked
        userIcon.addEventListener("click", (e) => {
            e.stopPropagation(); // Prevent closing dropdown when clicking icon
            userDropdown.classList.toggle("show");
        });

        // Close dropdown when clicking outside
        window.addEventListener("click", () => {
            if (userDropdown.classList.contains("show")) {
                userDropdown.classList.remove("show");
            }
        });
    }

    // Navbar menu toggle for small screens
    const menuToggle = document.querySelector(".menu-toggle");
    const navbar = document.querySelector(".navbar");
    if (menuToggle && navbar) {
        // Show/hide navbar when menu icon is clicked
        menuToggle.addEventListener("click", () => {
            navbar.classList.toggle("active");
        });
    }

    // Contact form validation
    const form = document.querySelector(".contact-form form");
    const textarea = form.querySelector(".contact-message");

    form.addEventListener("submit", function (e) {
        e.preventDefault(); // Stop form from submitting

        const message = textarea.value.trim();

        if (message === "") {
            alert("Please enter a message before submitting."); // Show alert if empty
            return;
        }
        textarea.value = ""; // Clear textarea
        alert("Thank you! Your message has been sent."); // Show success message
    });