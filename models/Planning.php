<?php
require_once __DIR__ . '/../core/Database.php';

class Planning {
    private $manager;
    private $collection = 'plannings';

    public function __construct() {
        $this->manager = Database::getConnection();
    }

    // 🔥 Génération automatique des 52 semaines
    public function generateYear($year) {
        $bulk = new MongoDB\Driver\BulkWrite;

        $date = new DateTime("$year-01-01");
        $date->modify('monday this week');

        for ($week = 1; $week <= 52; $week++) {
            $bulk->insert([
                'date' => new MongoDB\BSON\UTCDateTime($date->getTimestamp() * 1000),
                'week' => $week,
                'year' => (int)$year,
                'assignee' => 'personne'
            ]);
            $date->modify('+1 week');
        }

        $this->manager->executeBulkWrite(
            'planningProject.' . $this->collection,
            $bulk
        );
    }

    public function getAllByYear($year) {
        $query = new MongoDB\Driver\Query(['year' => (int)$year]);
        $cursor = $this->manager->executeQuery(
            'planningProject.' . $this->collection,
            $query
        );

        // 👉 si aucune donnée → on génère l’année
        if (count(iterator_to_array($cursor)) === 0) {
            $this->generateYear($year);
        }

        $query = new MongoDB\Driver\Query(
            ['year' => (int)$year],
            ['sort' => ['date' => 1]]
        );

        return $this->manager->executeQuery(
            'planningProject.' . $this->collection,
            $query
        );
    }

    public function updateAssignee($id, $assignee) {
        $bulk = new MongoDB\Driver\BulkWrite;
        $bulk->update(
            ['_id' => new MongoDB\BSON\ObjectId($id)],
            ['$set' => ['assignee' => $assignee]]
        );

        $this->manager->executeBulkWrite(
            'planningProject.' . $this->collection,
            $bulk
        );
    }

    // ✅ Statistiques par MongoDB
    public function getStats($year) {
        $pipeline = [
            ['$match' => ['year' => (int)$year]],
            [
                '$group' => [
                    '_id' => '$assignee',
                    'count' => ['$sum' => 1]
                ]
            ],
            ['$sort' => ['count' => 1]]
        ];

        $command = new MongoDB\Driver\Command([
            'aggregate' => $this->collection,
            'pipeline' => $pipeline,
            'cursor' => new stdClass()
        ]);

        return $this->manager->executeCommand(
            'planningProject',
            $command
        );
    }
}
