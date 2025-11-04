<?php

namespace App\Form;

use App\Entity\Products;
use App\Entity\Categories;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ProductsType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('name', null, [
                'label' => 'Product Name',
            ])
            ->add('description', null, [
                'label' => 'Description',
            ])
            ->add('price', null, [
                'label' => 'Price (₱)',
            ])
            // ✅ Category dropdown field
            ->add('category', EntityType::class, [
                'class' => Categories::class,
                'choice_label' => 'name', // displays category names in the dropdown
                'placeholder' => 'Select a Category',
                'label' => 'Category',
                'required' => true, // or false if you want it optional
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Products::class,
        ]);
    }
}
