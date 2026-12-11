const concert = getConcertFromUrl();

// Sièges déjà occupés au départ (montrer l'état "indisponible")
const INITIAL_RESERVED = ['vip-r2-s4'];

// Réservations confirmées dans ce navigateur, séparées pour chaque concert
const STORAGE_KEY = `echo-reserved-seats-${concert.id}`;

let cart = [];
let pendingSeat = null;

function loadSavedSeats() {
  try { return JSON.parse(localStorage.getItem(STORAGE_KEY)) || []; }
  catch (error) { return []; }
} 

const reservedSeats = new Set(concert.reserved);

function saveSeats(ids) {
  try { localStorage.setItem(STORAGE_KEY, JSON.stringify([...loadSavedSeats(), ...ids])); }
  catch (error) { console.warn('La réservation ne peut pas être sauvegardée dans ce navigateur.', error); }
}

const $ = (id) => document.getElementById(id);
const cartTotal = () => cart.reduce((sum, item) => sum + item.price, 0);

/* --- Plan de salle */

function renderSeats() {
  document.querySelectorAll('.seat-grid').forEach(grid => {
    const { section, name } = grid.dataset;
    const category = grid.closest('.category-zone').dataset.category;
    const rows = Number(grid.dataset.rows);
    const cols = Number(grid.dataset.cols);

    for (let r = 1; r <= rows; r++) {
      const row = document.createElement('div');
      row.className = 'seat-row';

      for (let c = 1; c <= cols; c++) {
        const label = `${String.fromCharCode(64 + r)}${c}`;
        const seat = document.createElement('span');
        seat.className = 'seat';
        seat.dataset.seatId = `${section}-r${r}-s${c}`;
        seat.dataset.category = category;
        seat.dataset.sectionName = name;
        seat.dataset.seatLabel = label;
        seat.setAttribute('role', 'button');
        seat.setAttribute('tabindex', '0');
        seat.setAttribute('aria-label', `${name}, siège ${label}`);
        row.appendChild(seat);
      }
      grid.appendChild(row);
    }
  });
  refreshSeatStyles();
}

function refreshSeatStyles() {
  document.querySelectorAll('.seat').forEach(seat => {
    const id = seat.dataset.seatId;
    const reserved = reservedSeats.has(id);
    const inCart = cart.some(item => item.id === id);

    seat.classList.toggle('is-reserved', reserved);
    seat.classList.toggle('in-cart', inCart && !reserved);
    seat.toggleAttribute('aria-disabled', reserved);
    seat.title = reserved ? 'Siège indisponible' : inCart ? 'Dans votre panier' : '';
  });
}

/* --- Ajout au panie*/

function openSeatModal(seat) {
  const id = seat.dataset.seatId;
  if (reservedSeats.has(id) || cart.some(item => item.id === id)) return;


  pendingSeat = {
    id,
    category: seat.dataset.category,
    sectionName: seat.dataset.sectionName,
    seatLabel: seat.dataset.seatLabel,
    price: getPrice(concert, seat.dataset.category)
  };

  $('modal-category').textContent = pendingSeat.sectionName;
  $('modal-seat').textContent = pendingSeat.seatLabel;
  $('modal-price').textContent = `${pendingSeat.price} €`;
  $('seat-modal').hidden = false;
  $('modal-add').focus();
}

function closeSeatModal() {
  $('seat-modal').hidden = true;
  pendingSeat = null;
}

function addPendingSeatToCart() {
  if (!pendingSeat) return;
  cart.push(pendingSeat);
  closeSeatModal();
  renderCart();
  refreshSeatStyles();
}

function removeSeatFromCart(id) {
  cart = cart.filter(item => item.id !== id);
  renderCart();
  refreshSeatStyles();
}

function renderCart() {
  const container = $('cart-items');
  const count = cart.length;
  container.innerHTML = '';

  $('cart-count').textContent = `${count} ${count > 1 ? 'places' : 'place'}`;
  $('cart-total').textContent = `${cartTotal()} €`;
  $('checkout-btn').disabled = count === 0;

  if (!count) {
    container.textContent = 'Aucune place ajoutée pour le moment.';
    return;
  }

  cart.forEach(item => {
    const chip = document.createElement('span');
    chip.className = 'cart-chip';

    const label = document.createElement('span');
    label.textContent = `${item.sectionName} · ${item.seatLabel} · ${item.price} €`;

    const remove = document.createElement('button');
    remove.type = 'button';
    remove.textContent = '×';
    remove.setAttribute('aria-label', `Retirer le siège ${item.seatLabel}`);
    remove.addEventListener('click', () => removeSeatFromCart(item.id));

    chip.append(label, remove);
    container.appendChild(chip);
  });
}

