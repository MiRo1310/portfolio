<?php

namespace App\DataFixtures;

use App\Entity\Category;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class CategoryFixtures extends Fixture
{
    public const string Electronic = "Elektronik";
    public const string Headphones = "Kopfhörer";

    public function load(ObjectManager $manager): void
    {
        $categoryData = [
            ['name' => self::Electronic, ],
            ['name' => self::Headphones, 'parent'=>self::Electronic ],
        ];

        $categories = [];

        foreach ($categoryData as $data) {
            $category = new Category();
            $name = $data['name'];
            $category->setName($name);

            if(($data['parent'] ?? null)  !== null && ($categories[$data['parent']]??null) !== null ) {
                $category->setParent($categories[$data['parent']]);
            }

            $categories[$name] =  $category;
            $this->addReference($name, $category);

            $manager->persist($category);
        }

        $manager->flush();
    }


}
