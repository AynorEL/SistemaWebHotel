<?php
require __DIR__ . '/../app/nucleo.php';
redirigir(usuarioActual() ? 'dashboard.php' : 'login.php');