/* --- Confirmation et billet  */

function openTicketModal(bookedItems, reference, total) {
  $('ticket-reference').textContent = reference;
  $('ticket-total').textContent = `${total} €`;

  const seatsContainer = $('ticket-seats');
  seatsContainer.innerHTML = '';
  bookedItems.forEach(item => {
    const line = document.createElement('div');
    const name = document.createElement('span');
    const price = document.createElement('span');
    name.textContent = `${item.sectionName} · ${item.seatLabel}`;
    price.textContent = `${item.price} €`;
    line.append(name, price);
    seatsContainer.appendChild(line);
  });

  const qrContainer = $('ticket-qr');
  qrContainer.innerHTML = '';
  if (typeof QRCode !== 'undefined') {
    new QRCode(qrContainer, {
      text: JSON.stringify({ reference, concert: concert.id, seats: bookedItems.map(item => item.id), total }),
      width: 150,
      height: 150
    });
  } else {
    qrContainer.textContent = 'QR code indisponible';
  }

  $('ticket-modal').hidden = false;
}

function closeTicketModal() {
  $('ticket-modal').hidden = true;
}


async function confirmReservation() {
  if (!cart.length) return;

  // Enregistrement en base (reserver.php)
  const reponse = await fetch('reserver.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ concert: concert.id, places: cart })
  });
  if (reponse.status === 401) {
    alert('Connectez-vous pour réserver.');
    window.location.href = 'login.html';
    return;
  }
  if (!reponse.ok) {
    const resultat = await reponse.json();
    alert('Erreur : ' + resultat.erreur);
    return;
  }


  // On garde les informations avant de vider le panier
  const bookedItems = [...cart];
  const total = cartTotal();
  const reference = 'ECH-' + Date.now().toString().slice(-8);

  bookedItems.forEach(item => reservedSeats.add(item.id));
  

  cart = [];
  renderCart();
  refreshSeatStyles();

  const count = bookedItems.length;
  const feedback = $('cart-feedback');
  feedback.textContent = `${count} ${count > 1 ? 'places confirmées' : 'place confirmée'} ! Votre billet est prêt.`;
  feedback.hidden = false;

  openTicketModal(bookedItems, reference, total);
}

/* --- Initialisation*/

document.addEventListener('DOMContentLoaded', () => {
  // En-tête : concert choisi
  document.title = `Echo — Réservation ${concert.artist}`;
  $('booking-venue').textContent = concert.location;
  $('booking-title').textContent = concert.artist;
  $('booking-meta').textContent = `${concert.displayDate} • ${concert.time}`;

  // Prix de chaque catégorie (plan et légende)
  document.querySelectorAll('[data-price-of]').forEach(el => {
    el.textContent = `${getPrice(concert, el.dataset.priceOf)} €`;
  });

  renderSeats();
  renderCart();

  // Clic et clavier sur les sièges
  const venue = $('venue-map');
  venue.addEventListener('click', event => {
    const seat = event.target.closest('.seat');
    if (seat) openSeatModal(seat);
  });
  venue.addEventListener('keydown', event => {
    const seat = event.target.closest('.seat');
    if (seat && (event.key === 'Enter' || event.key === ' ')) {
      event.preventDefault();
      openSeatModal(seat);
    }
  });

  // Modales
  $('modal-close').addEventListener('click', closeSeatModal);
  $('modal-cancel').addEventListener('click', closeSeatModal);
  $('modal-add').addEventListener('click', addPendingSeatToCart);
  $('seat-modal').addEventListener('click', event => {
    if (event.target.id === 'seat-modal') closeSeatModal();
  });

  $('checkout-btn').addEventListener('click', confirmReservation);

  $('ticket-close').addEventListener('click', closeTicketModal);
  $('ticket-print').addEventListener('click', () => window.print());
  $('ticket-modal').addEventListener('click', event => {
    if (event.target.id === 'ticket-modal') closeTicketModal();
  });

  document.addEventListener('keydown', event => {
    if (event.key === 'Escape') {
      closeSeatModal();
      closeTicketModal();
    }
  });

  // Légende : défile jusqu'à la zone correspondante
  document.querySelectorAll('.legend-item').forEach(item => {
    item.addEventListener('click', () => {
      document
        .querySelector(`.category-zone[data-category="${item.dataset.category}"]`)
        .scrollIntoView({ behavior: 'smooth', block: 'center' });
    });
  });
});
