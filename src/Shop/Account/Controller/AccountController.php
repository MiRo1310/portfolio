<?php

declare(strict_types=1);

namespace App\Shop\Account\Controller;

use App\Entity\User;
use App\Shop\Account\Form\AddressFormType;
use App\Shop\Account\Repository\AddressRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Webmozart\Assert\Assert;

#[Route('/shop', name: 'shop', priority: 110)]
class AccountController extends AbstractController
{
    public function __construct(private readonly AddressRepository $addressRepository, private readonly EntityManagerInterface $entityManager)
    {
    }

    #[Route('/account', name: '_account')]
    public function getAccount(): Response
    {


        return $this->render('shop/account/account.html.twig');
    }

    #[Route('/account/addresses', name: '_account_addresses')]
    public function getAccountAddresses(): Response
    {
        $user = $this->getUser();
        Assert::isInstanceOf($user, User::class);

        $userId = $user->getId();

        return $this->render('shop/account/addresses.html.twig', [
            'addresses' => $this->addressRepository->getAddressesExcludeDefaultAddressesByUserId($userId),
            'defaultAddress' => $this->addressRepository->getDefaultAddressByUserId($userId),
            'defaultBillingAddress' => $this->addressRepository->getDefaultBillingAddressByUserId($userId),
        ]);
    }

    #[Route('/account/address/{addressId}', name: '_account_address')]
    public function getAccountAddress(Request $request, int $addressId): Response
    {
        $address = $this->addressRepository->find(['id' => $addressId]);
        $form = $this->createForm(AddressFormType::class, $address);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {

            $this->entityManager->flush();
            return $this->redirectToRoute('shop_account_addresses');
        }

        return $this->render('shop/account/address.html.twig', [
            'addressForm' => $form->createView(),
        ]);
    }
}
