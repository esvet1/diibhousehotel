'use strict';

(() => {
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    /* Menü */
    const toggle = document.querySelector('[data-menu-toggle]');
    const menu = document.getElementById('site-menu');
    if (toggle && menu) {
        const setOpen = (open) => {
            toggle.setAttribute('aria-expanded', String(open));
            menu.classList.toggle('is-open', open);
        };
        toggle.addEventListener('click', () => setOpen(toggle.getAttribute('aria-expanded') !== 'true'));
        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && menu.classList.contains('is-open')) {
                setOpen(false);
                toggle.focus();
            }
        });
    }

    /* Kişi sayısına göre oda süzgeci. Kapasitesi bilinmeyen oda yalnız "Tüm odalar"da görünür. */
    document.querySelectorAll('[data-room-list]').forEach((list) => {
        const buttons = list.querySelectorAll('[data-guests]');
        const rows = list.querySelectorAll('.room-row');
        const empty = list.querySelector('.room-empty');
        buttons.forEach((button) => button.addEventListener('click', () => {
            const guests = Number(button.dataset.guests);
            buttons.forEach((other) => other.setAttribute('aria-pressed', String(other === button)));
            let shown = 0;
            rows.forEach((row) => {
                const capacity = Number(row.dataset.capacity);
                const visible = guests === 0 || capacity >= guests;
                row.hidden = !visible;
                shown += visible ? 1 : 0;
            });
            if (empty) empty.hidden = shown > 0;
            list.dataset.guests = String(guests);
        }));
    });

    /* Galeri: telefonun kendi yana kaydırması, düğmeler ve ok tuşları */
    document.querySelectorAll('[data-gallery]').forEach((gallery) => {
        const track = gallery.querySelector('.gallery-track');
        const slides = track ? track.children : [];
        const current = gallery.querySelector('[data-gallery-current]');
        if (!track || slides.length < 2) return;
        const index = () => Math.round(track.scrollLeft / track.clientWidth);
        const go = (to) => {
            const target = (to + slides.length) % slides.length;
            track.scrollTo({ left: target * track.clientWidth, behavior: reduceMotion ? 'auto' : 'smooth' });
        };
        gallery.querySelector('.gallery-prev').addEventListener('click', () => go(index() - 1));
        gallery.querySelector('.gallery-next').addEventListener('click', () => go(index() + 1));
        track.addEventListener('keydown', (event) => {
            if (event.key === 'ArrowLeft') { event.preventDefault(); go(index() - 1); }
            if (event.key === 'ArrowRight') { event.preventDefault(); go(index() + 1); }
        });
        track.addEventListener('scroll', () => {
            if (current) current.textContent = String(index() + 1);
        }, { passive: true });
    });

    /* Rezervasyon talebi: tarih, kişi ve adla hazır WhatsApp mesajı */
    const dialog = document.getElementById('diib-booking');
    if (dialog && typeof dialog.showModal === 'function') {
        const form = dialog.querySelector('form');
        const field = (name) => form.elements.namedItem(name);
        const error = dialog.querySelector('[data-booking-error]');
        const pad = (n) => String(n).padStart(2, '0');
        const iso = (date) => `${date.getFullYear()}-${pad(date.getMonth() + 1)}-${pad(date.getDate())}`;
        const human = (value) => value.split('-').reverse().join('.');
        const nights = (a, b) => Math.round((Date.parse(b) - Date.parse(a)) / 86400000);

        const today = iso(new Date());
        field('in').min = today;
        field('out').min = today;
        field('in').addEventListener('change', () => {
            if (!field('in').value) return;
            const next = new Date(`${field('in').value}T12:00:00`);
            next.setDate(next.getDate() + 1);
            field('out').min = iso(next);
            if (!field('out').value || field('out').value <= field('in').value) field('out').value = iso(next);
        });
        form.addEventListener('input', () => { error.textContent = ''; });

        document.addEventListener('click', (event) => {
            const trigger = event.target.closest('[data-booking]');
            if (!trigger) return;
            event.preventDefault();
            const room = trigger.dataset.room;
            if (room !== undefined) field('room').value = room;
            else if (!field('room').value) field('room').value = '';
            const list = document.querySelector('[data-room-list][data-guests]');
            const guests = list ? Number(list.dataset.guests) : 0;
            if (guests) field('adults').value = String(Math.min(guests, 10));
            error.textContent = '';
            dialog.showModal();
        });
        dialog.querySelector('[data-booking-close]').addEventListener('click', () => dialog.close());
        dialog.addEventListener('click', (event) => {
            if (event.target === dialog) dialog.close();
        });

        form.addEventListener('submit', (event) => {
            event.preventDefault();
            const arrival = field('in').value;
            const departure = field('out').value;
            const name = field('name').value.trim();
            const adults = Number(field('adults').value);
            const children = Number(field('children').value);
            const option = field('room').selectedOptions[0];
            const capacity = Number(option.dataset.capacity);
            let problem = '';
            if (!arrival || !departure) problem = 'Giriş ve çıkış tarihini seçin.';
            else if (arrival < today) problem = 'Giriş tarihi bugünden önce olamaz.';
            else if (departure <= arrival) problem = 'Çıkış tarihi girişten sonra olmalı.';
            else if (capacity && adults + children > capacity) problem = `Bu oda en fazla ${capacity} kişilik. Daha büyük bir oda ya da "Fark etmez" seçin.`;
            else if (!name) problem = 'Adınızı ve soyadınızı yazın.';
            if (problem) {
                error.textContent = problem;
                return;
            }
            const lines = [
                'Merhaba Diib House, rezervasyon talebim:',
                `Oda: ${field('room').value ? option.textContent.trim() : 'Fark etmez'}`,
                `Giriş: ${human(arrival)}`,
                `Çıkış: ${human(departure)} (${nights(arrival, departure)} gece)`,
                `Yetişkin: ${adults}`,
                `Çocuk: ${children}`,
                `Ad soyad: ${name}`,
                'Müsaitlik ve fiyat bilgisi rica ederim.',
            ];
            const url = `https://wa.me/${dialog.dataset.whatsapp}?text=${encodeURIComponent(lines.join('\n'))}`;
            dialog.close();
            // 'noopener' özelliği window.open'ın her zaman null dönmesine yol açar; bu yüzden ayrıca ayarlanır.
            const opened = window.open(url, '_blank');
            if (opened) opened.opener = null;
            else window.location.href = url;
        });
    }

    /* Ana sayfa girişi: tek ve kısa bir GSAP hareketi; hareket azaltma tercihinde hiç çalışmaz. */
    const intro = document.querySelector('[data-intro]');
    if (intro && window.gsap) {
        const mm = window.gsap.matchMedia();
        mm.add('(prefers-reduced-motion: no-preference)', () => {
            window.gsap.from(intro.children, {
                y: 14,
                autoAlpha: 0,
                duration: 0.6,
                ease: 'power2.out',
                stagger: 0.08,
                clearProps: 'transform,visibility,opacity',
            });
        });
    }
})();
