<?php

namespace App\DataFixtures;

use App\Entity\Category;
use App\Entity\Product;
use App\Entity\ValueObject\Currency;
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
            ['name' => 'USB-C Ladekabel 2m', 'price' => 1050, 'stock' => 1, 'categories' => [CategoryFixtures::Electronic]],
            ['name' => 'Bluetooth Kopfhörer', 'price' => 4999, 'categories' => [CategoryFixtures::Headphones], 'stock' => 10],
            ['name' => 'Wireless Maus', 'price' => 1999, 'stock' => 25, 'categories' => [CategoryFixtures::Electronic]],
            ['name' => 'Mechanische Tastatur', 'price' => 8999, 'stock' => 12, 'categories' => [CategoryFixtures::Electronic]],
            ['name' => '27 Zoll Monitor 4K', 'price' => 32999, 'stock' => 8, 'categories' => [CategoryFixtures::Electronic]],
            ['name' => 'Webcam Full HD', 'price' => 3499, 'stock' => 15, 'categories' => [CategoryFixtures::Electronic]],
            ['name' => 'USB-Hub 7-Port', 'price' => 2499, 'stock' => 20, 'categories' => [CategoryFixtures::Electronic]],
            ['name' => 'Externe SSD 1TB', 'price' => 8999, 'stock' => 18, 'categories' => [CategoryFixtures::Electronic]],
            ['name' => 'Powerbank 20000mAh', 'price' => 3999, 'stock' => 30, 'categories' => [CategoryFixtures::Electronic]],
            ['name' => 'HDMI Kabel 3m', 'price' => 899, 'stock' => 50, 'categories' => [CategoryFixtures::Electronic]],
            ['name' => 'Laptop-Ständer', 'price' => 2999, 'stock' => 22, 'categories' => [CategoryFixtures::Electronic]],
            ['name' => 'Mauspad XXL', 'price' => 1499, 'stock' => 40, 'categories' => [CategoryFixtures::Electronic]],
            ['name' => 'Smart-Home-Steckdose', 'price' => 1799, 'stock' => 35, 'categories' => [CategoryFixtures::Electronic]],
            ['name' => 'WLAN-Repeater', 'price' => 2299, 'stock' => 17, 'categories' => [CategoryFixtures::Electronic]],
            ['name' => 'Grafiktablett', 'price' => 6999, 'stock' => 9, 'categories' => [CategoryFixtures::Electronic]],
            ['name' => 'Dockingstation USB-C', 'price' => 9999, 'stock' => 6, 'categories' => [CategoryFixtures::Electronic]],
            ['name' => 'Kabelloses Ladepad', 'price' => 2499, 'stock' => 28, 'categories' => [CategoryFixtures::Electronic]],
            ['name' => 'Mikrofon USB', 'price' => 5999, 'stock' => 11, 'categories' => [CategoryFixtures::Electronic]],
            ['name' => 'Smartwatch', 'price' => 14999, 'stock' => 14, 'categories' => [CategoryFixtures::Electronic]],
            ['name' => 'Bluetooth Lautsprecher', 'price' => 4499, 'stock' => 19, 'categories' => [CategoryFixtures::Electronic]],
            ['name' => 'Router WLAN 6', 'price' => 12999, 'stock' => 13, 'categories' => [CategoryFixtures::Electronic]],
        ];

        $slugger = new AsciiSlugger();

        foreach ($productsData as $data) {
            $product = new Product(
                $data['name'],
                (string)$slugger->slug($data['name'])->lower(),
                new Money($data['price'], Currency::EUR)
            );
            $product->setMinPurchase(1);
            $product->setMaxPurchase(50);
            if (($data['stock'] ?? null) !== null) {
                $product->setStock($data['stock']);
            }
            if (($data['categories'] ?? null) !== null) {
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
