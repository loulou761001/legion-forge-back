<?php

declare(strict_types=1);

namespace App\Command;

use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

#[AsCommand(name: 'app:fix')]
class InsightFix extends Command
{
  protected function execute(InputInterface $input, OutputInterface $output): int
  {
    exec('php -d memory_limit=2000M ./vendor/bin/phpinsights analyse ./src/Service ./src/Form ./src/DataFixtures ./src/Repository ./src/Controller ./src/Command --fix');
    return Command::SUCCESS;
  }
}
