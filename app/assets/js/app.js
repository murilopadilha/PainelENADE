(() => {
    'use strict';

    document.querySelectorAll('[data-sidebar-toggle]').forEach((button) => {
        button.addEventListener('click', () => document.body.classList.toggle('sidebar-open'));
    });

    document.querySelectorAll('.needs-validation').forEach((form) => {
        form.addEventListener('submit', (event) => {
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
    try { series = JSON.parse(chart.dataset.series || '[]').filter((item) => item.valor !== null); } catch (_) { series = []; }
    if (!series.length) {
        chart.innerHTML = '<div class="empty-inline">Não há conceitos contínuos disponíveis para desenhar o gráfico.</div>';
        return;
    }

    const width = Math.max(680, series.length * 82);
    const height = 270;
    const margin = { top: 20, right: 25, bottom: 42, left: 48 };
    const innerWidth = width - margin.left - margin.right;
    const innerHeight = height - margin.top - margin.bottom;
    const x = (index) => margin.left + (series.length === 1 ? innerWidth / 2 : (index / (series.length - 1)) * innerWidth);
    const y = (value) => margin.top + innerHeight - (value / 5) * innerHeight;
    const escape = (value) => String(value).replace(/[&<>"']/g, (character) => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#039;'}[character]));
    const points = series.map((item, index) => `${x(index)},${y(item.valor)}`).join(' ');
    const grid = Array.from({ length: 6 }, (_, index) => {
        const currentY = y(index);
        return `<line x1="${margin.left}" y1="${currentY}" x2="${width - margin.right}" y2="${currentY}" stroke="#e2e9f0"/><text x="${margin.left - 12}" y="${currentY + 4}" text-anchor="end" fill="#738197" font-size="11">${index}</text>`;
    }).join('');
    const markers = series.map((item, index) => {
        const color = item.origem === 'OFICIAL_INEP' ? '#21875b' : '#f5b800';
        const stroke = item.origem === 'OFICIAL_INEP' ? '#176644' : '#9d7800';
        return `<g><line x1="${x(index)}" y1="${height - margin.bottom}" x2="${x(index)}" y2="${height - margin.bottom + 5}" stroke="#8793a3"/><text x="${x(index)}" y="${height - 16}" text-anchor="middle" fill="#65758a" font-size="11">${escape(item.ano)}</text><circle cx="${x(index)}" cy="${y(item.valor)}" r="6" fill="${color}" stroke="${stroke}" stroke-width="2"><title>${escape(item.ano)}: ${Number(item.valor).toFixed(4)} — ${item.origem === 'OFICIAL_INEP' ? 'Oficial Inep' : 'Simulado didático'}</title></circle><text x="${x(index)}" y="${y(item.valor) - 12}" text-anchor="middle" fill="#26384d" font-size="10" font-weight="700">${Number(item.valor).toFixed(2).replace('.', ',')}</text></g>`;
    }).join('');
    chart.innerHTML = `<svg viewBox="0 0 ${width} ${height}" role="img" aria-label="Evolução do conceito contínuo entre zero e cinco">${grid}<polyline points="${points}" fill="none" stroke="#1267b2" stroke-width="3" stroke-linejoin="round" stroke-linecap="round"/>${markers}</svg>`;
})();

