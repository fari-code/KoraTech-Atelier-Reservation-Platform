<!doctype html>
<html>

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link href="./output.css" rel="stylesheet" />
  <!--####link favicon###-->
  <link
    rel="icon"
    type="image/png"
    href="../src/favicon/favicon-96x96.png"
    sizes="96x96" />
  <link rel="icon" type="image/svg+xml" href="../src/favicon/favicon.svg" />
  <link rel="shortcut icon" href="../src/favicon/favicon.ico" />
  <link
    rel="apple-touch-icon"
    sizes="180x180"
    href="../src/favicon/apple-touch-icon.png" />
  <link rel="manifest" href="../src/favicon/site.webmanifest" />
  <!--###link favicon###-->

  <!--###cdn font-awesome###-->
  <link
    rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css"
    integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw=="
    crossorigin="anonymous"
    referrerpolicy="no-referrer" />
  <!--###cdn font-awesome###-->
  <!--Police-->
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link
    href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&family=Open+Sans:ital,wght@0,300..800;1,300..800&family=Playfair+Display:ital,wght@0,400..900;1,400..900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
    rel="stylesheet" />
  <link
    href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Poppins:wght@500;600;700&display=swap"
    rel="stylesheet" />
  <!--Police-->

  <!--Script-->
  <script src="../src/assets/js/animateText.js" defer></script>
  <script src="../src/assets/js/article.js" defer></script>
  <script src="../src/assets/js/popup.js" defer></script>
  <script src="../src/assets/js/notification.js" defer></script>
  <!--Script-->

  <style>
    .shadow-bottom {
      box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
    }

    .Open-Sans {
      font-family: "Open Sans", sans-serif;
    }

    .big {
      width: 100vh;
    }

    .title {
      font-family: "Poppins", sans-serif;
    }

    .text {
      font-family: "Inter", sans-serif;
    }
  </style>
</head>

