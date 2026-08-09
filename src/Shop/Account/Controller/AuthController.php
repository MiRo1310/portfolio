<?php

declare(strict_types=1);

namespace App\Shop\Account\Controller;

use App\Entity\Address;
use App\Entity\User;
use App\Shop\Account\Form\RegistrationFormType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Authentication\AuthenticationUtils;
use Webmozart\Assert\Assert;

#[Route('/shop', name: 'app', priority: 110)]
class AuthController extends AbstractController
{
    public function __construct(
        private readonly UserPasswordHasherInterface $passwordHasher,
        private readonly EntityManagerInterface      $entityManager,
        private readonly Security                    $security,
    )
    {
    }

    // On successful login, the user is redirected to the route named 'shop_account' (which corresponds to the '/shop/account' URL).
    // This is defined in the config/packages/security.yaml configuration file under the 'default_target_path' parameter for the login form.
    // If you want to change the redirection after login, you can modify this parameter in your security.yaml file.
    #[Route('/login', name: '_login')]
    public function login(AuthenticationUtils $authenticationUtils): Response
    {
        if ($this->security->isGranted('IS_AUTHENTICATED_FULLY')) {
            return $this->redirectToRoute('shop_account');
        }

        $error = $authenticationUtils->getLastAuthenticationError();
        $lastUsername = $authenticationUtils->getLastUsername();

        return $this->render('shop/security/login.html.twig', [
            'last_username' => $lastUsername,
            'error' => $error,
        ]);
    }

    // logout() wird nie wirklich ausgeführt – Symfonys Logout-Listener fängt den Request ab, bevor der Controller-Code läuft. Der throw ist nur Dokumentation für den Fall, dass doch mal jemand versehentlich reinkommt.
    #[Route('/logout', name: '_logout')]
    public function logout(): Response
    {
        throw new \LogicException('This method can be blank - it will be intercepted by the logout key on your firewall.');
    }

    #[Route('/register', name: '_register')]
    public function register(Request $request): Response
    {
        $user = new User('');

        $form = $this->createForm(RegistrationFormType::class, $user);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $user->setHashedPassword($this->passwordHasher->hashPassword($user, $form->get('plainPassword')->getData()));
            $user->setRoles(['ROLE_USER']);
            $user->setEmail($form->getData()->getEmail());

            $address = $form->get('address')->getData();
            Assert::isInstanceOf($address, Address::class);
            $address->setDefaultAddress(true);

            $user->addAddress($address);

            $this->entityManager->persist($user);
            $this->entityManager->flush();
            $this->security->login($user);
            return $this->redirectToRoute('shop_account');
        }

        return $this->render('shop/security/register.html.twig', [
            'registrationForm' => $form->createView(),
        ]);
    }


}
