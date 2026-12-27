<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>MediProxi — Recherche de médicaments & pharmacies de garde</title>
    <style>
        :root { --ink:#17211d; --muted:#5c6b63; --bg:#f6f8f5; --card:#fff; --line:#dfe6df; --accent:#0f766e; --accent-dark:#0b5d56; }
        * { box-sizing:border-box; }
        body { margin:0; font-family:system-ui,-apple-system,"Segoe UI",Roboto,sans-serif; color:var(--ink); background:var(--bg); line-height:1.5; }
        .wrap { max-width:1000px; margin:0 auto; padding:2rem 1.25rem 4rem; }
        header { display:flex; align-items:center; justify-content:space-between; gap:1rem; flex-wrap:wrap; padding-bottom:1.5rem; border-bottom:1px solid var(--line); }
        .brand { display:flex; align-items:center; gap:.7rem; font-size:1.35rem; font-weight:750; }
        .logo { display:grid; place-items:center; width:38px; height:38px; border-radius:10px; background:var(--accent); color:#fff; font-size:1.2rem; }
        .badge { font-size:.78rem; font-weight:600; color:var(--accent-dark); background:#e2f2ee; border-radius:999px; padding:.3rem .75rem; }
        h1 { font-size:clamp(1.6rem,3vw,2.2rem); margin:2rem 0 .5rem; letter-spacing:-.02em; }
        .lead { color:var(--muted); max-width:680px; margin:0 0 1.75rem; }
        .card { background:var(--card); border:1px solid var(--line); border-radius:14px; padding:1.5rem; box-shadow:0 1px 3px rgba(15,30,20,.04); }
        form { display:grid; grid-template-columns:2fr 1fr 1fr auto; gap:.75rem; align-items:end; }
        label { display:block; font-size:.8rem; font-weight:600; color:var(--muted); margin-bottom:.35rem; }
        input, select { width:100%; padding:.65rem .8rem; border:1px solid var(--line); border-radius:8px; font:inherit; background:#fff; }
        input:focus, select:focus { outline:2px solid #99d5cb; border-color:var(--accent); }
        .check { display:flex; align-items:center; gap:.45rem; padding:.65rem .2rem; font-size:.9rem; white-space:nowrap; }
        button { padding:.68rem 1.1rem; border:0; border-radius:8px; background:var(--accent); color:#fff; font:inherit; font-weight:650; cursor:pointer; }
        button:hover { background:var(--accent-dark); }
        .results { margin-top:1.25rem; }
        .meta { font-size:.85rem; color:var(--muted); margin:0 0 .75rem; }
        .row { display:flex; justify-content:space-between; gap:1rem; flex-wrap:wrap; padding:.9rem 0; border-top:1px solid var(--line); }
        .med { font-weight:700; }
        .sub { font-size:.85rem; color:var(--muted); }
        .pharm { text-align:right; font-size:.9rem; }
        .pharm strong { color:var(--accent-dark); }
        .pill { display:inline-block; font-size:.72rem; background:#e2f2ee; color:var(--accent-dark); border-radius:999px; padding:.15rem .55rem; margin-left:.4rem; }
        .empty { color:var(--muted); padding:1rem 0; }
        h2 { margin:2.5rem 0 .9rem; font-size:1.15rem; }
        table { width:100%; border-collapse:collapse; font-size:.88rem; }
        th, td { text-align:left; padding:.6rem .5rem; border-bottom:1px solid var(--line); vertical-align:top; }
        th { color:var(--muted); font-weight:650; font-size:.78rem; text-transform:uppercase; letter-spacing:.04em; }
        code { background:#edf2ee; border-radius:4px; padding:.1rem .35rem; font-size:.84em; }
        footer { margin-top:2.5rem; font-size:.8rem; color:var(--muted); }
        @media (max-width:720px) { form { grid-template-columns:1fr; } .pharm { text-align:left; } }
    </style>
</head>
<body>
<div class="wrap">
    <header>
        <div class="brand"><span class="logo">💊</span> MediProxi</div>
        <span class="badge">API REST · Laravel {{ app()->version() }}</span>
    </header>

    <h1>Trouvez un médicament et une pharmacie de garde</h1>
    <p class="lead">Recherche par nom commercial ou générique (DCI), filtre par ville et garde, tri par prix et distance. Les disponibilités sont déclarées par les pharmacies : confirmez toujours par téléphone avant de vous déplacer.</p>

    <section class="card">
        <form id="search-form">
            <div>
                <label for="q">Médicament</label>
                <input id="q" name="q" placeholder="Ex. Doliprane, Paracétamol, Coartem…" value="Doliprane">
            </div>
            <div>
                <label for="city">Ville</label>
                <input id="city" name="city" placeholder="Ex. Dakar">
            </div>
            <div>
                <label for="on_duty">Garde</label>
                <select id="on_duty" name="on_duty">
                    <option value="">Toutes</option>
                    <option value="1">De garde uniquement</option>
                </select>
            </div>
            <div>
                <label>&nbsp;</label>
                <button type="submit">Rechercher</button>
            </div>
        </form>
        <div class="results">
            <p class="meta" id="meta">Saisissez un médicament pour interroger <code>GET /api/search</code>.</p>
            <div id="list"></div>
        </div>
    </section>

    <h2>Endpoints principaux</h2>
    <section class="card">
        <table>
            <thead><tr><th>Méthode</th><th>Route</th><th>Accès</th><th>Rôle</th></tr></thead>
            <tbody>
                <tr><td><code>GET</code></td><td><code>/api/search?q=&amp;city=&amp;on_duty=1</code></td><td>Recherche + tri prix/distance</td><td>Public</td></tr>
                <tr><td><code>GET</code></td><td><code>/api/medicines/{id}/availability</code></td><td>Disponibilités d'un médicament</td><td>Public</td></tr>
                <tr><td><code>GET</code></td><td><code>/api/pharmacies</code></td><td>Pharmacies validées</td><td>Public</td></tr>
                <tr><td><code>POST</code></td><td><code>/api/reports</code></td><td>Signaler une information fausse</td><td>Public</td></tr>
                <tr><td><code>POST</code></td><td><code>/api/login</code> · <code>/api/register</code></td><td>Authentification Sanctum (Bearer)</td><td>Public</td></tr>
                <tr><td><code>GET/POST/PUT/DELETE</code></td><td><code>/api/pharmacy/stocks</code> · <code>/duty-periods</code></td><td>Stocks &amp; périodes de garde</td><td><code>pharmacy</code></td></tr>
                <tr><td><code>GET/PATCH</code></td><td><code>/api/admin/pharmacies</code> · <code>/reports</code></td><td>Validation &amp; modération</td><td><code>admin</code></td></tr>
            </tbody>
        </table>
    </section>

    <footer>MediProxi ne fournit ni diagnostic ni prescription. Données déclaratives, non synchronisées en temps réel avec les stocks des pharmacies.</footer>
</div>

<script>
const form = document.getElementById('search-form')
const meta = document.getElementById('meta')
const list = document.getElementById('list')
const esc = (v) => String(v ?? '').replace(/[&<>"']/g, (c) => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]))

async function search() {
    const params = new URLSearchParams()
    for (const [k, v] of new FormData(form)) if (v) params.set(k, v)
    meta.textContent = 'Recherche en cours…'
    list.innerHTML = ''
    try {
        const res = await fetch('/api/search?' + params, { headers: { Accept: 'application/json' } })
        const json = await res.json()
        const items = json.data ?? []
        meta.textContent = items.length + ' résultat(s) pour « ' + (params.get('q') || 'tous les médicaments') + ' »'
        if (!items.length) { list.innerHTML = '<p class="empty">Aucune pharmacie validée avec ce médicament en stock.</p>'; return }
        list.innerHTML = items.map((s) => `
            <div class="row">
                <div>
                    <div class="med">${esc(s.medicine.name)}${s.medicine.requires_prescription ? '<span class="pill">Ordonnance</span>' : ''}</div>
                    <div class="sub">${esc(s.medicine.generic_name)} · ${esc(s.medicine.dosage)} · ${esc(s.medicine.form)}</div>
                </div>
                <div class="pharm">
                    <strong>${esc(s.pharmacy.name)}</strong>${s.pharmacy.is_on_duty ? '<span class="pill">De garde</span>' : ''}<br>
                    <span class="sub">${esc(s.pharmacy.neighborhood)}, ${esc(s.pharmacy.city)} · ${s.quantity} en stock · ${s.price} FCFA${s.distance_km != null ? ' · ' + s.distance_km + ' km' : ''}</span>
                </div>
            </div>`).join('')
    } catch (e) {
        meta.textContent = 'Impossible de joindre l’API.'
    }
}
form.addEventListener('submit', (e) => { e.preventDefault(); search() })
search()
</script>
</body>
</html>
