(() => {
    const menuData = document.getElementById('picker-menu-data');
    const categorySelect = document.getElementById('picker-category');
    const budgetSelect = document.getElementById('picker-budget');
    const spinButton = document.getElementById('picker-spin');
    const card = document.getElementById('picker-food-card');
    const image = document.getElementById('picker-food-image');
    const name = document.getElementById('picker-food-name');
    const price = document.getElementById('picker-food-price');
    const message = document.getElementById('picker-result-message');
    const orderLink = document.getElementById('picker-order-link');

    if (
        !(menuData instanceof HTMLScriptElement)
        || !(categorySelect instanceof HTMLSelectElement)
        || !(budgetSelect instanceof HTMLSelectElement)
        || !(spinButton instanceof HTMLButtonElement)
        || !(card instanceof HTMLElement)
        || !(image instanceof HTMLImageElement)
        || !(name instanceof HTMLElement)
        || !(price instanceof HTMLElement)
        || !(message instanceof HTMLElement)
        || !(orderLink instanceof HTMLAnchorElement)
    ) {
        return;
    }

    const menus = JSON.parse(menuData.textContent || '[]');
    if (!Array.isArray(menus) || menus.length === 0) {
        spinButton.disabled = true;
        message.textContent = 'Belum ada menu yang bisa dipilih.';
        return;
    }

    const filteredMenus = () => menus.filter((menu) => {
        if (categorySelect.value !== '' && menu.category !== categorySelect.value) {
            return false;
        }

        if (budgetSelect.value === 'under-20' && menu.price_amount >= 20000) {
            return false;
        }
        if (budgetSelect.value === '20-to-30' && (menu.price_amount < 20000 || menu.price_amount > 30000)) {
            return false;
        }
        if (budgetSelect.value === 'over-30' && menu.price_amount <= 30000) {
            return false;
        }

        return true;
    });

    const showMenu = (menu) => {
        image.src = `../assets/image/${menu.image}`;
        image.alt = menu.name;
        name.textContent = menu.name;
        price.textContent = menu.price;
        orderLink.href = `search/search-menu.php?q=${encodeURIComponent(menu.name)}`;
        message.textContent = `Pilihanmu: ${menu.name}`;
        card.classList.remove('spinning');
    };

    spinButton.addEventListener('click', () => {
        const options = filteredMenus();
        if (options.length === 0) {
            message.textContent = 'Tidak ada menu yang cocok. Coba ubah kategori atau budget.';
            return;
        }

        spinButton.disabled = true;
        message.textContent = 'Sedang mengacak pilihan...';
        card.classList.add('spinning');

        window.setTimeout(() => {
            const selectedMenu = options[Math.floor(Math.random() * options.length)];
            showMenu(selectedMenu);
            spinButton.disabled = false;
        }, 650);
    });

    categorySelect.addEventListener('change', () => {
        if (filteredMenus().length === 0) {
            message.textContent = 'Tidak ada menu untuk pilihan kategori dan budget ini.';
        } else {
            message.textContent = '';
        }
    });
    budgetSelect.addEventListener('change', () => {
        if (filteredMenus().length === 0) {
            message.textContent = 'Tidak ada menu untuk pilihan kategori dan budget ini.';
        } else {
            message.textContent = '';
        }
    });
})();
