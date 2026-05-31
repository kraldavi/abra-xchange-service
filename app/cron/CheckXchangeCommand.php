<?php

namespace App\Cron;

use App\Service\XchangeFulfillmentService;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Tracy\Debugger;

class CheckXchangeCommand extends Command
{
    private XchangeFulfillmentService $fulfillmentService;

    public function __construct(XchangeFulfillmentService $fulfillmentService)
    {
        parent::__construct();
        $this->fulfillmentService = $fulfillmentService;
    }

    protected function configure()
    {
        $this->setName('app:check-xchange')
            ->setDescription('Checks stock cards and purchases licenses via Xchange');
    }

    protected function execute(InputInterface $input, OutputInterface $output)
    {
        Debugger::log('Process started', 'info');
        $output->writeln('<info>Starting Xchange check…</info>');

        try {
            $this->fulfillmentService->run();
            Debugger::log('Process completed', 'info');
            $output->writeln('<info>Done.</info>');
            return 0;
        } catch (\Throwable $e) {
            Debugger::log('Error: ' . $e->getMessage(), 'error');
            $output->writeln('<error>Error: ' . $e->getMessage() . '</error>');
            return 1;
        }
    }
}
