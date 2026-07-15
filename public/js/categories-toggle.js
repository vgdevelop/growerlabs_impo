document.addEventListener('DOMContentLoaded', () => {
    const categoryGrid = document.querySelector('.category-grid');

    if (!categoryGrid) {
        return;
    }

    const categorySection = categoryGrid.closest('section');
    const heading = categorySection?.querySelector('h2');

    if (!heading) {
        return;
    }

    const style = document.createElement('style');
    style.textContent = `
        .category-grid[hidden] { display: none !important; }
        .category-toggle {
            display: inline-flex;
            align-items: center;
            gap: .55rem;
            margin: 0 0 1.25rem;
            padding: .72rem 1rem;
            border: 1px solid #d7dde5;
            border-radius: .6rem;
            background: #fff;
            color: #172033;
            font: inherit;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 2px 8px rgba(18, 32, 51, .08);
        }
        .category-toggle::after { content: '▾'; transition: transform .18s ease; }
        .category-toggle[aria-expanded="true"]::after { transform: rotate(180deg); }
        .category-toggle:hover { border-color: #ff7a00; color: #d75d00; }
        .category-toggle:focus-visible { outline: 3px solid rgba(255, 122, 0, .3); outline-offset: 2px; }
    `;
    document.head.appendChild(style);

    const toggle = document.createElement('button');
    toggle.type = 'button';
    toggle.className = 'category-toggle';
    toggle.setAttribute('aria-expanded', 'false');
    toggle.textContent = 'Ver todas las categorías';

    categoryGrid.hidden = true;

    toggle.addEventListener('click', () => {
        const willOpen = categoryGrid.hidden;
        categoryGrid.hidden = !willOpen;
        toggle.setAttribute('aria-expanded', String(willOpen));
        toggle.firstChild.textContent = willOpen
            ? 'Ocultar categorías'
            : 'Ver todas las categorías';
    });

    heading.insertAdjacentElement('afterend', toggle);
});
