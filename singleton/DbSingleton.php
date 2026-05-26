<?php
class DbSingleton {
    private static object $instance;

    public static function getInstance() {
        if (!isset(self::$instance)) {
            // XAMPP defaults: host = localhost, user = root, no password
            self::$instance = new MySQLi('localhost', 'root', '', 'banca');

            if (self::$instance->connect_error) {
                throw new RuntimeException(
                    'Database connection failed: ' . self::$instance->connect_error
                );
            }
        }

        return self::$instance;
    }
}