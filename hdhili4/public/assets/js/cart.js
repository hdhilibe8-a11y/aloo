/* Cart stored in localStorage.
 * Structure: [{ id: number, name: string, price: number, qty: number }]
 */

const CART_KEY = 'me_cart_v1';

function readCart() {
  try {
    const raw = localStorage.getItem(CART_KEY);
    const decoded = raw ? JSON.parse(raw) : [];
    return Array.isArray(decoded) ? decoded : [];
  } catch {
    return [];
  }
}

function writeCart(items) {
  localStorage.setItem(CART_KEY, JSON.stringify(items));
  updateCartBadge();
}

function updateCartBadge() {
  const items = readCart();
  const count = items.reduce((sum, it) => sum + (Number(it.qty) || 0), 0);
  document.querySelectorAll('[data-cart-count]').forEach((el) => {
    el.textContent = String(count);
  });
}

function addToCart(product) {
  const items = readCart();
  const id = Number(product.id);
  const existing = items.find((x) => Number(x.id) === id);
  if (existing) existing.qty = Number(existing.qty) + 1;
  else items.push({ id, name: String(product.name), price: Number(product.price), qty: 1 });
  writeCart(items);
}

function removeFromCart(productId) {
  const id = Number(productId);
  const next = readCart().filter((x) => Number(x.id) !== id);
  writeCart(next);
}

function setQty(productId, qty) {
  const id = Number(productId);
  const q = Math.max(1, Number(qty) || 1);
  const items = readCart();
  const it = items.find((x) => Number(x.id) === id);
  if (!it) return;
  it.qty = q;
  writeCart(items);
}

function clearCart() {
  writeCart([]);
}

function formatMoney(n) {
  const v = Number(n) || 0;
  return v.toFixed(2) + ' €';
}

function renderCartTable(container) {
  const items = readCart();
  if (!container) return;
  if (!items.length) {
    container.innerHTML = '<div class="flash">Your cart is empty.</div>';
    return;
  }

  const total = items.reduce((sum, it) => sum + (Number(it.price) || 0) * (Number(it.qty) || 0), 0);
  const rows = items
    .map((it) => {
      const line = (Number(it.price) || 0) * (Number(it.qty) || 0);
      return `
        <tr>
          <td>${escapeHtml(it.name)}</td>
          <td class="muted">${formatMoney(it.price)}</td>
          <td style="max-width:140px">
            <input class="input" data-cart-qty value="${Number(it.qty) || 1}" type="number" min="1" step="1" data-id="${Number(it.id)}" />
          </td>
          <td><strong>${formatMoney(line)}</strong></td>
          <td>
            <button class="btn btn--small btn--danger" data-cart-remove data-id="${Number(it.id)}">Remove</button>
          </td>
        </tr>
      `;
    })
    .join('');

  container.innerHTML = `
    <table class="table">
      <thead>
        <tr>
          <th>Product</th>
          <th>Price</th>
          <th>Qty</th>
          <th>Total</th>
          <th></th>
        </tr>
      </thead>
      <tbody>${rows}</tbody>
      <tfoot>
        <tr>
          <td colspan="3"><strong>Grand total</strong></td>
          <td colspan="2"><strong>${formatMoney(total)}</strong></td>
        </tr>
      </tfoot>
    </table>
  `;

  container.querySelectorAll('[data-cart-remove]').forEach((btn) => {
    btn.addEventListener('click', () => {
      removeFromCart(btn.getAttribute('data-id'));
      renderCartTable(container);
    });
  });

  container.querySelectorAll('[data-cart-qty]').forEach((inp) => {
    inp.addEventListener('change', () => {
      setQty(inp.getAttribute('data-id'), inp.value);
      renderCartTable(container);
    });
  });

  const hidden = document.querySelector('[data-cart-json]');
  if (hidden) hidden.value = JSON.stringify(items.map((x) => ({ id: Number(x.id), qty: Number(x.qty) })));
}

function escapeHtml(s) {
  return String(s)
    .replaceAll('&', '&amp;')
    .replaceAll('<', '&lt;')
    .replaceAll('>', '&gt;')
    .replaceAll('"', '&quot;')
    .replaceAll("'", '&#039;');
}

document.addEventListener('click', (e) => {
  const t = e.target;
  if (!(t instanceof HTMLElement)) return;
  const btn = t.closest('[data-add-to-cart]');
  if (!btn) return;
  e.preventDefault();
  addToCart({
    id: btn.getAttribute('data-id'),
    name: btn.getAttribute('data-name'),
    price: btn.getAttribute('data-price'),
  });
});

document.addEventListener('DOMContentLoaded', () => {
  updateCartBadge();
  const cartMount = document.querySelector('[data-cart-mount]');
  if (cartMount) renderCartTable(cartMount);
});

window.ME_CART = { readCart, addToCart, removeFromCart, setQty, clearCart };

