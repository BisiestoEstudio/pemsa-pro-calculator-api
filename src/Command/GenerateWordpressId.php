<?php

namespace App\Command;

use Firebase\JWT\JWT;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\DependencyInjection\Attribute\Autowire;

#[AsCommand(name: 'app:wordpress:generate-user-id')]
class GenerateWordpressId extends Command
{
    public function __construct(
        #[Autowire('%app.wordpress.secret_key%')]
        private string $wordpressSecretKey
    ) {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $userId = 320;
        $payload = [
            'userId' => $userId,
            'iat' => time(),
            'exp' => time() + 60 * 60
        ];

        $jwt = JWT::encode($payload, $this->wordpressSecretKey, 'HS256');

        $output->writeln($jwt);
        return Command::SUCCESS;
    }
}
