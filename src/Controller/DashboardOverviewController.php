<?php

namespace App\Controller;

use App\Repository\ProductsRepository;
use App\Repository\CategoriesRepository;
use App\Repository\UsersRepository; // ✅ Import UsersRepository
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class DashboardOverviewController extends AbstractController
{
    #[Route('/dashboard/overview', name: 'app_dashboard_overview')]
    public function index(
        ProductsRepository $productsRepository,
        CategoriesRepository $categoriesRepository,
        UsersRepository $usersRepository // ✅ Inject UsersRepository
    ): Response {
        // ✅ Get total counts dynamically
        $totalProducts = $productsRepository->count([]);
        $totalCategories = $categoriesRepository->count([]);
        $totalUsers = $usersRepository->count([]); // ✅ Actual number of users
        $latestProducts = $productsRepository->findBy([], ['id' => 'DESC'], 5);

        return $this->render('dashboard_overview/index.html.twig', [
            'totalProducts' => $totalProducts,
            'totalCategories' => $totalCategories,
            'totalUsers' => $totalUsers, // ✅ use real user count
            'totalRevenue' => 0,
            'latestProducts' => $latestProducts,
        ]);
    }
}
