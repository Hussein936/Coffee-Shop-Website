document.addEventListener("DOMContentLoaded", () => {
 const passwordInput = document.querySelector("#login-password");
 const toggleButton = document.querySelector(".password-toggle");

 if (!passwordInput || !toggleButton) return;

 toggleButton.addEventListener("click", () => {
     const isPassword = passwordInput.type === "password";

     passwordInput.type = isPassword ? "text" : "password";
     toggleButton.setAttribute("aria-pressed", String(isPassword));
     toggleButton.setAttribute(
         "aria-label",
         isPassword ? "Hide password" : "Show password"
     );
 });
});
