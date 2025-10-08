<?php
namespace App\Controllers;

use Smarty\Smarty;

final class LandingController
{
    public function __construct(
        private \PDO $pdo,
        private Smarty $smarty,
        private array $config
    ) {}

    public function index(array $params): void
    {
        $this->smarty->assign('title', 'EasyFramework');
        $content = $this->smarty->fetch('Landing/Landing.tpl');
        $this->smarty->assign('content', $content);
        $this->smarty->display('Home.tpl');
    }
}
