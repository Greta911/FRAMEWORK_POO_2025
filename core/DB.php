<?php

namespace Core;

use \PDO, \PDOException;

abstract class DB
{
    private static $connection;
    private static function setConnection()
    {
        try {
            SELF::$connection = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME, DB_USER, DB_PASSWORD, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, // Active les erreurs SQL
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8"
            ]);
        } catch (PDOException $e) {
            echo $e->getMessage();
        }
    }

    public static function getConnection()
    {
        if (!SELF::$connection):
            SELF::setConnection();
        endif;
        return SELF::$connection;
    }
}
