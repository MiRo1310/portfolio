<?php

declare(strict_types=1);

namespace App\Controller\Shop\Account;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/shop', name: 'shop', priority: 110)]
class AccountController extends AbstractController
{
    public function __construct(

    )
    {

    }

    #[Route('/account', name: '_account')]
    public function getAccount(): Response
    {
        return $this->render('shop/account/account.html.twig', [
            'user' => "Michael",
        ]);
    }
}
