const concerts = [
  {
    id: 1,
    artist: "Aurora Pulse",
    genre: "Synthwave & Électro",
    date: "2026-06-14",
    displayDate: "14 juin 2026",
    time: "20h30",
    location: "Montpellier — Zénith Sud",
    price: 39,
    placesLeft: "Places disponibles",
    image: "https://images.unsplash.com/photo-1470229722913-7c0e2dbbafd3?auto=format&fit=crop&w=800&q=80",
    description: "Un show immersif mêlant synthétiseurs analogiques, visuels laser violets et percussions live pour ouvrir la saison estivale.",
    lineup: ["Aurora Pulse (Headliner)", "Kairo Wave (1re partie)", "DJ Nocturne"]
  },
  {
    id: 2,
    artist: "Neon Echo",
    genre: "Indie Pop & Dream Electropop",
    date: "2026-06-21",
    displayDate: "21 juin 2026",
    time: "19h45",
    location: "Lyon — Halle Tony Garnier",
    price: 45,
    placesLeft: "Dernières places",
    image: "https://images.unsplash.com/photo-1501386761578-eac5c94b800a?auto=format&fit=crop&w=800&q=80",
    description: "Une soirée festive et aérienne autour du nouvel album de Neon Echo, avec scénographie lumineuse et reprise des titres phares en chœur.",
    lineup: ["Neon Echo", "Léna Sol", "Collectif Prism"]
  },
  {
    id: 3,
    artist: "Velvet Horizon",
    genre: "Alternative Rock & Shoegaze",
    date: "2026-07-03",
    displayDate: "3 juillet 2026",
    time: "21h00",
    location: "Paris — Accor Arena",
    price: 52,
    placesLeft: "Places disponibles",
    image: "https://images.unsplash.com/photo-1459749411175-04bf5292ceea?auto=format&fit=crop&w=800&q=80",
    description: "Guitares saturées, nappes atmosphériques et mise en scène grand format pour l'unique date estivale de Velvet Horizon en France.",
    lineup: ["Velvet Horizon", "The Static Bloom", "Sora"]
  },
  {
    id: 4,
    artist: "Midnight Mirage",
    genre: "House & Future Bass",
    date: "2026-07-18",
    displayDate: "18 juillet 2026",
    time: "22h00",
    location: "Marseille — Le Dôme",
    price: 34,
    placesLeft: "Places disponibles",
    image: "https://images.unsplash.com/photo-1514525253161-7a46d19cd819?auto=format&fit=crop&w=800&q=80",
    description: "Un set nocturne haute énergie avec système son spatialisé, jeux de lumières roses et invités surprises tout au long de la nuit.",
    lineup: ["Midnight Mirage", "Vespera", "Milo T."]
  }
];


/* Supplément de chaque catégorie par rapport au tarif de la Fosse (= "à partir de"). */
const SUPPLEMENTS = { fosse: 0, cat2: 30, cat3: 50, cat1: 60, vip: 90 };

/* Prix d'une place : tarif Fosse du concert + supplément de la catégorie */
function getPrice(concert, category) {
  return concert.price + SUPPLEMENTS[category];
}

/* Concert demandé dans l'URL (?id=2), le premier par défaut */
function getConcertFromUrl() {
  const id = Number(new URLSearchParams(window.location.search).get("id"));
  return concerts.find((c) => c.id === id) || concerts[0];
}

/* 
   Accueil (ruban défilant) et page Concerts (grille)
    */
const track = document.getElementById("concerts-track");
const searchForm = document.getElementById("search-form");

function createCardHTML(concert) {
  return `
    <a href="concert.html?id=${concert.id}" class="concert-card-link" aria-label="Voir la présentation de ${concert.artist}">
      <article class="concert-card">
        <img src="${concert.image}" alt="${concert.artist}" class="card-poster" />
        <div class="card-body">
          <h2 class="card-artist">${concert.artist}</h2>
          <p class="card-meta">📅 ${concert.displayDate}</p>
          <p class="card-meta">📍 ${concert.location}</p>
          <div class="card-footer">
            <span class="card-price">dès ${concert.price} €</span>
            <span class="card-cta-label">DÉCOUVRIR</span>
          </div>
        </div>
      </article>
    </a>
  `;
}

