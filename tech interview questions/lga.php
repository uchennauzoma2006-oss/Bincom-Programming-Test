<?php
// Question 2: Sum total result of all polling units under a selected LGA (do NOT use announced_lga_results)
require 'db.php';
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>LGA Totals</title>
    <link rel="stylesheet" href="styles.css">
    <meta name="viewport" content="width=device-width,initial-scale=1">
</head>
<body>
<div class="container">
    <h1>Summed Totals for an LGA</h1>
    <div class="form-row">
        <label>LGA</label>
        <select id="lga"></select>
    </div>
    <button id="getTotals">Get Totals</button>

    <div id="totalsArea" style="display:none">
        <h2>Totals</h2>
        <table id="totalsTable">
            <thead><tr><th>Party</th><th>Total Score</th></tr></thead>
            <tbody></tbody>
        </table>
    </div>
    <p class="small">This total is calculated by summing all `announced_pu_results` for polling units under the LGA.</p>
</div>

<script>
async function load(path) { 
    const r = await fetch(path); return r.json(); 
}
async function populateLgas() {
    const lgas = await load('api.php?action=get_lgas&state_id=25');
    document.getElementById('lga').innerHTML = '<option value="">-- select LGA --</option>' + lgas.map
    (l=>`<option value="${l.lga_id}">${l.lga_name}</option>`).join('');
}

document.getElementById('getTotals').addEventListener('click', async function(){
    const lga = document.getElementById('lga').value;
    if (!lga) 
        return alert('Please select an LGA');
    const totals = await load('api.php?action=get_lga_totals&lga_id=' + lga);
    document.querySelector('#totalsTable tbody').innerHTML = totals.map(t=>`<tr><td>${t.party_abbreviation}</td><td>${t.total_score}</td></tr>`).join('');
    document.getElementById('totalsArea').style.display = 'block';
});

populateLgas().catch(e=>console.error(e));
</script>
</body>
</html>
