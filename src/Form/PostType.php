<?php

namespace App\Form;

use App\Entity\Post;
use App\Entity\User;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\Length;
use Symfony\Component\Validator\Constraints\NotBlank;

class PostType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('content', TextareaType::class, [
                'label' => 'Créer un post',
                'constraints' => [
                    new NotBlank([
                        'message' => 'Le contenu du post ne peut pas être vide.',
                    ]),
                    new Length([
                        'max' => 300,
                        'maxMessage' => 'Le contenu du post ne peut pas dépasser {{ limit }} caractères.',
                        'min' => 3,
                        'minMessage' => 'Le contenu du post doit comporter au moins {{ limit }} caractères.',
                    ]),
                ]
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Post::class,
        ]);
    }
}
