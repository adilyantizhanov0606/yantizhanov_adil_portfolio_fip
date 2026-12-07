<?php

declare(strict_types=1);

function getConnection()
{
    $hostname = 'localhost';
    $username = 'root';
    $password = 'root';
    $database = 'portfolio';
    $port = 8889;

    return mysqli_connect($hostname, $username, $password, $database, $port);
}