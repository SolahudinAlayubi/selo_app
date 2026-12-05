<?php
// Load DotEnv Parser & muat konfigurasi environment
require_once 'core/DotEnv.php';
DotEnv::load(dirname(__DIR__) . '/.env');

require_once 'config/config.php';
require_once 'core/App.php';
require_once 'core/Controller.php';
require_once 'core/Database.php';
