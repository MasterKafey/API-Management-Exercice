<?php

namespace App\EventListener;

use App\Entity\Token;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\DependencyInjection\Attribute\Target;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;
use Symfony\Component\HttpKernel\Event\RequestEvent;
use Symfony\Component\RateLimiter\RateLimiterFactoryInterface;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;

#[AsEventListener(event: 'kernel.request')]
readonly class RequestListener
{
    public function __construct(
        #[Target('token_api')]
        private RateLimiterFactoryInterface $rateLimiter,
        private EntityManagerInterface      $entityManager
    )
    {

    }

    public function __invoke(RequestEvent $event): void
    {
        if (!$event->isMainRequest()) {
            return;
        }

        $apiKey = $event->getRequest()->headers->get('Authorization');

        if (null === $apiKey || !str_starts_with($apiKey, 'Bearer ')) {
            throw new AccessDeniedHttpException();
        }

        $value = substr($apiKey, 7);

        if (!$value) {
            throw new AccessDeniedHttpException();
        }

        $token = $this->entityManager->getRepository(Token::class)->findOneBy(['value' => $value]);

        if (null === $token) {
            throw new AccessDeniedHttpException();
        }

        $limiter = $this->rateLimiter->create('token_' . $value);
        if (!$limiter->consume()->isAccepted()) {
            throw new AccessDeniedHttpException();
        }
    }
}
