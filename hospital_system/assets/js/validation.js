document.addEventListener('DOMContentLoaded', () => {
    const loginForm = document.querySelector('form');
    const usernameInput = document.getElementById('username');
    const passwordInput = document.getElementById('password');

    loginForm.addEventListener('submit', (e) => {
        let errors = [];

        // 1. Check if Username is empty or too short
        if (usernameInput.value.trim() === "") {
            errors.push("Username is required.");
            setError(usernameInput);
        } else if (usernameInput.value.length < 4) {
            errors.push("Username must be at least 4 characters.");
            setError(usernameInput);
        } else {
            setSuccess(usernameInput);
        }

        // 2. Check if Password is empty
        if (passwordInput.value.trim() === "") {
            errors.push("Password is required.");
            setError(passwordInput);
        } else {
            setSuccess(passwordInput);
        }

        // If there are errors, stop the form from submitting to PHP
        if (errors.length > 0) {
            e.preventDefault();
            console.log("Form validation failed:", errors);
        }
    });

    // Helper function to show error styling
    function setError(input) {
        input.style.borderColor = "#e74c3c"; // Red border
        input.style.backgroundColor = "#fdf2f2";
    }

    // Helper function to reset success styling
    function setSuccess(input) {
        input.style.borderColor = "#27ae60"; // Green border
        input.style.backgroundColor = "#f2fdf5";
    }
});