<body>
  <header
    class="flex justify-between items-center w-full z-100 bg-white px-3 py-6 shadow-bottom">
    <div class="inline-flex items-center">
      <img
        src="./assets/images/Koratech.png"
        alt="logo"
        class="rounded-full h-16 w-16 object-cover" />
      <div class="mx-3">
        <h1 class="text-4xl md:text-5xl font-semibold">KoraTech</h1>
        <p class="text-sm Open-Sans text-gray-400">
          Plateforme de reservation d'ateliers
        </p>
      </div>
    </div>
    <div>
      <ul class="inline-flex">
        <li
          class="mx-3 text-white border p-3 rounded-lg bg-blue-500 Open-Sans hover:bg-blue-600 transition-all">
          <a href="#"><i class="fa-solid fa-shop"></i> Catalogue</a>
        </li>
        <li
          class="mx-3 text-gray-800 border p-3 rounded-lg border-gray-500 Open-Sans hover:text-white hover:bg-blue-500 hover:border-0 transition-all">
          <a href="#"><i class="fa-solid fa-users-gear"></i> Administration</a>
        </li>
      </ul>
    </div>
  </header>
  <main>
    <!--HEAD MAIN-->

    <section class="container mx-auto py-8 px-3 space-y-4">
      <div class="mb-2">
        <h2 class="text-5xl font-sans py-2 text-gray-800" id="title">
          
        </h2>
        <p class="text-gray-500 font-sans Open-Sans" id="paragraph">
        
        </p>
      </div>
    </section>
    <!--INPUT-->

    <section class="container mx-auto py-2">
      <div class="space-y-3 flex flex-col md:flex-row gap-3">
        <div
          class="flex flex-1 bg-white items-center border border-gray-300 rounded-md focus-within:ring-2 focus-within:ring-blue-500">
          <!--icon-->
          <span class="text-gray-400 px-3"><i class="fa-brands fa-sistrix"></i></span>
          <!-- input -->
          <input
            type="search"
            name="search"
            id="search"
            placeholder="Rechercher un atelier..."
            class="w-full p-3 rounded-md focus:outline-0" />
        </div>
        <div>
          <select
            name="Categories"
            id="Categories"
            class="p-3 w-full rounded-sm border border-gray-300 focus-within:outline-none focus:ring-blue-500 Open-sans font-sans bg-white text-base text-black">
            <option value="All">Toutes les catégories</option>
            <option value="DÉVELOPPEMENT WEB">DÉVELOPPEMENT WEB</option>
            <option value="DESIGN & UI/UX">DESIGN & UI/UX</option>
            <option value="INTELLIGENCE ARTIFICIELLE">
              INTELLIGENCE ARTIFICIELLE
            </option>
            <option value="CYBERSÉCURITÉ">CYBERSÉCURITÉ</option>
            <option value="DÉVELOPPEMENT MOBILE">DÉVELOPPEMENT MOBILE</option>
          </select>
        </div>
      </div>
    </section>

    <!--article-->
    <section class="w-full max-w-300 container m-auto p-4">
      <div
        class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6"
        id="article"></div>
    </section>
    <!--popup-->
    <div id="popup" class="fixed inset-0 bg-black/5 backdrop-blur-sm items-center justify-center hidden  z-50">

      <div id="popupContent" class="bg-white rounded-xl shadow-2xl w-[90%] max-w-md px-3.5 transform py-4 scale-90 overflow-hidden opacity-0 transition-all duration-500 ">

        <div class="flex justify-between items-center  py-2 mb-2   border-b border-gray-100">
          <h2 class="text-lg font-bold">Réserver un atelier</h2>
          <button onclick="closePopup()" class="text-gray-500 hover:text-red-500  transition-all cursor-pointer text-lg">✕</button>
        </div>

        <form action="" id="formReservation" class="space-y-2">

          <div class="flex flex-1 flex-col space-y-1.5">
            <label class="text font-medium text-lg" for="Name">Nom complet</label>
            <input type="text" name="Name" id="Name" placeholder="Hina Wagiri" autocomplete="name" class="w-full border text border-gray-400 rounded-md px-3 py-1 focus:ring-2 focus:ring-blue-500 focus:outline-none focus:ring-offset-2 ">
          </div>

          <div class="flex flex-1 flex-col space-y-3">
            <div class="flex flex-1 flex-col space-y-1.5">
              <label class="text font-medium text-lg" for="email">Email</label>
              <input type="email" name="email" id="email" placeholder="hina.wagir" autocomplete="email" class="w-full border border-gray-400 rounded-md px-3 py-1 focus:ring-2 focus:ring-blue-500 focus:outline-none focus:ring-offset-2 ">
            </div>

            <div class="flex flex-1 flex-col space-y-1.5">
              <label class="text font-medium text-lg" for="phoneNumber">Telephone</label>
              <input type="tel" name="phoneNumber" id="phoneNumber" placeholder="+33 6 12 34 56 78" autocomplete="tel" class="w-full border border-gray-400 rounded-md px-3 py-1 focus:ring-2 focus:ring-blue-500 focus:outline-none focus:ring-offset-2 ">
            </div>

            <div class="flex flex-1 flex-col space-y-1.5">
              <label class="text font-medium text-lg" for="dateAtelier">Date de l'atelier</label>
              <input type="text" name="dateAtelier" id="dateAtelier" placeholder="Jean Dupont" autocomplete="date" class="w-full border border-gray-400 rounded-md px-3 py-1 focus:ring-2 focus:ring-blue-500 focus:outline-none focus:ring-offset-2 ">
            </div>

            <div class="flex flex-1 flex-col space-y-1.5">
              <label class="text font-medium text-lg" for="participants">Nombre de participants</label>
              <input type="number" name="participants" id="participants" placeholder="Jean Dupont" autocomplete="number" value="1" class="w-full border border-gray-400 rounded-md px-3 py-1 focus:ring-2 focus:ring-blue-500 focus:outline-none focus:ring-offset-2 ">
            </div>

            <div class="flex justify-between items-center mb-1 px-4 py-2">
              <h4 class="text-lg font-medium">Total:</h4>
              <h4 class="text-lg font-medium">120$</h4>
            </div>

            <div class="px-6 py-4  flex justify-end space-x-3">
              <button type="button" id="btnAnnuler" class="px-4 py-2 text-sm font-medium transition-all text-gray-700 bg-white border border-gray-300 rounded-lg cursor-pointer  hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                Annuler
              </button>
              <button type="button" id="valideBtn" class="px-4 py-2 text-sm font-medium text-white bg-blue-500 border border-blue-500 rounded-lg cursor-pointer hover:bg-blue-600 transition-all  focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                Confirmer la réservation
              </button>
            </div>
        </form>
      </div>
    </div>
    <!-- Notification -->
    <div id="notifcation"
      class="fixed bottom-5 mx-2 right-2  text  w-90 h-auto py-4 bg-blue-600 text-white px-6 rounded-lg shadow-lg
            transform translate-y-20 opacity-0 transition-all duration-300 z-50">
      <div class="w-full h-auto py-4 ">
        <h3 class="text text-base font-medium text-white"><i class="fa-solid fa-circle-check"></i> Réservation confirmée avec succès !</h3>
        <p class="text-white pl-4 text text-sm font-normal">Vous recevrez un email de confirmation à exemple@gmail.com </p>
      </div>
    </div>
  </main>
  <!--Footer-->

  <?php include_once "../src/includes/footer.php" ?>
</body>

</script>

</html>