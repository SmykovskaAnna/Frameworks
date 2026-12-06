<?php

namespace App\Controller;

use App\Entity\User;
use App\Repository\UserRepository;
use Lexik\Bundle\JWTAuthenticationBundle\Services\JWTTokenManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpKernel\Attribute\AsController;

#[AsController]
#[Route('/api/auth')]
class AuthController extends AbstractController
{
    #[Route('/register', methods: ['POST'])]
    public function register(Request $request, UserRepository $userRepository, UserPasswordHasherInterface $hasher, JWTTokenManagerInterface $jwt): JsonResponse
    {
        $data = json_decode($request->getContent(), true) ?? [];
        $email = filter_var($data['email'] ?? '', FILTER_VALIDATE_EMAIL);
        $password = $data['password'] ?? null;
        if (!$email || strlen($email) > 180 || !is_string($password) || strlen($password) < 8) {
            return new JsonResponse(['message' => 'Valid email and password (8+ characters) are required.'], 422);
        }
        if ($userRepository->findOneBy(['email' => $email]) !== null) {
            return new JsonResponse(['message' => 'Email is already registered.'], 409);
        }
        $user = (new User())->setEmail($email)->setRole('Client');
        $user->setPassword($hasher->hashPassword($user, $password));
        $userRepository->save($user);
        return new JsonResponse(['token' => $jwt->create($user), 'role' => $user->getRole()], 201);
    }
}
