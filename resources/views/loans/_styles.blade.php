<style>
    .loan-shell { display:flex; flex-direction:column; gap:1.25rem; }
    .loan-grid { display:grid; grid-template-columns:repeat(12,minmax(0,1fr)); gap:1rem; }
    .loan-stat { grid-column:span 3; border:1px solid var(--border); border-radius:18px; padding:1.25rem; background:linear-gradient(135deg,var(--card),color-mix(in srgb,var(--card) 70%,var(--muted) 30%)); box-shadow:var(--card-shadow); }
    .loan-stat-label { color:var(--muted-foreground); font-size:.85rem; font-weight:700; text-transform:uppercase; letter-spacing:.06em; }
    .loan-stat-value { margin-top:.45rem; font-size:1.8rem; font-weight:800; letter-spacing:-.04em; color:var(--foreground); }
    .loan-progress { height:9px; border-radius:999px; overflow:hidden; background:color-mix(in srgb,var(--muted),transparent 25%); }
    .loan-progress-bar { height:100%; border-radius:999px; background:linear-gradient(90deg,#0f766e,#22c55e); }
    .loan-actions { display:flex; gap:.5rem; justify-content:flex-end; flex-wrap:wrap; }
    .loan-filter { display:grid; grid-template-columns:minmax(0,1fr) 220px auto; gap:1rem; align-items:end; }
    .loan-modal { position:fixed; inset:0; z-index:1200; display:none; align-items:center; justify-content:center; padding:1rem; background:rgba(15,23,42,.55); overflow-y:auto; }
    .loan-modal.open { display:flex; }
    .loan-modal-card { width:min(640px,100%); max-height:calc(100dvh - 2rem); margin:auto; border:1px solid var(--border); border-radius:20px; background:var(--card); box-shadow:0 28px 80px rgba(15,23,42,.35); display:flex; flex-direction:column; overflow:hidden; }
    .loan-modal-card form { min-height:0; display:flex; flex:1 1 auto; flex-direction:column; }
    .loan-modal-head { flex:0 0 auto; display:flex; justify-content:space-between; gap:1rem; padding:1.25rem 1.5rem; border-bottom:1px solid var(--border); background:var(--card); }
    .loan-modal-body { min-height:0; overflow-y:auto; padding:1.5rem; overscroll-behavior:contain; }
    .loan-modal .card-footer { flex:0 0 auto; background:color-mix(in srgb,var(--muted),transparent 35%); }
    .loan-modal-close { border:0; background:transparent; color:var(--muted-foreground); font-size:1.5rem; cursor:pointer; }
    .loan-modal .select2-container { width:100% !important; }
    .loan-modal .select2-dropdown { z-index:1300; }
    @media (max-width: 900px) { .loan-stat { grid-column:span 6; } .loan-filter { grid-template-columns:1fr; } }
    @media (max-width: 640px) { .loan-grid { grid-template-columns:1fr; } .loan-stat { grid-column:span 1; padding:1rem; } .loan-stat-value { font-size:1.45rem; overflow-wrap:anywhere; } .loan-actions { justify-content:stretch; } .loan-actions .btn { width:100%; } .loan-modal { align-items:flex-start; padding:.75rem; } .loan-modal-card { max-height:calc(100dvh - 1.5rem); border-radius:16px; } .loan-modal-head, .loan-modal-body { padding:1rem; } .loan-modal .form-row { display:grid; grid-template-columns:1fr; } }
</style>
