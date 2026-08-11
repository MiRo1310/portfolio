<?php

namespace App\Shop\Account\Form;

use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Validator\Constraints\Length;
use Symfony\Component\Validator\Constraints\NotBlank;

class  FormElements
{
    public static function AddEmailField(FormBuilderInterface $builder): void
    {
        $builder->add('email', EmailType::class, [
            'attr' => ['class' => 'form-control input'],
            'label_attr' => ['class' => 'form-label'],
            'empty_data' => '',
            'label' => 'E-mail-Adresse',
            'constraints' => [new NotBlank(null, 'Bitte geben Sie eine E-Mail-Adresse ein')]
        ]);
    }

    public static function AddPasswordField(FormBuilderInterface $builder): void
    {
        $builder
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
            ]);
    }
}
