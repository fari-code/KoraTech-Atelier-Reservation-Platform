let input = document.querySelector(".pwd input");
let action = document.querySelector(".fa-eye");
action.addEventListener("click", () => {
  if (input.type === "password") {
    input.type = "text";
    action.classList.add("active");
  } else {
    input.type = "password";
    action.classList.remove("active");
  }
});
