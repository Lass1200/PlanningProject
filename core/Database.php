<?php
class Database {
    private static $manager = null;

    public static function getConnection() {
        if (self::$manager === null) {
            self::$manager = new MongoDB\Driver\Manager(
                "mongodb+srv://siteplanning:2002781az@cluster0.74sn3es.mongodb.net/"
            );
        }
        return self::$manager;
    }
}
