export function initDepartmentShowcase() {
    const root = document.querySelector('[data-department-showcase]');
    if (!root) return;

    const cards = root.querySelectorAll('[data-dept-card]');
    const previewImg = document.getElementById('dept-showcase-image');
    const previewTitle = document.getElementById('dept-showcase-title');
    const previewDesc = document.getElementById('dept-showcase-desc');
    const previewLink = document.getElementById('dept-showcase-link');

    const activateCard = (card) => {
        cards.forEach((btn) => {
            btn.classList.remove('bg-mc-surface-lavender');
            btn.classList.add('bg-mc-white');
        });

        card.classList.remove('bg-mc-white');
        card.classList.add('bg-mc-surface-lavender');

        if (previewImg) {
            previewImg.style.opacity = '0.35';
            previewImg.style.transform = 'scale(0.95)';
            window.setTimeout(() => {
                previewImg.src = card.dataset.deptImg || previewImg.src;
                previewImg.alt = `${card.dataset.deptName || 'Department'} 3D anatomical illustration`;
                previewImg.style.opacity = '1';
                previewImg.style.transform = 'scale(1)';
            }, 140);
        }

        if (previewTitle) previewTitle.textContent = card.dataset.deptName || '';
        if (previewDesc) previewDesc.textContent = card.dataset.deptDesc || '';
        if (previewLink && card.dataset.deptUrl) previewLink.href = card.dataset.deptUrl;
    };

    cards.forEach((card) => {
        card.addEventListener('mouseenter', () => activateCard(card));
        card.addEventListener('focus', () => activateCard(card));
        card.addEventListener('click', () => activateCard(card));
    });
}
