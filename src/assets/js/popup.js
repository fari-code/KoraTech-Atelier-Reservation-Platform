const popup = document.getElementById("popup");
const popupContent = document.getElementById("popupContent");
const btnAnnuler = document.getElementById("btnAnnuler");

document.addEventListener("click", function (e) {
  if (e.target.closest(".popupButton")) {
    popup.classList.remove("hidden");
    popup.classList.add("flex");

    setTimeout(() => {
      popupContent.classList.remove("scale-90", "opacity-0");
      popupContent.classList.add("scale-100", "opacity-100");
    }, 10);
  }
});

btnAnnuler.addEventListener("click", () => {
  setTimeout(() => {
    popup.classList.add("hidden");
  }, 10);
});

popup.addEventListener("click", (e) => {
  if (!popupContent.contains(e.target)) {
    closePopup();
  }
});

function closePopup() {
  popupContent.classList.remove("scale-100", "opacity-100");
  popupContent.classList.add("scale-90", "opacity-0");

  setTimeout(() => {
    popup.classList.add("hidden");
    popup.classList.remove("flex");
  }, 300);
}
