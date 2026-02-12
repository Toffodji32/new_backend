<?php

namespace App\DataFixtures;

use App\Entity\Product;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class ProductFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $product1 = new Product();
        $product1->setName('Produit A');
        $product1->setPrice(10.5);
        $manager->persist($product1);

        $product2 = new Product();
        $product2->setName('Produit B');
        $product2->setPrice(25);
        $manager->persist($product2);

        $manager->flush();
    }
}
