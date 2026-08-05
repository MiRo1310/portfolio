<?php

declare(strict_types=1);

namespace App\Form;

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
            ])
            ->add('plainPassword', PasswordType::class, [
                'mapped' => false,
                'attr' => ['autocomplete' => 'new-password', 'class' => 'form-control input'],
                'label_attr' => ['class' => 'form-label'],
                'label' => 'Passwort',
                'constraints' => [new NotBlank(), new Length(min: 8, max: 20)],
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
