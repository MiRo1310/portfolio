<?php

namespace App\Admin\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route(path: '/admin', name: 'admin')]
class AdminController extends AbstractController
{
    #[Route(path: '/', name: '_dashboard')]
    public function admin(): Response
    {
        return $this->render('admin/admin.html.twig');
    }

}
