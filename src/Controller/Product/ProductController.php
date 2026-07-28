<?php

namespace App\Controller\Product;

use App\Entity\Category;
use App\Entity\Product;
use App\Repository\ProductRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/products', name: 'product', priority: 100)]
class ProductController extends AbstractController
{
    public function __construct(private EntityManagerInterface $manager, private ProductRepository $productRepository){

    }

    #[Route('', name: '_list')]
    public function getProductList(Request $request):Response
    {
        $categoryId = $request->query->getInt('category', 0) ?: null;

        if($categoryId === null) {
            $products = $this->productRepository->findActive();
        }else {
            $products = $this->productRepository->findActiveByCategory($categoryId);
        }
        return $this->render('product/list.html.twig', ['products' => $products, 'categories' => $this->getCategories()]);
    }

    /**
     * @return Category[] array
     */
    private function  getCategories():array
    {
        return $this->manager->getRepository(Category::class)->findAll();
    }

}
