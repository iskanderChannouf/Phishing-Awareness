<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class QuizController extends AbstractController
{
    #[Route('/quiz/{id}', name: 'app_quiz_show')]
    public function show(int $id): Response
    {
        // Mocking a specific Scenario for demonstration
        // In a real app: $scenario = $scenarioRepository->find($id);

        $scenario = [
            'id' => $id,
            'subject' => 'Urgent: Account Suspension Notice',
            'sender_name' => 'Support Team',
            'sender_email' => 'security@paypaI-service-alert.com',
            'sender_is_external' => true,
            'date' => 'Oct 24, 2023, 09:41 AM',
            'logo_text' => 'PayPaI',
            'body_greeting' => 'Dear Customer,',
            'body_intro' => 'We have noticed suspicious activity on your account related to a transaction of $499.99 USD.',
            'body_action' => 'To prevent permanent suspension, you are required to verify your identity immediately.',
            'body_urgency' => 'If you do not verify within 24 hours, your account will be locked.',
            'copyright' => 'Copyright © 1999-2023 PayPaI. All rights reserved.',
        ];

        return $this->render('quiz/show.html.twig', [
            'scenario' => $scenario,
            'user_score' => 1250 // Passed for the navbar
        ]);
    }
}