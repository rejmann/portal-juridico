<?php

namespace App\Controller\Home;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Routing\Annotation\Route;

#[Route(path: '/', name: 'app_home', methods: 'GET')]
class Controller extends AbstractController
{
    public function __invoke(): void
    {
        throw new \Exception('to be implemented');
    }
}
