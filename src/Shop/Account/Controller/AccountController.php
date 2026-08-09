<?php

declare(strict_types=1);

namespace App\Shop\Account\Controller;

use App\Entity\User;
use App\Shop\Account\Form\AddressFormType;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Webmozart\Assert\Assert;

#[Route('/shop', name: 'shop', priority: 110)]
class AccountController extends AbstractController
{
    public function __construct()
    {
    }

    #[Route('/account', name: '_account')]
    public function getAccount(): Response

    {
        $user = $this->getUser();
        Assert::isInstanceOf($user, User::class);
        $address = $user->getAddresses()->first() ?: new \App\Entity\Address();
        $form = $this->createForm(AddressFormType::class, $address);

        return $this->render('shop/account/account.html.twig', [
            'addressForm' => $form->createView(),
            'address' => $address,
        ]);
    }
}
