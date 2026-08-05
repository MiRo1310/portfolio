<?php

declare(strict_types=1);

namespace App\Controller\Shop;

use App\Entity\User;
use App\Form\RegistrationFormType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Authentication\AuthenticationUtils;

#[Route('/shop', name: 'app', priority: 110)]
class SecurityController extends AbstractController
{
    public function __construct(
        private UserPasswordHasherInterface $passwordHasher,
        private EntityManagerInterface      $entityManager,
        private Security                    $security,
    )
    {

    }

    #[Route('/login', name: '_login')]
    public function login(AuthenticationUtils $authenticationUtils): Response
    {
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

            $this->entityManager->persist($user);
            $this->entityManager->flush();
            $this->security->login($user);
            return $this->redirectToRoute('shop_home');
        }

        return $this->render('shop/security/register.html.twig', [
            'registrationForm' => $form->createView(),
        ]);
    }


}
