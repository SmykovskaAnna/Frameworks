<?php

namespace App\Controller;

use App\Entity\User;
use App\Service\Jwt;
use Doctrine\ORM\EntityManagerInterface;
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
    public function register(Request $request, EntityManagerInterface $em, UserPasswordHasherInterface $hasher, Jwt $jwt): JsonResponse
    {
        $data = json_decode($request->getContent(), true) ?? [];
        $email = filter_var($data['email'] ?? '', FILTER_VALIDATE_EMAIL);
        if (!$email || strlen($data['password'] ?? '') < 8) return new JsonResponse(['message' => 'Valid email and password (8+ characters) are required.'], 422);
        if ($em->getRepository(User::class)->findOneBy(['email' => $email])) return new JsonResponse(['message' => 'Email is already registered.'], 409);
        $user = (new User())->setEmail($email)->setRole('Client');
        $user->setPassword($hasher->hashPassword($user, $data['password']));
        $em->persist($user);
        $em->flush();
        return new JsonResponse(['token' => $jwt->issue($email, $user->getRole()), 'role' => $user->getRole()], 201);
    }

    #[Route('/login', methods: ['POST'])]
    public function login(Request $request, EntityManagerInterface $em, UserPasswordHasherInterface $hasher, Jwt $jwt): JsonResponse
    {
        $data = json_decode($request->getContent(), true) ?? [];
        $user = $em->getRepository(User::class)->findOneBy(['email' => $data['email'] ?? '']);
        if (!$user || !$hasher->isPasswordValid($user, $data['password'] ?? '')) return new JsonResponse(['message' => 'Invalid credentials.'], 401);
        return new JsonResponse(['token' => $jwt->issue($user->getEmail(), $user->getRole()), 'role' => $user->getRole(), 'expires_in' => 3600]);
    }
}
