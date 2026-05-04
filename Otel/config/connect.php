<?php


$connect=mysqli_connect("localhost", "root", "","otel");
mysqli_set_charset($connect,"utf8");

if (!$connect) {
    die('Ошибка подключения к БД!'.mysqli_connect_error());
}