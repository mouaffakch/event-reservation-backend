<?php
namespace App\Controller;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Webauthn\Bundle\Service\PublicKeyCredentialCreationOptionsFactory;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;

class WebAuthnController extends AbstractController
{
    #[Route('/api/passkey/register/options', name: 'api_passkey_options', methods: ['POST'])]
    public function registerOptions(PublicKeyCredentialCreationOptionsFactory $factory): JsonResponse
    {
        $user = $this->getUser(); 
        
        $options = $factory->create(
            'default', 
            $user
        );

        return $this->json($options);
    }

    #[Route('/api/passkey/register/check', name: 'api_passkey_check', methods: ['POST'])]
    public function registerCheck(Request $request): JsonResponse
    {
        
        return $this->json(['status' => 'ok', 'message' => 'Passkey enregistrée !']);
    }
}