<?php
// Question 1: Display the result for any individual polling unit
require 'db.php';
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Polling Unit Results</title>
    <link rel="stylesheet" href="styles.css">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <script>
    const DELTA_STATE_ID = 25; // dataset contains Delta state only
    </script>
</head>
<body>
<div class="container">
    <h1>View Polling Unit Results</h1>

    <div class="form-row">
        <label>LGA</label>
        <select id="lga"></select>
    </div>
    <div class="form-row">
        <label>Ward</label>
        <select id="ward"></select>
    </div>
    <div class="form-row">
        <label>Polling Unit</label>
        <select id="pu"></select>
    </div>

    <div id="resultsArea" style="display:none">
        <h2>Results</h2>
        <table id="resultsTable">
            <thead><tr><th>Party</th><th>Score</th></tr></thead>
            <tbody></tbody>
        </table>
    </div>
    <p class="small">Tip: Use the chained selects to drill down to a polling unit.</p>
</div>

<script>
async function load(path) {
    const r = await fetch(path);
    return r.json();
}

async function populateLgas() {
    const lgas = await load('api.php?action=get_lgas&state_id=' + DELTA_STATE_ID);
    const sel = document.getElementById('lga');
    sel.innerHTML = '<option value="">-- select LGA --</option>' + lgas.map(l=>`<option value="${l.lga_id}">${l.lga_name}</option>`).join('');
}

document.getElementById('lga').addEventListener('change', async function(){
    const lga_id = this.value;
    document.getElementById('ward').innerHTML = '';
    document.getElementById('pu').innerHTML = '';
    if (!lga_id) return;
    const wards = await load('api.php?action=get_wards&lga_id=' + lga_id);
    document.getElementById('ward').innerHTML = '<option value="">-- select Ward --</option>' + wards.map(w=>`<option value="${w.ward_id}">${w.ward_name}</option>`).join('');
});

document.getElementById('ward').addEventListener('change', async function(){
    const ward_id = this.value;
    document.getElementById('pu').innerHTML = '';
    if (!ward_id) return;
    const pus = await load('api.php?action=get_polling_units&ward_id=' + ward_id);
    document.getElementById('pu').innerHTML = '<option value="">-- select Polling Unit --</option>' + pus.map(p=>`<option value="${p.uniqueid}">${p.polling_unit_name}</option>`).join('');
});

document.getElementById('pu').addEventListener('change', async function(){
    const uniqueid = this.value;
    if (!uniqueid) { document.getElementById('resultsArea').style.display='none'; return; }
    const results = await load('api.php?action=get_polling_unit_results&uniqueid=' + uniqueid);
    const tbody = document.querySelector('#resultsTable tbody');
    tbody.innerHTML = results.map(r=>`<tr><td>${r.party_abbreviation}</td><td>${r.party_score}</td></tr>`).join('');
    document.getElementById('resultsArea').style.display='block';
});

populateLgas().catch(e=>console.error(e));
</script>
</body>
</html>
