<?php

namespace App\Controller;

use App\Repository\CategoryRepository;
use App\Repository\ProductRepository;
use App\Service\CartService;
use Knp\Component\Pager\PaginatorInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class ShopController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function home(ProductRepository $productRepo, CategoryRepository $categoryRepo): Response
    {
        return $this->render('home/index.html.twig', [
            'featured'    => $productRepo->findFeatured(8),
            'newArrivals' => $productRepo->findNewArrivals(8),
            'categories'  => $categoryRepo->findRootCategories(),
        ]);
    }

    #[Route('/boutique', name: 'app_shop')]
    public function shop(
        Request $request,
        ProductRepository $productRepo,
        CategoryRepository $categoryRepo,
        PaginatorInterface $paginator
    ): Response {
        $filters = [
            'category' => $request->query->get('category'),
            'gender'   => $request->query->get('gender'),
            'size'     => $request->query->get('size'),
            'minPrice' => $request->query->get('minPrice'),
            'maxPrice' => $request->query->get('maxPrice'),
            'search'   => $request->query->get('q'),
            'sort'     => $request->query->get('sort', 'newest'),
            'onSale'   => $request->query->getBoolean('sale'),
        ];

        $query = $productRepo->findByFilters($filters)->getQuery();
        $products = $paginator->paginate($query, $request->query->getInt('page', 1), 12);

        return $this->render('shop/index.html.twig', [
            'products'   => $products,
            'filters'    => $filters,
            'categories' => $categoryRepo->findRootCategories(),
        ]);
    }

    #[Route('/produit/{slug}', name: 'app_product_show')]
    public function show(string $slug, ProductRepository $productRepo): Response
    {
        $product = $productRepo->findOneBy(['slug' => $slug, 'isActive' => true]);
        if (!$product) {
            throw $this->createNotFoundException('Produit non trouvé');
        }

        return $this->render('product/show.html.twig', [
            'product' => $product,
            'similar' => $productRepo->findSimilar($product),
        ]);
    }
}
