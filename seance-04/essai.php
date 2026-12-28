<?php 
use App\Models\Equipements;
use App\Core\Database;
require __DIR__ . '/app/Core/Database.php';
require __DIR__ . '/app/Models/Equipement.php';

print_r(Equipements::tous());