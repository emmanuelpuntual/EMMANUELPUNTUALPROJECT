<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class LandingpageController extends AbstractController
{
    #[Route('/landingpage', name: 'home')]
    public function home(): Response
    {
        return $this->render('landingpage/index.html.twig', [
        ]);
    }

    #[Route('/about', name: 'about')]
    public function about(): Response
    {
        return $this->render('landingpage/about.html.twig', [

        ]);
    }
    
     #[Route('/products', name: 'products')]
    public function products(): Response
    {
        return $this->render('landingpage/products.html.twig', [

        ]);
    }
    #[Route('/contact', name: 'contact')]
    public function contact(): Response
    {
        return $this->render('landingpage/contact.html.twig', [

        ]);
    }

    #[Route('/shop', name: 'shop')]
    public function shop(): Response
    {
        return $this->render('landingpage/shop.html.twig', [

        ]);
    }

}



