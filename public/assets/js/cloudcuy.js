window.addEventListener('pageshow', (event) => {
    if (event.persisted) {
        document.documentElement.style.visibility = 'hidden';
        window.location.reload();
    }
});

document.addEventListener('DOMContentLoaded', () => {
    const sidebar = document.getElementById('panel-sidebar');
    const toggleBtn = document.getElementById('sidebar-toggle');
    if (sidebar && toggleBtn) {
        const menu = (open) => {
            sidebar.classList.toggle('open', open);
            toggleBtn.setAttribute('aria-expanded', String(open));
            (open ? sidebar.querySelector('a') : toggleBtn).focus();
        };
        toggleBtn.addEventListener('click', () => menu(true));
        document
            .querySelector('.dismiss')
            .addEventListener('click', () => menu(false));
        document.addEventListener('keydown', (event) => {
            if (event.key !== 'Escape') return;
            const modal = document.querySelector('.cc-modal-backdrop.open');
            if (modal) modal.classList.remove('open');
            else if (sidebar.classList.contains('open')) menu(false);
        });
    }

    document.querySelectorAll('[data-modal-open]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const target = document.getElementById(
                btn.getAttribute('data-modal-open'),
            );
            if (target) target.classList.add('open');
        });
    });

    document.querySelectorAll('[data-modal-close]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const modal = btn.closest('.cc-modal-backdrop');
            if (modal) modal.classList.remove('open');
        });
    });

    document.querySelectorAll('.cc-modal-backdrop').forEach((backdrop) => {
        backdrop.addEventListener('click', (e) => {
            if (e.target === backdrop) backdrop.classList.remove('open');
        });
    });

    document.querySelectorAll('[data-copy]').forEach((btn) => {
        btn.addEventListener('click', async () => {
            const text = btn.getAttribute('data-copy');
            if (!text) return;
            try {
                await navigator.clipboard.writeText(text);
                const orig = btn.textContent;
                btn.textContent = 'Tersalin!';
                setTimeout(() => {
                    btn.textContent = orig;
                }, 1500);
            } catch (_) {}
        });
    });

    const toast = document.getElementById('cc-toast');
    if (toast) {
        setTimeout(() => {
            toast.style.display = 'none';
        }, 4500);
    }
});

const checkout = document.querySelector('.checkout');
if (checkout) {
    const refreshSummary = () => {
        const months = checkout.elements.duration_months.value;
        document.querySelector('#months').textContent = months;
        const total = months * Number(checkout.dataset.price);
        checkout.querySelectorAll('[data-total]').forEach((node) => {
            node.textContent = 'Rp' + total.toLocaleString('id-ID');
        });
        if (checkout.elements.domain_mode) {
            const custom =
                checkout.elements.domain_mode.value === 'custom_domain';
            document.querySelector('#suffix').hidden = custom;
            document.querySelector('#domain-label').textContent = custom
                ? 'Nama domain'
                : 'Nama subdomain';
            checkout.elements.target_domain.placeholder = custom
                ? 'contoh.id'
                : 'namakamu';
        }
    };
    checkout.addEventListener('change', refreshSummary);
    refreshSummary();
}

const domainInput = document.querySelector(
    'input[name="domain_input"][type="text"]',
);
if (domainInput) {
    const form = domainInput.form;
    const preview = form.querySelector('.domain-preview');
    const suffix = preview.dataset.suffix;
    const updateDomain = () => {
        const custom = form.elements.domain_mode.value === 'custom_domain';
        preview.hidden = custom;
        preview.textContent =
            'Jadinya ' + (domainInput.value || 'namakamu') + suffix;
        domainInput.previousElementSibling.textContent = custom
            ? 'Nama domain'
            : 'Nama subdomain';
        domainInput.placeholder = custom ? 'contoh.id' : 'namakamu';
    };
    form.addEventListener('input', updateDomain);
    updateDomain();
}

// Use the column titles as labels when rows stack on compact screens.
document
    .querySelectorAll('.panel-content .cc-table-wrap table')
    .forEach((table) => {
        const headings = Array.from(
            table.querySelectorAll('thead th'),
            (cell) => cell.textContent.trim(),
        );
        table.querySelectorAll('tbody tr').forEach((row) => {
            Array.from(row.cells).forEach((cell, index) => {
                if (cell.colSpan === 1 && headings[index])
                    cell.dataset.label = headings[index];
            });
        });
        table.classList.add('responsive-table');
    });
