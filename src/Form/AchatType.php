<?php

namespace App\Form;

use App\Entity\Achat;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\GreaterThan;
use Symfony\Component\Validator\Constraints\NotBlank;

class AchatType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('produit', TextType::class, [
                'label' => 'Nom du produit',
                'constraints' => [
                    new NotBlank([
                        'message' => 'Le nom du produit est obligatoire.',
                    ]),
                ],
            ])
            ->add('prix', NumberType::class, [
                'label' => 'Prix (en €)',
                'scale' => 2,
                'constraints' => [
                    new NotBlank([
                        'message' => 'Le prix est obligatoire.',
                    ]),
                    new GreaterThan([
                        'value' => 0,
                        'message' => 'Le prix doit être strictement positif.',
                    ]),
                ],
            ])
            ->add('dateAchat', DateTimeType::class, [
                'label' => "Date de l'achat",
                'widget' => 'single_text',
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Achat::class,
        ]);
    }
}
