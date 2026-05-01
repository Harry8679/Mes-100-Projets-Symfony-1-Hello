<?php

declare(strict_types=1);

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class HelloController extends AbstractController
{
    #[Route('/', name: 'home')]
    public function index(): Response
    {
        return $this->render('hello/index.html.twig', [
            'symfony' => \Symfony\Component\HttpKernel\Kernel::VERSION,
            'php'     => PHP_VERSION,
        ]);
    }

    #[Route('/hello/{prenom}', name: 'hello_prenom')]
    public function greet(string $prenom): Response
    {
        return $this->render('hello/greet.html.twig', [
            'prenom' => ucfirst(strtolower($prenom)),
        ]);
    }
}