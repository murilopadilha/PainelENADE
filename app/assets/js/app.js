(() => {
    'use strict';

    const menuButton = document.querySelector('[data-sidebar-toggle]');
    const sidebar = document.getElementById('sidebar');
    const mobileMenu = window.matchMedia('(max-width: 900px)');
    const setMenuOpen = (open) => {
        const showMobileMenu = mobileMenu.matches && open;
        const sidebarVisible = !mobileMenu.matches || showMobileMenu;
        document.body.classList.toggle('sidebar-open', showMobileMenu);
        sidebar.inert = !sidebarVisible;
        menuButton.setAttribute('aria-expanded', String(sidebarVisible));
        menuButton.setAttribute('aria-label', showMobileMenu ? 'Fechar menu' : 'Abrir menu');
    };
    const closeMenu = () => {
        menuButton.focus();
        setMenuOpen(false);
    };
    menuButton.addEventListener('click', () => {
        if (document.body.classList.contains('sidebar-open')) {
            closeMenu();
        } else {
            setMenuOpen(true);
            sidebar.querySelector('nav a').focus();
        }
    });
    document.querySelector('.sidebar-backdrop').addEventListener('click', closeMenu);
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && document.body.classList.contains('sidebar-open')) {
            closeMenu();
        }
    });
    mobileMenu.addEventListener('change', () => {
        if (mobileMenu.matches && sidebar.contains(document.activeElement)) {
            menuButton.focus();
        }
        setMenuOpen(false);
    });
    setMenuOpen(false);

    document.querySelectorAll('.needs-validation').forEach((form) => {
        const validateLengths = [...form.querySelectorAll('[data-max-length]')].map((field) => {
            const feedback = document.getElementById(field.id + '-erro');
            const limit = Number(field.dataset.maxLength);
            const countBytes = field.dataset.lengthUnit === 'bytes';
            const validateLength = () => {
                // Match PHP trim and the line endings submitted by a textarea.
                const value = field.value.replace(/^[\0\t\n\v\r ]+|[\0\t\n\v\r ]+$/g, '');
                const size = countBytes
                    ? new TextEncoder().encode(value.replace(/\n/g, '\r\n')).length
                    : [...value].length;
                const limitText = limit.toLocaleString('pt-BR');
                const message = size > limit ? `Informe até ${limitText} ${countBytes ? 'bytes' : 'caracteres'}.` : '';
                field.setCustomValidity(value === '' ? 'Preencha este campo.' : message);
                if (!field.classList.contains('is-invalid')) {
                    feedback.textContent = field.validationMessage;
                }
            };
            field.addEventListener('input', () => {
                field.classList.remove('is-invalid');
                validateLength();
            });
            return validateLength;
        });
        form.addEventListener('submit', (event) => {
            validateLengths.forEach((validateLength) => validateLength());
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }
            form.classList.add('was-validated');
        });
    });

    document.querySelectorAll('[data-confirm-delete]').forEach((form) => {
        form.addEventListener('submit', (event) => {
            if (!window.confirm('Tem certeza que deseja excluir esta ação? O anexo associado também será removido.')) {
                event.preventDefault();
            }
        });
    });

    const chart = document.getElementById('historyChart');
    if (!chart) return;
    let series = [];
    try { series = JSON.parse(chart.dataset.series || '[]'); } catch (_) { series = []; }
    if (!series.some((item) => item.valor !== null)) {
        chart.innerHTML = '<div class="empty-inline">Não há conceitos contínuos disponíveis para desenhar o gráfico.</div>';
        return;
    }

    const width = Math.max(680, series.length * 82);
    const height = 270;
    const margin = { top: 20, right: 25, bottom: 42, left: 48 };
    const innerWidth = width - margin.left - margin.right;
    const innerHeight = height - margin.top - margin.bottom;
    const firstYear = series[0].ano;
    const lastYear = series[series.length - 1].ano;
    const x = (year) => margin.left + (firstYear === lastYear ? innerWidth / 2 : (year - firstYear) / (lastYear - firstYear) * innerWidth);
    const y = (value) => margin.top + innerHeight - (value / 5) * innerHeight;
    const escape = (value) => String(value).replace(/[&<>"']/g, (character) => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#039;'}[character]));
    const segments = series.slice(1).map((item, index) => {
        const previous = series[index];
        if (previous.valor === null || item.valor === null) return '';
        const simulated = previous.origem !== 'OFICIAL_INEP' || item.origem !== 'OFICIAL_INEP';
        return `<line x1="${x(previous.ano)}" y1="${y(previous.valor)}" x2="${x(item.ano)}" y2="${y(item.valor)}" stroke="${simulated ? '#946900' : '#1267b2'}" stroke-width="3"${simulated ? ' stroke-dasharray="7 5"' : ''}/>`;
    }).join('');
    const grid = Array.from({ length: 6 }, (_, index) => {
        const currentY = y(index);
        return `<line x1="${margin.left}" y1="${currentY}" x2="${width - margin.right}" y2="${currentY}" stroke="#e2e9f0"/><text x="${margin.left - 12}" y="${currentY + 4}" text-anchor="end" fill="#738197" font-size="11">${index}</text>`;
    }).join('');
    const markers = series.map((item) => {
        const px = x(item.ano);
        const axisTick = `<line x1="${px}" y1="${height - margin.bottom}" x2="${px}" y2="${height - margin.bottom + 5}" stroke="#8793a3"/><text x="${px}" y="${height - 16}" text-anchor="middle" fill="#65758a" font-size="11">${escape(item.ano)}</text>`;
        if (item.valor === null) return axisTick;
        const py = y(item.valor);
        const official = item.origem === 'OFICIAL_INEP';
        const title = `<title>${escape(item.ano)} · ${Number(item.valor).toFixed(4).replace('.', ',')} · ${official ? 'Oficial Inep' : 'Simulado didático'}</title>`;
        const point = official
            ? `<circle cx="${px}" cy="${py}" r="6" fill="#21875b" stroke="#176644" stroke-width="2">${title}</circle>`
            : `<rect x="${px - 4}" y="${py - 4}" width="8" height="8" transform="rotate(45 ${px} ${py})" fill="#f5b800" stroke="#946900" stroke-width="2">${title}</rect>`;
        return `<g>${axisTick}${point}<text x="${px}" y="${py - 12}" text-anchor="middle" fill="#26384d" font-size="10" font-weight="700">${Number(item.valor).toFixed(2).replace('.', ',')}</text></g>`;
    }).join('');
    chart.innerHTML = `<svg viewBox="0 0 ${width} ${height}" role="img" aria-label="Evolução do conceito contínuo de zero a cinco" aria-describedby="chart-legend">${grid}${segments}${markers}</svg>`;
})();