function renderConcerts(list) {
  if (!track) return;

  if (list.length === 0) {
    track.classList.remove("is-scrolling");
    track.innerHTML = `<p class="empty-message">Aucun concert ne correspond à votre recherche.</p>`;
    return;
  }

  // Le ruban défile en boucle : on duplique les cartes à partir de 3 concerts
  const scrolling = track.classList.contains("roll-track") && list.length >= 3;
  const cardsHTML = list.map(createCardHTML).join("");
  track.innerHTML = scrolling ? cardsHTML + cardsHTML : cardsHTML;
  track.classList.toggle("is-scrolling", scrolling);
}

if (track) {
  renderConcerts(concerts);
}

if (searchForm) {
  searchForm.addEventListener("submit", (e) => {
    e.preventDefault();
    const artist = document.getElementById("filter-artist").value.toLowerCase().trim();
    const date = document.getElementById("filter-date").value;
    const location = document.getElementById("filter-location").value.toLowerCase().trim();

    renderConcerts(
      concerts.filter(
        (c) =>
          c.artist.toLowerCase().includes(artist) &&
          (!date || c.date === date) &&
          c.location.toLowerCase().includes(location)
      )
    );
  });
}

/* 
   Présentation d'un concert (concert.html)
    */
const detailContainer = document.getElementById("concert-detail");

if (detailContainer) {
  const concert = getConcertFromUrl();
  document.title = `Echo — ${concert.artist}`;

  detailContainer.innerHTML = `
    <a href="upcoming.html" class="back-link">← Retour aux concerts</a>
    <div class="detail-grid">
      <img src="${concert.image}" alt="${concert.artist}" class="detail-poster" />

      <section class="detail-panel">
        <span class="badge">${concert.placesLeft}</span>
        <h1 class="detail-title">${concert.artist}</h1>

        <div class="detail-meta-list">
          <div class="detail-meta-item">
            <span>Date & heure</span>
            <strong>${concert.displayDate} • ${concert.time}</strong>
          </div>
          <div class="detail-meta-item">
            <span>Lieu</span>
            <strong>${concert.location}</strong>
          </div>
          <div class="detail-meta-item">
            <span>Style</span>
            <strong>${concert.genre}</strong>
          </div>
        </div>

        <p>${concert.description}</p>

        <div>
          <p class="card-meta">Programmation de la soirée :</p>
          <ul class="detail-lineup">
            ${concert.lineup.map((act) => `<li>♪ ${act}</li>`).join("")}
          </ul>
        </div>

        <div class="detail-booking-bar">
          <div>
            <span class="card-meta">Tarif à partir de</span>
            <div class="detail-price">${concert.price} € / billet</div>
          </div>
          <a href="booking.html?id=${concert.id}" class="btn-primary">RÉSERVER MA PLACE</a>
        </div>
      </section>
    </div>
  `;
}
 
/* 
   Connexion / inscription (login.html)
    */
const authCard = document.getElementById("auth-card");

if (authCard) {
  document.getElementById("show-register").addEventListener("click", () => authCard.classList.add("active"));
  document.getElementById("show-login").addEventListener("click", () => authCard.classList.remove("active"));

  /* authCard.querySelector(".sign-up form").addEventListener("submit", (e) => e.preventDefault());*/
}

/*Après connexion */
const boutonConnexion = document.querySelector('.nav-actions a[href="login.html"]');
if (boutonConnexion && document.cookie.includes("connecte=1")) {
  boutonConnexion.href = "logout.php";
  boutonConnexion.textContent = "Déconnexion";

  const lienBillets = document.createElement("a");
  lienBillets.href = "mesbillets.php";
  lienBillets.textContent = "Mes billets";
  lienBillets.className = "btn-outline";
  boutonConnexion.before(lienBillets);
} 

const menu = document.querySelector('.nav-actions');
if (menu && document.cookie.includes("admin=1")) {
  const lienAdmin = document.createElement('a');
  lienAdmin.href = 'formulaire_concert.php';
  lienAdmin.textContent = 'Admin';
  menu.prepend(lienAdmin);
  
}
