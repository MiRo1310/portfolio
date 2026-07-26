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
            ['name' => 'USB-C Ladekabel 2m', 'price' => 1050, 'stock' => 1, 'categories'=> [CategoryFixtures::Electronic]],
            ['name' => 'Bluetooth Kopfhörer', 'price' => 4999, 'categories'=> [CategoryFixtures::Electronic, CategoryFixtures::Headphones], 'stock' => 10],
        ];

        $slugger = new AsciiSlugger();

        foreach ($productsData as $data) {
            $product = new Product(
                $data['name'],
                (string)$slugger->slug($data['name'])->lower(),
                new Money($data['price'], 'EUR')
            );
            if(($data['stock'] ?? null) !== null ) {
                $product->setStock($data['stock']);
            }
            if(($data['categories'] ?? null) !== null ) {
                foreach ($data['categories'] as $c) {
                $category = $this->getReference($c, Category::class);

                $product->addCategory($category);
                }
            }
            $manager->persist($product);
        }

        $manager->flush();
    }
}
