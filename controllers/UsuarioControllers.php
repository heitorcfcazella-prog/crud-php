<?php

require __DIR__ . "/../includes/db.php";
require __DIR__ . "/../models/Usuario.php";

$usuario = new Usuario($conn);