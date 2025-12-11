const sampleGames = [
  { title: 'Void Echoes', price: '24,99 €', discount: '-20%', category: 'Action' },
  { title: 'Stadtplaner', price: '14,99 €', discount: '-10%', category: 'Simulation' },
  { title: 'PixelRacer', price: '9,99 €', discount: null, category: 'Arcade' },
  { title: 'Nebelhain', price: '19,99 €', discount: '-35%', category: 'RPG' }
];

const cart = [];

function renderGames() {
  const grid = document.getElementById('gameGrid');
  grid.innerHTML = '';
  sampleGames.forEach((game) => {
    const card = document.createElement('div');
    card.className = 'card';
    card.innerHTML = `
      <div class="title">${game.title}</div>
      <div class="meta">${game.category}</div>
      <div class="price">${game.price} ${game.discount ? `<span class="discount">${game.discount}</span>` : ''}</div>
      <button class="btn btn-primary" onclick="addToCart('${game.title}')">In den Warenkorb</button>
    `;
    grid.appendChild(card);
  });
}

function addToCart(title) {
  cart.push(title);
  const cartItems = document.getElementById('cartItems');
  cartItems.textContent = cart.join(', ');
  openModal('cartModal');
}

function openModal(id) {
  document.getElementById(id)?.classList.add('open');
}

function closeModal(id) {
  document.getElementById(id)?.classList.remove('open');
}

function submitLogin() {
  const email = document.getElementById('email').value;
  alert(`Eingeloggt als ${email}`);
  closeModal('loginModal');
}

document.addEventListener('DOMContentLoaded', renderGames);
