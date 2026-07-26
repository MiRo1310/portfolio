<?php

namespace App\DataFixtures;

use App\Entity\Category;
use App\Entity\Product;
use App\Entity\ValueObject\Money;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\String\Slugger\AsciiSlugger;

class ProductFixtures extends Fixture implements DependentFixtureInterface
{
    public function getDependencies(): array
    {
        return [CategoryFixtures::class];
    }
    public function load(ObjectManager $manager): void
    {

        $productsData = [
            ['name' => 'USB-C Ladekabel 2m', 'price' => 1050],
            ['name' => 'Bluetooth Kopfhörer', 'price' => 4999, 'category'=> CategoryFixtures::Electronic],
        ];

        $slugger = new AsciiSlugger();

        foreach ($productsData as $data) {
            $product = new Product(
                $data['name'],
                (string)$slugger->slug($data['name'])->lower(),
                new Money($data['price'], 'EUR')
            );
            if(($data['category'] ?? null) !== null ) {
                $category = $this->getReference($data['category'], Category::class);

                $product->setCategory($category);
            }
            $manager->persist($product);
        }

        $manager->flush();
    }
}
