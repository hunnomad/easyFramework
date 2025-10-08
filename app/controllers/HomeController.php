<?php
namespace App\Controllers;

use Smarty\Smarty;

final class HomeController
{

    public function __construct(
        private \PDO $pdo,
        private Smarty $smarty,
        private array $config
    ) {}

    public function index(array $params): void
    {
        // Bármilyen adatbázis-lekérés...
        $this->smarty->assign('title', 'Kezdőlap');
        $this->smarty->display('Home.tpl');
    }
}
