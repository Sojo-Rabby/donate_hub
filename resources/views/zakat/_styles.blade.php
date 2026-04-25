<style>
    .zakat-shell { display:flex; flex-direction:column; gap:1.25rem; }
    .zakat-grid { display:grid; grid-template-columns:repeat(12,minmax(0,1fr)); gap:1rem; }
    .zakat-stat { grid-column:span 3; border:1px solid var(--border); border-radius:18px; padding:1.25rem; background:linear-gradient(135deg,var(--card),color-mix(in srgb,var(--card) 70%,var(--muted) 30%)); box-shadow:var(--card-shadow); }
    .zakat-stat-label { color:var(--muted-foreground); font-size:.84rem; font-weight:700; text-transform:uppercase; letter-spacing:.06em; }
    .zakat-stat-value { margin-top:.45rem; font-size:1.8rem; font-weight:800; letter-spacing:-.04em; color:var(--foreground); }
    .zakat-actions { display:flex; gap:.5rem; justify-content:flex-end; flex-wrap:wrap; }
    .zakat-admin-actions { gap:.5rem; }
    .zakat-admin-btn { min-width:42px; min-height:42px; padding:.65rem; border-radius:10px; }
    .zakat-admin-btn svg { width:20px; height:20px; }
    .zakat-action-success { background-color:color-mix(in srgb,var(--success),transparent 88%); color:var(--success); }
    .zakat-action-success:hover { background-color:color-mix(in srgb,var(--success),transparent 78%); color:var(--success); }
    .zakat-action-warning { background-color:color-mix(in srgb,var(--warning),transparent 88%); color:#b45309; }
    .zakat-action-warning:hover { background-color:color-mix(in srgb,var(--warning),transparent 78%); color:#92400e; }
    .zakat-total-row td { background-color:color-mix(in srgb,var(--primary),transparent 94%); font-weight:600; border-top:2px solid color-mix(in srgb,var(--primary),transparent 70%); }
    .zakat-status-filter { display:flex; align-items:center; gap:.75rem; flex-wrap:wrap; }
    .zakat-status-filter-label { font-size:.95rem; font-weight:600; color:var(--foreground); }
    .zakat-status-options { display:flex; gap:.75rem; flex-wrap:wrap; }
    .zakat-status-option { position:relative; display:inline-flex; align-items:center; }
    .zakat-status-option input { position:absolute; opacity:0; pointer-events:none; }
    .zakat-status-pill { display:inline-flex; align-items:center; gap:.5rem; padding:.75rem 1rem; border-radius:.75rem; border:1px solid var(--border); background:var(--background); color:var(--foreground); font-size:.95rem; font-weight:600; cursor:pointer; transition:all .15s ease; }
    .zakat-status-pill svg { width:18px; height:18px; }
    .zakat-status-pill:hover { border-color:var(--primary); }
    .zakat-status-pill.is-all { border-color:#6b7280; color:#fff; background:#6b7280; }
    .zakat-status-pill.is-approved { border-color:#16a34a; color:#15803d; }
    .zakat-status-pill.is-pending { border-color:#2563eb; color:#1d4ed8; }
    .zakat-status-pill.is-rejected { border-color:#ef4444; color:#dc2626; }
    .zakat-status-option input:checked + .zakat-status-pill.is-all { background:#6b7280; color:#fff; box-shadow:0 10px 20px -14px rgba(107,114,128,.9); }
    .zakat-status-option input:checked + .zakat-status-pill.is-approved { background:color-mix(in srgb,#16a34a,white 92%); box-shadow:0 10px 20px -14px rgba(22,163,74,.8); }
    .zakat-status-option input:checked + .zakat-status-pill.is-pending { background:color-mix(in srgb,#2563eb,white 90%); box-shadow:0 10px 20px -14px rgba(37,99,235,.85); }
    .zakat-status-option input:checked + .zakat-status-pill.is-rejected { background:color-mix(in srgb,#ef4444,white 92%); box-shadow:0 10px 20px -14px rgba(239,68,68,.8); }
    .zakat-inline-icon { width:18px; height:18px; flex:0 0 auto; }
    @media (max-width: 900px) { .zakat-stat { grid-column:span 6; } }
    @media (max-width: 640px) { .zakat-grid { grid-template-columns:1fr; } .zakat-stat { grid-column:span 1; padding:1rem; } .zakat-stat-value { font-size:1.45rem; overflow-wrap:anywhere; } .zakat-actions { justify-content:stretch; } .zakat-actions .btn { width:100%; } .zakat-status-filter { align-items:stretch; } .zakat-status-options { display:grid; grid-template-columns:1fr; gap:.5rem; width:100%; } .zakat-status-pill { width:100%; justify-content:center; } }
</style>
