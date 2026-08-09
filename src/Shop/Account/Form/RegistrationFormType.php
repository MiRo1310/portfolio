<?php

declare(strict_types=1);

namespace App\Shop\Account\Form;

use App\Entity\User;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\Length;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\Validator\Constraints\Valid;

class RegistrationFormType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {

        // https://symfony.com/doc/current/reference/forms/types.html
        $builder
            ->add('email', EmailType::class, [
                'attr' => ['class' => 'form-control input'],
                'label_attr' => ['class' => 'form-label'],
                'empty_data' => '',
                'label' => 'E-mail-Adresse',
                'constraints' => [new NotBlank(null, 'Bitte geben Sie eine E-Mail-Adresse ein')]
            ])
            ->add('plainPassword', PasswordType::class, [
                'mapped' => false,
                'attr' => ['autocomplete' => 'new-password', 'class' => 'form-control input'],
                'label_attr' => ['class' => 'form-label'],
                'label' => 'Passwort',
                'constraints' => [
                    new NotBlank(null, 'Bitte geben Sie ein Passwort ein'),
                    new Length(
                        min: 5,
                        max: 20,
                        minMessage: 'Ihr Passwort muss mindestens {{ limit }} Zeichen lang sein',
                        maxMessage: 'Ihr Passwort darf höchstens {{ limit }} Zeichen lang sein')],
            ])
            ->add('address', AddressFormType::class, [
                'mapped' => false,
                'constraints' => [new Valid()],
                'label_attr' => ['class' => 'test'],
                'label' => 'Allgemeine Angaben'])
            ->add('submit', SubmitType::class, [
                'label' => 'Registrieren',
                'attr' => ['class' => 'btn btn--blue'],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => User::class,
        ]);
    }
}
