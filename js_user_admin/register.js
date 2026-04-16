
    const form = document.getElementById("registerForm");
    const success = document.getElementById("successMessage");

    form.addEventListener("submit", function(e) {
        e.preventDefault();

        // Simulation login
        success.style.display = "block";
    });
