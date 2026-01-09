<?php
// Question 3: Store results for ALL parties for a new polling unit
require 'db.php';

$errors = [];
$success = null;

// Fetch distinct parties to show input fields
$query = "SELECT DISTINCT party_abbreviation FROM announced_pu_results ORDER BY party_abbreviation";
$result = mysqli_query($conn, $query);
$parties = [];
while ($row = mysqli_fetch_assoc($result)) {
    $parties[] = $row['party_abbreviation'];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $lga_id = isset($_POST['lga']) ? (int)$_POST['lga'] : 0;
    $ward_id = isset($_POST['ward']) ? (int)$_POST['ward'] : 0;
    $pu_name = isset($_POST['pu_name']) ? trim($_POST['pu_name']) : '';
    $party_scores = isset($_POST['party']) ? $_POST['party'] : [];

    if (!$lga_id || !$ward_id || $pu_name === '') {
        $errors[] = 'Please provide LGA, Ward and Polling Unit name.';
    }

    if (empty($party_scores)) {
        $errors[] = 'Please enter scores for at least one party.';
    }

    if (empty($errors)) {
        // Insert polling_unit. Assumes `uniqueid` is auto-increment.
        $query = "INSERT INTO polling_unit (polling_unit_name, ward_id, lga_id) VALUES ('" . mysqli_real_escape_string($conn, $pu_name) . "', $ward_id, $lga_id)";
        if (mysqli_query($conn, $query)) {
            $new_uniqueid = mysqli_insert_id($conn);

            foreach ($party_scores as $party => $score) {
                $s = $score === '' ? 'NULL' : (int)$score;
                $query = "INSERT INTO announced_pu_results (polling_unit_uniqueid, party_abbreviation, party_score) VALUES ($new_uniqueid, '" . mysqli_real_escape_string($conn, $party) . "', $s)";
                mysqli_query($conn, $query);
            }

            $success = 'Polling unit and results saved successfully.';
        } else {
            $errors[] = 'Error saving data: ' . mysqli_error($conn);
        }
    }
}

?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Add Polling Unit Results</title>
    <link rel="stylesheet" href="styles.css">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <script>const DELTA_STATE_ID = 25;</script>
</head>
<body>
<div class="container">
    <h1>Add New Polling Unit & Results</h1>

    <?php if ($errors): ?>
        <div class="error"><?= implode('<br>', array_map('htmlspecialchars', $errors)) ?></div>
    <?php endif; ?>
    <?php if ($success): ?>
        <div class="success"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>

    <form method="post">
        <div class="form-row">
            <label>LGA</label>
            <select name="lga" id="lga"></select>
        </div>
        <div class="form-row">
            <label>Ward</label>
            <select name="ward" id="ward"></select>
        </div>
        <div class="form-row">
            <label>Polling Unit Name</label>
            <input name="pu_name" id="pu_name" required />
        </div>

        <h3>Enter party scores</h3>
        <div id="partyInputs">
            <?php foreach ($parties as $p): ?>
                <div class="form-row"><label><?=htmlspecialchars($p)?></label><input type="number" name="party[<?=htmlspecialchars($p)?>]" min="0" /></div>
            <?php endforeach; ?>
        </div>

        <button type="submit">Save Polling Unit Results</button>
    </form>
    <p class="small">This will insert a row into `polling_unit` and multiple rows into `announced_pu_results`.</p>
</div>

<script>
async function load(path) { 
    const r = await fetch(path); return r.json(); 
}
async function populateLgas() {
    const lgas = await load('api.php?action=get_lgas&state_id=' + DELTA_STATE_ID);
    document.getElementById('lga').innerHTML = '<option value="">-- select LGA --</option>' + lgas.map(l=>`<option value="${l.lga_id}">${l.lga_name}</option>`).join('');
}
document.getElementById('lga').addEventListener('change', async function(){
    const lga_id = this.value;
    if (!lga_id) {
         document.getElementById('ward').innerHTML = ''; return; 
        }
    const wards = await load('api.php?action=get_wards&lga_id=' + lga_id);
    document.getElementById('ward').innerHTML = '<option value="">-- select Ward --</option>' + wards.map(w=>`<option value="${w.ward_id}">${w.ward_name}</option>`).join('');
});

populateLgas().catch(e=>console.error(e));
</script>
</body>
</html>
