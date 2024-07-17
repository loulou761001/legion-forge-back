<?php

declare(strict_types=1);

namespace App\Command;

use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

#[AsCommand(name: 'app:run:predeploy')]
class BeforeDeploy extends Command
{
    protected function configure(): void
    {
        $this
          // configure an argument
            ->addArgument('gitMessage', InputArgument::REQUIRED, 'Message of the commit.');
    }

    /**
     * @throws \Exception
     */
    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $testResults = exec('php bin/console app:run:tests');
        dump('Results : ', $testResults);
        if (str_contains($testResults, 'Failures') || str_contains($testResults, 'Errors')) {
            $output->writeln('Tests not passed, deployment aborted');
            return Command::FAILURE;
        }
        $output->writeln('Tests passed!');
        $output->writeln('Commiting with the following message: ' . $input->getArgument('gitMessage'));
        exec('git add .');
        $message = '"' . $input->getArgument('gitMessage') . '"';
        exec('git commit -m ' . $message);
        exec('git push');
        return Command::SUCCESS;
    }
}
