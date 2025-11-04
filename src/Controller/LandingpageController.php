<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class LandingpageController extends AbstractController
{
    #[Route('/landingpage', name: 'app_landingpage')]
    public function index(): Response
    {
        return $this->render('landingpage/index.html.twig', [
            'controller_name' => 'LandingpageController',
        ]);
    }
    
    #[Route('/about', name: 'about')]
    public function about(): Response
    {
        return $this->render('landingpage/about.html.twig', [
            'controller_name' => 'LandingpageController',
        ]);
    }
    
    #[Route('/gallery', name: 'gallery')]
    public function gallery(): Response
    {
        return $this->render('landingpage/gallery.html.twig', [
            'controller_name' => 'LandingpageController',
        ]);
    }
    
    #[Route('/contact', name: 'contact')]
    public function contact(): Response
    {
        return $this->render('landingpage/contact.html.twig', [
            'controller_name' => 'LandingpageController',
        ]);
    }
}
