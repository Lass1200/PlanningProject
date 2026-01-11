 <link rel="stylesheet" href='styles.css'>


<div class="container">

<h1>Planning des corvées d'épluchage</h1>

<div class="year-select">
    <form method="get">
        Année :
        <select name="year" onchange="this.form.submit()">
            <?php for ($y = 2024; $y <= 2028; $y++): ?>
                <option value="<?= $y ?>" <?= $y == ($_GET['year'] ?? 2026) ? 'selected' : '' ?>>
                    <?= $y ?>
                </option>
            <?php endfor; ?>
        </select>
    </form>
</div>

<form method="post" action="index.php?action=update">

<?php
$assignees = ['david', 'christophe', 'thomas', 'vincent', 'personne'];
$colors = [
    'david' => '#00cfff',
    'christophe' => '#ffe600',
    'thomas' => '#00ff66',
    'vincent' => '#ff9900',
    'personne' => '#ff0000'
];
?>

<table border="1" cellpadding="5">
<?php
$col = 0;
foreach ($planning as $w):
    if ($col % 4 === 0) echo "<tr>";
?>
<td>
    <?= $w->date->toDateTime()->format('d/m/Y') ?><br>
    <select name="assignee[<?= $w->_id ?>]"
            style="background-color:<?= $colors[$w->assignee] ?>">
        <?php foreach ($assignees as $a): ?>
            <option value="<?= $a ?>" <?= $w->assignee === $a ? 'selected' : '' ?>>
                <?= $a ?>
            </option>
        <?php endforeach; ?>
    </select>
</td>
<?php
    $col++;
    if ($col % 4 === 0) echo "</tr>";
endforeach;
?>
</table>

<button type="submit">Valider le planning</button>
</form>

<h2>Statistiques (ordre croissant)</h2>
<ol>
<?php foreach ($stats as $stat): ?>
    <li><?= $stat->_id ?? 'personne' ?> : <?= $stat->count ?></li>
<?php endforeach; ?>
</ol>

</div>
