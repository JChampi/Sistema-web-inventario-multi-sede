<?php
session_start();
require_once '../config/config.php';
require_once '../core/Database.php';
require_once '../core/Controller.php';
require_once '../core/App.php';

// Inicializar la aplicación Core (Enrutador)
$init = new App();
