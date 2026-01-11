<?php
require_once __DIR__ . '/Database.php';

try {
    $manager = Database::getConnection();
    $query = new MongoDB\Driver\Query([]);
    $cursor = $manager->executeQuery('patates.plannings', $query);

    echo "Connexion réussie !<br>Documents dans plannings :<br>";
    foreach($cursor as $doc){
        echo $doc->date->toDateTime()->format('d/m/Y') . ' -> ' . ($doc->assignee ?? 'personne') . '<br>';
    }
} catch (Exception $e) {
    echo "Erreur MongoDB : " . $e->getMessage();
}
