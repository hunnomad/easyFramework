<?php
namespace App\Controllers;

use Smarty\Smarty;

final class MapController {
  public function __construct(
    private \PDO $pdo,
    private Smarty $smarty,
    private array $config
  ) {}
  public function index(array $params): void {
    $content = $this->smarty->fetch('Map/Map.tpl');
    $this->smarty->assign('title', 'Térkép');
    $this->smarty->assign('content', $content);
    $this->smarty->display('Home.tpl');
  }
}