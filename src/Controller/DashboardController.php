<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class DashboardController extends AbstractController
{
    #[Route('/dashboard', name: 'app_dashboard')]
    public function index(): Response
    {
        // In the future, you will fetch these from the database:
        // $score = $user->getScore();
        // $pendingModules = $scenarioRepository->countPending($user);

        return $this->render('dashboard/index.html.twig', [
            'user_score' => 1250,
            'streak_days' => 5,
        ]);
    }
}