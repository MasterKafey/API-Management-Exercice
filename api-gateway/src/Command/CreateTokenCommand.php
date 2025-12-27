<?php

namespace App\Command;

use App\Entity\Token;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

#[AsCommand('app:token:create')]
class CreateTokenCommand extends Command
{
    public function __construct(
        private readonly EntityManagerInterface $entityManager,
    )
    {
        parent::__construct();
    }

    public function execute(InputInterface $input, OutputInterface $output): int
    {
        $token = new Token()
            ->setValue(bin2hex(random_bytes(16)));

        $this->entityManager->persist($token);
        $this->entityManager->flush();

        return Command::SUCCESS;
    }
}
