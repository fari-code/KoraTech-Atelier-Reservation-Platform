const valideBtn = document.getElementById("valideBtn");
const notifcation = document.getElementById("notifcation");
valideBtn.addEventListener("click", () => {
  setTimeout(() => {
    notifcation.classList.remove("translate-y-20", "opacity-0");
    notifcation.classList.add("translate-y-0", "opacity-100");
  }, 1000);

  setTimeout(() => {
    notifcation.classList.add("translate-y-20", "opacity-0");
    notifcation.classList.remove("translate-y-0", "opacity-100");
  }, 3000);
});
