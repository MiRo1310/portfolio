<?php
declare(strict_types=1);

namespace App\Controller\Home;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/', name: 'home')]
class HomeController extends AbstractController
{
    #[Route('', name: '_render')]
    public function renderHome(Request $request):Response
    {
        return $this->render('home/home.html.twig');
    }

    #[Route('/projekte', name: '_projects')]
    public function renderProjects(Request $request):Response
    {
        return $this->render('projects/projects.html.twig');
    }
}
