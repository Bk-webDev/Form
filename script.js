document.addEventListener("DOMContentLoaded", () => {
  // clear buttons
  document.querySelectorAll("[data-clear]").forEach((btn) => {
    btn.addEventListener("click", (e) => {
      const form = e.target.closest("form");
      if (form) form.reset();
    });
  });

  // simple client-side validation example for register
  const regForm = document.getElementById("regForm");
  if (regForm) {
    regForm.addEventListener("submit", (e) => {
      const first = regForm.elements["first_name"].value.trim();
      const last = regForm.elements["last_name"].value.trim();
      if (!first || !last) {
        e.preventDefault();
        alert("Please enter First and Last name.");
      }
    });
  }
});
