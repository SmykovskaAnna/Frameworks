<?php

namespace App\Security;

use App\Entity\User;
use App\Service\Jwt;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Exception\AuthenticationException;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Component\Security\Http\Authenticator\AbstractAuthenticator;
use Symfony\Component\Security\Http\Authenticator\Passport\Badge\UserBadge;
use Symfony\Component\Security\Http\Authenticator\Passport\SelfValidatingPassport;
use Symfony\Component\Security\Http\EntryPoint\AuthenticationEntryPointInterface;

class JwtAuthenticator extends AbstractAuthenticator implements AuthenticationEntryPointInterface
{
    public function __construct(private Jwt $jwt, private EntityManagerInterface $entityManager) {}

    public function supports(Request $request): ?bool { return $request->headers->has('Authorization'); }

    public function authenticate(Request $request): SelfValidatingPassport
    {
        $value = $request->headers->get('Authorization', '');
        if (!preg_match('/^Bearer\s+(.+)$/i', $value, $matches)) throw new AuthenticationException('Missing bearer token.');
        $claims = $this->jwt->decode($matches[1]);
        if (!$claims || !isset($claims['sub'])) throw new AuthenticationException('Invalid or expired token.');
        return new SelfValidatingPassport(new UserBadge($claims['sub'], function (string $email): UserInterface {
            return $this->entityManager->getRepository(User::class)->findOneBy(['email' => $email])
                ?? throw new AuthenticationException('User not found.');
        }));
    }

    public function onAuthenticationSuccess(Request $request, TokenInterface $token, string $firewallName): ?Response { return null; }
    public function onAuthenticationFailure(Request $request, AuthenticationException $exception): ?Response
    {
        return new JsonResponse(['message' => 'Unauthorized'], 401);
    }

    public function start(Request $request, ?AuthenticationException $authException = null): Response
    {
        return new JsonResponse(['message' => 'Bearer token required'], 401);
    }
}
