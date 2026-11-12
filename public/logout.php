<?php
require __DIR__ . '/../app/nucleo.php';
$_SESSION = [];
session_destroy();
redirigir('login.php');
