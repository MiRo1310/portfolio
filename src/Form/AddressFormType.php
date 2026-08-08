<?php

declare(strict_types=1);

namespace App\Form;

use App\Entity\Address;
use App\Enum\Country;
use App\Enum\Gender;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\EnumType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\NotBlank;

class AddressFormType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('gender', EnumType::class, [
                'class' => Gender::class,
                'required' => false,
                'data' => Gender::Other,
                'attr' => ['class' => 'form-control select'],
                'label_attr' => ['class' => 'form-label mt-4'],
                'label' => 'Geschlecht',
            ])
            ->add('prename', TextType::class, [
                'attr' => ['class' => 'form-control input'],
                'label' => 'Vorname',
                'label_attr' => ['class' => 'form-label'],
                'empty_data' => '',
                'constraints' => [new NotBlank(null, "Bitte geben Sie einen Vornamen ein.")],
            ])
            ->add('name', TextType::class, [
                'attr' => ['class' => 'form-control input'],
                'label' => 'Nachname',
                'label_attr' => ['class' => 'form-label'],
                'empty_data' => '',
                'constraints' => [new NotBlank(null, "Bitte geben Sie einen Nachnamen ein.")],
            ])
            ->add('street', TextType::class, [
                'attr' => ['class' => 'form-control input'],
                'label' => 'Straße',
                'label_attr' => ['class' => 'form-label'],
                'empty_data' => '',
                'constraints' => [new NotBlank(null, "Bitte geben Sie eine Straße ein.")],
            ])
            ->add('houseNumber', TextType::class, [
                'attr' => ['class' => 'form-control input'],
                'label' => 'Hausnummer',
                'label_attr' => ['class' => 'form-label'],
                'empty_data' => '',
                'constraints' => [new NotBlank(null, "Bitte geben Sie eine Hausnummer ein.")],
            ])
            ->add('addressAddition', TextType::class, [
                'attr' => ['class' => 'form-control input'],
                'label' => 'Adresszusatz',
                'label_attr' => ['class' => 'form-label'],
                'empty_data' => '',
            ])
            ->add('city', TextType::class, [
                'attr' => ['class' => 'form-control input'],
                'label_attr' => ['class' => 'form-label'],
                'label' => 'Stadt',
                'empty_data' => '',
                'constraints' => [new NotBlank(null, "Bitte geben Sie eine Stadt ein.")],
            ])
            ->add('postalCode', TextType::class, [
                'attr' => ['class' => 'form-control input'],
                'label_attr' => ['class' => 'form-label'],
                'label' => 'Postleitzahl',
                'empty_data' => '',
                'constraints' => [new NotBlank(null, "Bitte geben Sie eine Postleitzahl ein.")],
            ])
            ->add('country', EnumType::class, [
                'class' => Country::class,
                'data' => Country::Germany,
                'required' => false,
                'attr' => ['class' => 'form-control select'],
                'label_attr' => ['class' => 'form-label'],
                'label' => 'Land',

            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Address::class,
        ]);
    }

}
