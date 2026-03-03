const article = document.getElementById("article");

async function dataJson() {
  const reponse = await fetch(
    "http://localhost/koratech/src/assets/json/atelier.json",
  );
  const data = await reponse.json();
  return data;
}

function addElement(data) {
  for (let i = 0; i < data.length; i++) {
    let name_atelier = data[i].name_atelier;
    let categories = data[i].categorie_atelier;
    let description = data[i].description_atelier;
    let total_place = data[i].nbre_place_Atelier;
    let instutor_atelier = data[i].instructeur_Atelier;
    let time_atelier = data[i].time_execution_Atelier;
    let date_atelier = data[i].date_disponible_Atelier;
    let tarif_Atelier = data[i].tarif_Atelier;
    let image = data[i].image;
    let lieu_Atelier = data[i].lieu_Atelier;
    let name = `img_${i}`;

    let divElement = document.createElement("div");

    divElement.innerHTML = `
          <div class="bg-white overflow-hidden shadow-md rounded-xl cursor-pointer hover:-translate-y-2.5 transition-all">
      <img
        src=${image}
        alt=${name}
        class="object-cover h-76 w-full bg-center"
      />
      
      <!-- Conteneur principal avec flex column -->
      <div class="flex flex-col p-3">
        <!-- En-tête avec nom_atelier et badge -->
        <div class="flex justify-between items-start gap-4 mb-4">
          <h2 class="text-slate-900 text-[24px] md:text-2xl font-semibold title flex-1">
            ${name_atelier}
          </h2>
          <p class="bg-blue-100 text text-blue-600 text-sm px-2 py-1 rounded-md font-medium whitespace-nowrap">
            <i class="fa-solid fa-user-group"></i> ${total_place} places
          </p>
        </div>

        <!-- Catégorie -->
        <p class="text text-xs md:text-sm uppercase tracking-wide text-gray-500 font-medium mb-3">
          ${categories}
        </p>

        <!-- Description -->
        <h3 class="text text-[16px] mb-2 text-gray-700 leading-relaxed md:text-base">
          ${description}
        </h3>
        
        <!-- Liste des catégories -->
        <div class="space-y-2 mb-4">
          <p class="text text-sm text-gray-500 flex items-center gap-2">
            <i class="fa-solid fa-chalkboard-user"></i> ${instutor_atelier}
          </p>
          <p class="text text-sm text-gray-500 flex items-center gap-2">
            <i class="fa-regular fa-clock"></i> ${time_atelier} minutes
          </p>
          <p class="text text-sm text-gray-500 flex items-center gap-2">
            <i class="fa-solid fa-location-dot"></i> ${lieu_Atelier}
          </p>
          <p class="text text-sm text-gray-500 flex items-center gap-2">
            <i class="fa-regular fa-calendar-days"></i> ${date_atelier} dates disponibles
          </p>
        </div>

        <!-- Prix et bouton -->
        <div class="flex items-center justify-between mt-auto">
          <span class="text-3xl font-bold text text-slate-900">${tarif_Atelier}$</span>
          <button class="bg-blue-600 text animate-pulse hover:bg-blue-700 text-white px-4 py-2 rounded-lg cursor-pointer font-medium popupButton transition">
            <i class="fa-solid fa-calendar-check"></i> Reserver
          </button>
        </div>
      </div>
    </div>  `;

    article.appendChild(divElement);
  }
}

// dataJson().then(data => addElement(data));

async function init() {
  const data = await dataJson();
  addElement(data);
}

init();
