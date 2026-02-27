const titleText = "Nos Ateliers";
const paragraphText = "Découvrez et réservez nos ateliers créatifs";

let i = 0;
let j = 0;
let deleted = false;

function animateText() {
  const title = document.getElementById("title");
  const paragraph = document.getElementById("paragraph");

  if (!deleted) {
    title.textContent = titleText.slice(0, i++);
    paragraph.textContent = paragraphText.slice(0, j++);

    if (i > titleText.length && j > paragraphText.length) {
      setTimeout(() => (deleted = true), 1000);
    }
    // } else {
    //   title.textContent = titleText.slice(0, i--);
    //   paragraph.textContent = paragraphText.slice(0, j--);

    //   if (i < 0 && j < 0) {
    //     deleted = false;
    //     i = 0;
    //     j = 0;
    //   }
  }

  setTimeout(animateText, 80);
}
animateText();
