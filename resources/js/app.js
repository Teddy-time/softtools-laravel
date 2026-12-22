import { createIcons, icons } from 'lucide';
import 'preline';
import Gumshoe from 'gumshoejs';
import SmoothScroll from 'smooth-scroll';

createIcons({ icons });

// Sticky navbar on scroll
const navbar = document.getElementById('navbar');
if (navbar) {
    const updateSticky = () => {
        const scrolled = document.body.scrollTop >= 50 || document.documentElement.scrollTop >= 50;
        navbar.classList.toggle('is-sticky', scrolled);
    };
    window.addEventListener('scroll', updateSticky, { passive: true });
    updateSticky();
}

// Scrollspy & smooth anchor scrolling
try {
    new Gumshoe('#navbar-navlist a', { offset: 80 });
} catch {}

try {
    new SmoothScroll('#navbar-navlist a', { speed: 600, offset: 80 });
} catch {}

// Mobile menu collapse via [data-collapse]
const toggleCollapse = (elementId, show = true) => {
    const el = document.getElementById(elementId);
    if (el) {
        el.classList.toggle('hidden', !show);
    }
};

window.toggleCollapse = toggleCollapse;

document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('[data-collapse]').forEach((trigger) => {
        const targetId = trigger.getAttribute('data-collapse');
        trigger.addEventListener('click', () => {
            const target = document.getElementById(targetId);
            if (target) {
                toggleCollapse(targetId, target.classList.contains('hidden'));
            }
        });
    });

    // Back-to-top button
    const backToTop = document.getElementById('back-to-top');
    if (backToTop) {
        window.addEventListener(
            'scroll',
            () => {
                const visible = document.body.scrollTop > 500 || document.documentElement.scrollTop > 500;
                backToTop.style.display = visible ? 'inline-flex' : 'none';
            },
            { passive: true }
        );
        backToTop.addEventListener('click', () => {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }

    // Minimal accordion support for [data-accordion]
    document.querySelectorAll('[data-accordion]').forEach((group) => {
        const alwaysOpen = group.getAttribute('data-accordion') === 'open';
        const triggers = Array.from(group.querySelectorAll('[data-accordion-target]'));

        triggers.forEach((trigger) => {
            trigger.addEventListener('click', () => {
                const target = document.querySelector(trigger.getAttribute('data-accordion-target'));
                if (!target) return;

                const isOpen = trigger.getAttribute('aria-expanded') === 'true';

                if (!alwaysOpen) {
                    triggers.forEach((other) => {
                        if (other === trigger) return;
                        const otherTarget = document.querySelector(other.getAttribute('data-accordion-target'));
                        other.setAttribute('aria-expanded', 'false');
                        otherTarget?.classList.add('hidden');
                        other.querySelector('[data-accordion-icon]')?.classList.remove('rotate-180');
                    });
                }

                trigger.setAttribute('aria-expanded', String(!isOpen));
                target.classList.toggle('hidden', isOpen);
                trigger.querySelector('[data-accordion-icon]')?.classList.toggle('rotate-180', !isOpen);
            });
        });
    });
});
