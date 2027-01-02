<?php

namespace App\Command;

use Symfony\Component\Console\Attribute\Argument;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Attribute\Option;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'app:hello-world',
    description: 'Show Hello World',
)]
class HelloWorldCommand{
    public function __invoke(
        SymfonyStyle $io,
        #[Argument('Argument description')] string $arg = '',
        #[Option('Option description')] bool $enable = false,
    ): int {
        $io->note(sprintf('The value of $arg is: %s', var_export($arg, true)));
        $io->note(sprintf('The value of $enable is: %s', var_export($enable, true)));

        $io->success('Command finalizado com xuxexuuu!!!');

        return Command::SUCCESS;
    }
}
