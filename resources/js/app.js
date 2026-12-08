import './bootstrap';
import { initAiDrawer } from './modules/ai-drawer';
import { initBedBoard } from './modules/bed-board';
import { initDepartmentShowcase } from './modules/department-showcase';
import { initDirectoryFilter } from './modules/directory-filter';
import { initInvoiceCalc } from './modules/invoice-calc';
import { initSlotChecker } from './modules/slot-checker';

document.addEventListener('DOMContentLoaded', () => {
    initDepartmentShowcase();
    initDirectoryFilter();
    initSlotChecker();
    initBedBoard();
    initInvoiceCalc();
    initAiDrawer();

    document.querySelectorAll('[data-mc-modal-open]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const modal = document.getElementById(btn.dataset.mcModalOpen);
            if (modal) modal.classList.remove('hidden');
        });
    });

    document.querySelectorAll('[data-mc-modal-close]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const modal = document.getElementById(btn.dataset.mcModalClose);
            if (modal) modal.classList.add('hidden');
        });
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            document.querySelectorAll('[role="dialog"]').forEach((modal) => {
                modal.classList.add('hidden');
            });
        }
    });

    const animatedNodes = document.querySelectorAll('[data-mc-reveal]');
    if (animatedNodes.length && 'IntersectionObserver' in window) {
        const observer = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('mo-slide-up');
                        observer.unobserve(entry.target);
                    }
                });
            },
            { threshold: 0.15 }
        );

        animatedNodes.forEach((node) => observer.observe(node));
    }
});
