<?php

namespace App\Form;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\SearchType as SearchFieldType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\NotBlank;

class SearchType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('destination', SearchFieldType::class, [
                'label' => false,
                'attr' => [
                'placeholder' => 'Tapez une ville (ex : Montpellier)',
                'class' => 'form-control form-control-lg',
                ],
                'required' => true,
                'constraints' => [
                    new NotBlank([
                        'message' => 'Champ obligatoire',
                    ])
            ]
        ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            // Configure your form options here
        ]);
    }
}
