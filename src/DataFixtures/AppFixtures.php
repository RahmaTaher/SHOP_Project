<?php

namespace App\DataFixtures;

use App\Entity\Category;
use App\Entity\Product;
use App\Entity\ProductVariant;
use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AppFixtures extends Fixture
{
    public function __construct(private UserPasswordHasherInterface $hasher) {}

    public function load(ObjectManager $manager): void
    {
        // === USERS ===
        $admin = new User();
        $admin->setEmail('admin@fashionshop.fr')
              ->setFirstName('Admin')
              ->setLastName('Mode')
              ->setRoles(['ROLE_ADMIN'])
              ->setPassword($this->hasher->hashPassword($admin, 'admin123'));
        $manager->persist($admin);

        $user = new User();
        $user->setEmail('client@fashionshop.fr')
             ->setFirstName('Sophie')
             ->setLastName('Martin')
             ->setPassword($this->hasher->hashPassword($user, 'client123'));
        $manager->persist($user);

        // === CATEGORIES ===
        $categories = [];
        foreach ([
            ['Robes', 'robes'], ['Hauts', 'hauts'], ['Pantalons', 'pantalons'],
            ['Vestes', 'vestes'], ['Chemises', 'chemises'], ['Accessoires', 'accessoires'],
        ] as [$name, $slug]) {
            $cat = new Category();
            $cat->setName($name)->setSlug($slug);
            $manager->persist($cat);
            $categories[$slug] = $cat;
        }

        // === PRODUCTS ===
        $products = [
            ['Robe Midi Florale', 'robes', 'women', 89.90, null, true],
            ['Robe Portefeuille Camel', 'robes', 'women', 129.00, 99.00, false],
            ['Haut Lin Naturel', 'hauts', 'women', 59.90, null, true],
            ['Blouse Brodée', 'hauts', 'women', 75.00, 45.00, false],
            ['Pantalon Palazzo Noir', 'pantalons', 'women', 95.00, null, true],
            ['Jean Coupe Droite', 'pantalons', 'men', 85.00, null, false],
            ['Veste Blazer Crème', 'vestes', 'women', 165.00, 129.00, true],
            ['Chemise Oxford Blanche', 'chemises', 'men', 79.00, null, false],
        ];

        $imageSets = [
            'robe-midi-florale' => [
                'https://images.unsplash.com/photo-1503341455253-b2e723bb3dbb?auto=format&fit=crop&w=900&q=80',
                'https://images.unsplash.com/photo-1487412720507-e7ab37603c6f?auto=format&fit=crop&w=900&q=80',
                'https://images.unsplash.com/photo-1496747611176-843222e1e57c?auto=format&fit=crop&w=900&q=80',
            ],
            'robe-portefeuille-camel' => [
                'https://images.unsplash.com/photo-1475180098004-ca77a66827be?auto=format&fit=crop&w=900&q=80',
                'https://images.unsplash.com/photo-1509631179647-0177331693ae?auto=format&fit=crop&w=900&q=80',
                'https://images.unsplash.com/photo-1514996937319-344454492b37?auto=format&fit=crop&w=900&q=80',
            ],
            'haut-lin-naturel' => [
                'https://images.unsplash.com/photo-1475180098004-ca77a66827be?auto=format&fit=crop&w=900&q=80',
                'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?auto=format&fit=crop&w=900&q=80',
                'https://images.unsplash.com/photo-1495385794356-15371f348c31?auto=format&fit=crop&w=900&q=80',
            ],
            'blouse-brodee' => [
                'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?auto=format&fit=crop&w=900&q=80',
                'https://images.unsplash.com/photo-1523275335684-37898b6baf30?auto=format&fit=crop&w=900&q=80',
                'https://images.unsplash.com/photo-1503341455253-b2e723bb3dbb?auto=format&fit=crop&w=900&q=80',
            ],
            'pantalon-palazzo-noir' => [
                'https://images.unsplash.com/photo-1434389677669-e08b4cac3105?auto=format&fit=crop&w=900&q=80',
                'https://images.unsplash.com/photo-1475180098004-ca77a66827be?auto=format&fit=crop&w=900&q=80',
                'https://images.unsplash.com/photo-1516822003754-cca485356ecb?auto=format&fit=crop&w=900&q=80',
            ],
            'jean-coupe-droite' => [
                'https://images.unsplash.com/photo-1503341455253-b2e723bb3dbb?auto=format&fit=crop&w=900&q=80',
                'https://images.unsplash.com/photo-1507679799987-c73779587ccf?auto=format&fit=crop&w=900&q=80',
                'https://images.unsplash.com/photo-1509631179647-0177331693ae?auto=format&fit=crop&w=900&q=80',
            ],
            'veste-blazer-creme' => [
                'https://images.unsplash.com/photo-1524504388940-b1c1722653e1?auto=format&fit=crop&w=900&q=80',
                'https://images.unsplash.com/photo-1487412720507-e7ab37603c6f?auto=format&fit=crop&w=900&q=80',
                'https://images.unsplash.com/photo-1503341455253-b2e723bb3dbb?auto=format&fit=crop&w=900&q=80',
            ],
            'chemise-oxford-blanche' => [
                'https://images.unsplash.com/photo-1487412720507-e7ab37603c6f?auto=format&fit=crop&w=900&q=80',
                'https://images.unsplash.com/photo-1507679799987-c73779587ccf?auto=format&fit=crop&w=900&q=80',
                'https://images.unsplash.com/photo-1514996937319-344454492b37?auto=format&fit=crop&w=900&q=80',
            ],
        ];

        $defaultSet = [
            'https://images.unsplash.com/photo-1496747611176-843222e1e57c?auto=format&fit=crop&w=900&q=80',
            'https://images.unsplash.com/photo-1524504388940-b1c1722653e1?auto=format&fit=crop&w=900&q=80',
        ];

        $sizes = ['XS', 'S', 'M', 'L', 'XL'];
        $colors = [['Noir', '#1a1a1a'], ['Blanc', '#f5f5f5'], ['Camel', '#c4714a'], ['Bleu', '#4a7ec4']];

        foreach ($products as [$name, $catSlug, $gender, $price, $salePrice, $featured]) {
            $product = new Product();
            $slug = strtolower(str_replace(' ', '-', iconv('UTF-8', 'ASCII//TRANSLIT', $name)));
            $product->setName($name)
                ->setSlug($slug)
                    ->setDescription("Belle pièce intemporelle en matières de qualité. Coupe ajustée et élégante, parfaite pour toutes occasions.")
                    ->setPrice((string) $price)
                    ->setGender($gender)
                    ->setCategory($categories[$catSlug])
                    ->setIsActive(true)
                    ->setIsFeatured($featured)
                    ->setBrand(['Maison Mode', 'Studio Éclat', 'Atelier Blanc'][array_rand(['Maison Mode', 'Studio Éclat', 'Atelier Blanc'])]);

            $product->setImages($imageSets[$slug] ?? $defaultSet);

            if ($salePrice) $product->setSalePrice((string) $salePrice);

            // Add variants
            foreach ($sizes as $size) {
                [$colorName, $colorHex] = $colors[array_rand($colors)];
                $variant = new ProductVariant();
                $variant->setProduct($product)
                        ->setSize($size)
                        ->setColor($colorName)
                        ->setColorHex($colorHex)
                        ->setStock(rand(0, 15))
                        ->setSku(strtoupper(substr($name, 0, 3)) . '-' . $size);
                $manager->persist($variant);
            }

            $manager->persist($product);
        }

        $manager->flush();
    }
}
