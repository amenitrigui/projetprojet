
    const form = document.getElementById("loginForm");
    const success = document.getElementById("successMessage");

    form.addEventListener("submit", function(e) {
        e.preventDefault();

        // Simulation login
        success.style.display = "block";
    });
