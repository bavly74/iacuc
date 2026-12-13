(function () {
    function init() {
        const form = document.querySelector('.iacuc-shell #multiStepForm');
        if (!form) return;

        const panels = Array.from(form.querySelectorAll('.form-step'));
        const review = panels[10];
        const list = document.getElementById('iacuc-review-sections');
        const confirm = document.getElementById('iacuc-confirm');
        const submitBtn = review ? review.querySelector('button[type="submit"]') : null;
        const selectedFeeEl = document.getElementById('iacuc-selected-fee');
        const selectedCategoryEl = document.getElementById('iacuc-selected-category');
        if (!review || !list) return;

        const titles = Array.from(form.querySelectorAll('.step-label')).map(x => x.textContent.trim());

        function el(tag, cls, txt) {
            const n = document.createElement(tag);
            if (cls) n.className = cls;
            if (txt !== undefined) n.textContent = txt;
            return n;
        }

        function label(input) {
            const associated = input.labels && input.labels[0];
            if (associated) return associated.textContent.trim();
            const group = input.closest('.form-group,.form-groub');
            const l = group && group.querySelector('label');
            return l ? l.textContent.trim() : input.name;
        }

        function syncPaymentState() {
            const checkedPayment = review.querySelector('input[name="amount"]:checked');
            if (selectedFeeEl) {
                selectedFeeEl.textContent = checkedPayment
                    ? (checkedPayment.dataset.priceLabel || `${checkedPayment.value} EGP`)
                    : 'Not selected';
            }
            if (selectedCategoryEl) {
                selectedCategoryEl.textContent = checkedPayment
                    ? (checkedPayment.dataset.label || checkedPayment.value)
                    : 'Please choose a fee category above';
            }
            if (submitBtn) {
                const isConfirmed = !confirm || confirm.checked;
                submitBtn.disabled = !(checkedPayment && isConfirmed);
            }
        }

        function render() {
            list.replaceChildren();
            if (confirm) confirm.checked = false;

            panels.slice(0, 10).forEach((panel, i) => {
                const card = el('details', 'iacuc-review-card');
                card.open = i === 0;
                const summary = el('summary', '', `${i + 1}. ${titles[i]}`);
                card.append(summary);

                const edit = el('button', 'btn btn-secondary', 'Edit section');
                edit.type = 'button';
                edit.addEventListener('click', () => {
                    for (let n = 10; n > i; n--) {
                        const active = panels.find(p => p.classList.contains('active'));
                        const prev = active && active.querySelector('.prev-step');
                        if (prev) prev.click();
                    }
                    const active = panels[i];
                    const target = active.querySelector('input:not([type=hidden]),select,textarea');
                    if (target) target.focus();
                });
                card.append(edit);

                const grid = el('dl', 'iacuc-review-grid');
                const groups = new Map();

                panel.querySelectorAll('input,select,textarea').forEach(input => {
                    if (!input.name || input.disabled || input.type === 'hidden' || input.closest('.d-none,[hidden]')) return;
                    if (['radio', 'checkbox'].includes(input.type) && !input.checked) return;

                    let value = input.value;
                    let title = label(input);

                    if (input.type === 'file') {
                        value = Array.from(input.files).map(f => f.name).join(', ');
                    }
                    if (input.tagName === 'SELECT') {
                        value = input.value ? Array.from(input.selectedOptions).map(o => o.textContent.trim()).join(', ') : '';
                    }
                    if (input.type === 'radio' || input.type === 'checkbox') {
                        const group = input.closest('.form-group,.form-groub');
                        const question = group && group.querySelector('label');
                        const option = input.labels && input.labels[0];
                        const row = input.closest('tr');
                        if (row) {
                            title = 'Selected procedures';
                            value = row.cells[1].textContent.trim();
                        } else if (input.name === 'pain_category') {
                            title = 'Pain Category';
                            value = option ? (option.querySelector('strong')?.textContent || option.textContent.trim()) : value;
                        } else {
                            title = question ? question.textContent.trim() : input.name;
                            value = option ? option.textContent.trim() : value;
                        }
                    }

                    const match = input.name.match(/^(supervisors|hazardous_chemicals)\[(\d+)\]/);
                    if (match) {
                        title = `${match[1] === 'supervisors' ? 'Supervisor' : 'Chemical'} ${Number(match[2]) + 1} · ${title}`;
                    }

                    const key = input.name + '|' + title;
                    if (!groups.has(key)) groups.set(key, { title, values: [] });
                    groups.get(key).values.push(value || 'Not provided');
                });

                groups.forEach(({ title, values }) => {
                    const item = el('div', 'iacuc-review-value');
                    item.append(el('dt', '', title), el('dd', '', values.join(', ')));
                    grid.append(item);
                });

                card.append(grid);
                list.append(card);
            });

            syncPaymentState();
        }

        form.querySelectorAll('.iacuc-upload').forEach(input => {
            input.addEventListener('change', () => {
                const fileList = input.parentElement.querySelector('.iacuc-file-list');
                if (!fileList) return;
                fileList.replaceChildren();
                Array.from(input.files).forEach(file => {
                    fileList.append(el('div', 'iacuc-file-name', `${file.name} · ${Math.ceil(file.size / 1024)} KB`));
                });
            });
        });

        review.querySelectorAll('input[name="amount"]').forEach(radio => {
            radio.addEventListener('change', syncPaymentState);
        });
        if (confirm) {
            confirm.addEventListener('change', syncPaymentState);
        }

        let wasActive = false;
        const sync = () => {
            const active = review.classList.contains('active');
            if (active && !wasActive) {
                render();
                const heading = review.querySelector('h2');
                if (heading) heading.focus();
            }
            wasActive = active;
        };

        new MutationObserver(sync).observe(review, { attributes: true, attributeFilter: ['class'] });
        sync();
        syncPaymentState();

        form.addEventListener('submit', e => {
            const checkedPayment = review.querySelector('input[name="amount"]:checked');
            const isConfirmed = !confirm || confirm.checked;
            if (!checkedPayment || !isConfirmed || form.getAttribute('action') === '#') {
                e.preventDefault();
            }
        }, true);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();
