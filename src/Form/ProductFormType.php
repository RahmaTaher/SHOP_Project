<?php

namespace App\Form;

use App\Entity\Category;
use App\Entity\Product;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\CollectionType;
use Symfony\Component\Form\Extension\Core\Type\MoneyType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Vich\UploaderBundle\Form\Type\VichImageType;

class ProductFormType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('name', TextType::class, ['label' => 'Nom du produit'])
            ->add('description', TextareaType::class, ['label' => 'Description', 'required' => false, 'attr' => ['rows' => 5]])
            ->add('price', MoneyType::class, ['label' => 'Prix', 'currency' => 'EUR'])
            ->add('salePrice', MoneyType::class, ['label' => 'Prix promo', 'currency' => 'EUR', 'required' => false])
            ->add('brand', TextType::class, ['label' => 'Marque', 'required' => false])
            ->add('gender', ChoiceType::class, [
                'label'   => 'Genre',
                'choices' => ['Femme' => 'women', 'Homme' => 'men', 'Unisexe' => 'unisex', 'Enfant' => 'kids'],
                'required' => false,
            ])
            ->add('category', EntityType::class, [
                'class'        => Category::class,
                'choice_label' => 'name',
                'label'        => 'Catégorie',
            ])
            ->add('imageFile', VichImageType::class, [
                'label'    => 'Image principale',
                'required' => false,
                'allow_delete' => true,
                'download_uri' => false,
            ])
            ->add('isActive', CheckboxType::class, ['label' => 'Actif', 'required' => false])
            ->add('isFeatured', CheckboxType::class, ['label' => 'En vedette', 'required' => false]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['data_class' => Product::class]);
    }
}
