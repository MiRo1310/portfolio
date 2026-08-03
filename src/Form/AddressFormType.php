<?php

declare(strict_types=1);

namespace App\Form;

use App\Entity\Address;
use App\Enum\Country;
use App\Enum\Gender;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class AddressFormType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder->add('gender', ChoiceType::class, ['choices' => Gender::cases()])
            ->add('prename', TextType::class, [
                'attr' => ['class' => 'form-control input'],
                'label_attr' => ['class' => 'form-label'],
                'empty_data' => ''
            ])
            ->add('name', TextType::class, [
                'attr' => ['class' => 'form-control input'],
                'label_attr' => ['class' => 'form-label'],
                'empty_data' => ''
            ])
            ->add('street', TextType::class, [
                'attr' => ['class' => 'form-control input'],
                'label_attr' => ['class' => 'form-label'],
                'empty_data' => ''
            ])
            ->add('houseNumber', TextType::class, [
                'attr' => ['class' => 'form-control input'],
                'label_attr' => ['class' => 'form-label'],
                'empty_data' => ''
            ])
            ->add('addressAddition', TextType::class, [
                'attr' => ['class' => 'form-control input'],
                'label_attr' => ['class' => 'form-label'],
                'empty_data' => ''
            ])
            ->add('city', TextType::class, [
                'attr' => ['class' => 'form-control input'],
                'label_attr' => ['class' => 'form-label'],
                'empty_data' => ''
            ])
            ->add('postalCode', TextType::class, [
                'attr' => ['class' => 'form-control input'],
                'label_attr' => ['class' => 'form-label'],
                'empty_data' => ''
            ])
            ->add('country', ChoiceType::class, ['choices' => Country::cases()]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Address::class,
        ]);
    }

}
