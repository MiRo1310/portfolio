<?php

declare(strict_types=1);

namespace App\Shop\Account\Form;

use App\Entity\User;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\Valid;

class RegistrationFormType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {

        // https://symfony.com/doc/current/reference/forms/types.html

        FormElements::AddEmailField($builder);
        FormElements::AddPasswordField($builder);
        $builder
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
