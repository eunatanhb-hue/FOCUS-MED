document.addEventListener("DOMContentLoaded", () => {
    const passwordInput = document.getElementById("password");
    const togglePassword = document.getElementById("togglePassword");

    if (passwordInput && togglePassword) {
        togglePassword.addEventListener("click", () => {
            const passwordIsHidden = passwordInput.type === "password";

            passwordInput.type = passwordIsHidden ? "text" : "password";
            togglePassword.textContent = passwordIsHidden ? "Ocultar" : "Mostrar";
            togglePassword.setAttribute(
                "aria-label",
                passwordIsHidden ? "Ocultar senha" : "Mostrar senha"
            );
        });
    }
});
