'use strict';

/*
 * Cart of the site, used by the reservation page and the cart page.
 * It is kept in localStorage, so it survives a reload and a change of page.
 */
document.addEventListener('DOMContentLoaded', () => {
	const STORAGE_KEY = 'coffeeShopCart';


	// =========================================
	// 1. Cart storage
	// =========================================

	const loadCart = () => {
		try {
			return JSON.parse(localStorage.getItem(STORAGE_KEY)) || [];
		} catch (error) {
			return [];
		}
	};

	const saveCart = () => {
		try {
			localStorage.setItem(STORAGE_KEY, JSON.stringify(cart));
		} catch (error) {
			// The cart still works for this visit, it just will not survive a reload
		}
	};

	// Each item in the cart looks like { id, name, price, image, quantity }
	let cart = loadCart();

	// The order was processed (success page), so the cart is emptied
	if (document.getElementById('order-success')) {
		cart = [];
		saveCart();
		return;
	}


	// =========================================
	// 2. Cart list (reservation panel and cart page)
	// =========================================

	const cartList = document.getElementById('cart-list');
	if (!cartList) {
		return;
	}

	const cartEmpty = document.getElementById('cart-empty');
	const cartCount = document.getElementById('cart-count');
	const cartItemsCount = document.getElementById('cart-items-count');
	const cartTotal = document.getElementById('cart-total');
	const checkoutForm = document.getElementById('checkout-form');

	const createActionButton = (action, id, text, label) => {
		const button = document.createElement('button');
		button.type = 'button';
		button.dataset.action = action;
		button.dataset.id = id;
		button.textContent = text;
		button.setAttribute('aria-label', label);
		return button;
	};

	// Builds one <li> of the cart list (textContent keeps item names from injecting HTML)
	const createCartItem = (item) => {
		const image = document.createElement('img');
		image.src = item.image;
		image.alt = item.name;
		image.width = 70;
		image.height = 47;

		const name = document.createElement('strong');
		name.textContent = item.name;
		const price = document.createElement('span');
		price.textContent = '$' + item.price;
		const details = document.createElement('div');
		details.className = 'cart-item-details';
		details.append(name, price);

		const quantityText = document.createElement('span');
		quantityText.textContent = item.quantity;
		const quantity = document.createElement('div');
		quantity.className = 'cart-item-quantity';
		quantity.append(
			createActionButton('decrease', item.id, '-', 'Decrease quantity of ' + item.name),
			quantityText,
			createActionButton('increase', item.id, '+', 'Increase quantity of ' + item.name)
		);

		const remove = createActionButton('remove', item.id, 'Remove', 'Remove ' + item.name + ' from the cart');
		remove.classList.add('cart-item-remove');

		const li = document.createElement('li');
		li.className = 'cart-item';
		li.append(image, details, quantity, remove);
		return li;
	};

	// Redraws the whole cart: list, item count, total price and the badge of the Cart button
	const renderCart = () => {
		const totalItems = cart.reduce((sum, item) => sum + item.quantity, 0);
		const totalPrice = cart.reduce((sum, item) => sum + item.price * item.quantity, 0);

		cartList.replaceChildren(...cart.map(createCartItem));
		cartEmpty.hidden = cart.length > 0;
		cartItemsCount.textContent = totalItems + (totalItems === 1 ? ' item' : ' items');
		cartTotal.textContent = totalPrice;

		// Only on the reservation page
		if (cartCount) {
			cartCount.textContent = totalItems;
		}

		// Only on the cart page, there is nothing to order with an empty cart
		if (checkoutForm) {
			checkoutForm.hidden = cart.length === 0;
		}
	};

	const updateCart = () => {
		saveCart();
		renderCart();
	};

	// One listener for the +, - and Remove buttons of all the cart items
	cartList.addEventListener('click', (event) => {
		const button = event.target.closest('button[data-action]');
		const item = button && cart.find((cartItem) => cartItem.id === button.dataset.id);
		if (!item) {
			return;
		}

		if (button.dataset.action === 'increase') {
			item.quantity += 1;
		} else if (button.dataset.action === 'decrease' && item.quantity > 1) {
			item.quantity -= 1;
		} else if (button.dataset.action === 'remove') {
			cart = cart.filter((cartItem) => cartItem !== item);
		}
		updateCart();
	});


	// =========================================
	// 3. Adding items (reservation page)
	// =========================================

	// Puts the product of a table row in the cart (quantity + 1 if it is already there)
	const addItem = (row) => {
		const existing = cart.find((item) => item.id === row.dataset.id);

		if (existing) {
			existing.quantity += 1;
			return;
		}

		cart.push({
			id: row.dataset.id,
			name: row.dataset.name,
			price: Number(row.dataset.price),
			image: row.querySelector('img').src,
			quantity: 1
		});
	};

	// Add to Cart: the button of a row adds that product and says so for a moment
	document.addEventListener('click', (event) => {
		const button = event.target.closest('.add-to-cart');
		if (!button) {
			return;
		}

		addItem(button.closest('tr'));
		updateCart();

		const label = button.textContent;
		button.textContent = 'Added!';
		setTimeout(() => {
			button.textContent = label;
		}, 1000);
	});

	// Reserve: every ticked row goes into the cart and the cart panel opens
	const reserveButton = document.getElementById('reserve-button');
	if (reserveButton) {
		const reserveMessage = document.getElementById('reserve-message');
		const cartCollapse = bootstrap.Collapse.getOrCreateInstance(document.getElementById('cart'), { toggle: false });

		reserveButton.addEventListener('click', () => {
			const tickedBoxes = document.querySelectorAll('.item-checkbox:checked');

			if (tickedBoxes.length === 0) {
				reserveMessage.textContent = 'Please tick at least one item first.';
				return;
			}
			reserveMessage.textContent = '';

			tickedBoxes.forEach((checkbox) => {
				addItem(checkbox.closest('tr'));
				checkbox.checked = false;
			});

			updateCart();
			cartCollapse.show();
		});
	}


	// =========================================
	// 4. Checkout form (cart page)
	// =========================================

	if (checkoutForm) {
		const itemsInput = document.getElementById('cart-items-input');

		// Only the id and quantity are sent, the server takes the prices from the database
		checkoutForm.addEventListener('submit', () => {
			itemsInput.value = JSON.stringify(cart.map(({ id, quantity }) => ({ id, quantity })));
		});
	}

	renderCart();
});
