<?php

declare(strict_types=1);

function getConnection()
{
    $hostname = 'localhost';
    $username = 'root';
    $password = '';
    $database = 'nicholas_slack_horus_heresy';
    $port = 3306;

    return mysqli_connect($hostname, $username, $password, $database, $port);
}