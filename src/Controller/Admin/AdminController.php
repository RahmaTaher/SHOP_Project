<?php

namespace App\Controller\Admin;

use App\Entity\Product;
use App\Entity\Category;
use App\Form\ProductFormType;
use App\Form\CategoryFormType;
use App\Repository\OrderRepository;
use App\Repository\ProductRepository;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Knp\Component\Pager\PaginatorInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Component\String\Slugger\SluggerInterface;

#[Route('/admin', name: 'admin_')]
#[IsGranted('ROLE_ADMIN')]
class AdminController extends AbstractController
{
    #[Route('', name: 'dashboard')]
    public function dashboard(
        OrderRepository $orderRepo,
        ProductRepository $productRepo,
        UserRepository $userRepo
    ): Response {
        return $this->render('admin/dashboard.html.twig', [
            'totalOrders'   => count($orderRepo->findAll()),
            'totalProducts' => count($productRepo->findAll()),
            'totalUsers'    => count($userRepo->findAll()),
            'recentOrders'  => $orderRepo->findBy([], ['createdAt' => 'DESC'], 10),
            'revenue'       => $orderRepo->getRevenueByMonth(),
        ]);
    }

    // ---- Products ----

    #[Route('/produits', name: 'products')]
    public function products(ProductRepository $repo, PaginatorInterface $paginator, Request $request): Response
    {
        $products = $paginator->paginate(
            $repo->findAll(),
            $request->query->getInt('page', 1),
            20
        );

        return $this->render('admin/product/index.html.twig', ['products' => $products]);
    }

    #[Route('/produits/nouveau', name: 'product_new')]
    #[Route('/produits/{id}/modifier', name: 'product_edit')]
    public function productForm(
        Request $request,
        EntityManagerInterface $em,
        SluggerInterface $slugger,
        ?Product $product = null
    ): Response {
        $isNew = !$product;
        if ($isNew) $product = new Product();

        $form = $this->createForm(ProductFormType::class, $product);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            if (!$product->getSlug()) {
                $product->setSlug(strtolower($slugger->slug($product->getName())));
            }
            $em->persist($product);
            $em->flush();

            $this->addFlash('success', $isNew ? 'Produit créé !' : 'Produit mis à jour !');
            return $this->redirectToRoute('admin_products');
        }

        return $this->render('admin/product/form.html.twig', [
            'form'    => $form,
            'product' => $product,
            'isNew'   => $isNew,
        ]);
    }

    #[Route('/produits/{id}/supprimer', name: 'product_delete', methods: ['POST'])]
    public function productDelete(Product $product, EntityManagerInterface $em, Request $request): Response
    {
        if ($this->isCsrfTokenValid('delete' . $product->getId(), $request->request->get('_token'))) {
            $em->remove($product);
            $em->flush();
            $this->addFlash('success', 'Produit supprimé.');
        }
        return $this->redirectToRoute('admin_products');
    }

    // ---- Categories ----

    #[Route('/categories', name: 'categories')]
    public function categories(\App\Repository\CategoryRepository $repo): Response
    {
        return $this->render('admin/category/index.html.twig', [
            'categories' => $repo->findAll(),
        ]);
    }

    #[Route('/categories/nouvelle', name: 'category_new')]
    #[Route('/categories/{id}/modifier', name: 'category_edit')]
    public function categoryForm(
        Request $request,
        EntityManagerInterface $em,
        SluggerInterface $slugger,
        ?Category $category = null
    ): Response {
        $isNew = !$category;
        if ($isNew) $category = new Category();

        $form = $this->createForm(CategoryFormType::class, $category);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            if (!$category->getSlug()) {
                $category->setSlug(strtolower($slugger->slug($category->getName())));
            }
            $em->persist($category);
            $em->flush();

            $this->addFlash('success', $isNew ? 'Catégorie créée !' : 'Catégorie mise à jour !');
            return $this->redirectToRoute('admin_categories');
        }

        return $this->render('admin/category/form.html.twig', [
            'form'     => $form,
            'category' => $category,
            'isNew'    => $isNew,
        ]);
    }

    // ---- Orders ----

    #[Route('/commandes', name: 'orders')]
    public function orders(OrderRepository $repo, PaginatorInterface $paginator, Request $request): Response
    {
        $orders = $paginator->paginate(
            $repo->findBy([], ['createdAt' => 'DESC']),
            $request->query->getInt('page', 1),
            20
        );

        return $this->render('admin/order/index.html.twig', ['orders' => $orders]);
    }

    #[Route('/commandes/{id}', name: 'order_show')]
    public function orderShow(\App\Entity\Order $order): Response
    {
        return $this->render('admin/order/show.html.twig', ['order' => $order]);
    }

    #[Route('/commandes/{id}/statut', name: 'order_status', methods: ['POST'])]
    public function orderStatus(\App\Entity\Order $order, Request $request, EntityManagerInterface $em): Response
    {
        $order->setStatus($request->request->get('status'));
        $em->flush();
        $this->addFlash('success', 'Statut mis à jour.');
        return $this->redirectToRoute('admin_order_show', ['id' => $order->getId()]);
    }
}
