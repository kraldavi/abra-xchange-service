<?php

namespace App\Cron;

use App\Xchange\Model\PingModel;
use App\Xchange\Model\VendorPrepayModel;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

class TestXchangeApiCommand extends Command
{
    private PingModel $pingModel;

    private VendorPrepayModel $vendorPrepayModel;

    public function __construct(PingModel $pingModel, VendorPrepayModel $vendorPrepayModel)
    {
        parent::__construct();
        $this->pingModel = $pingModel;
        $this->vendorPrepayModel = $vendorPrepayModel;
    }

    protected function configure()
    {
        $this->setName('app:test-xchange-api')
            ->setDescription('Verifies Xchange connectivity (ping) and checks whether the SKU requires prepay')
            ->addArgument(
                'sku',
                InputArgument::OPTIONAL,
                'Xchange internal SKU',
                '1527-66'
            );
    }

    protected function execute(InputInterface $input, OutputInterface $output)
    {
        $sku = (string) $input->getArgument('sku');

        $output->writeln('<info>Xchange API test</info>');
        $output->writeln('');

        if (!$this->runPing($output)) {
            return 1;
        }

        $output->writeln('');
        $output->writeln(sprintf('Prepay check for SKU: <comment>%s</comment>', $sku));

        try {
            $prepayRequired = $this->vendorPrepayModel->isPrepayRequired($sku);
        } catch (\Throwable $e) {
            $output->writeln('<error>VendorPrepay failed: ' . $e->getMessage() . '</error>');
            return 1;
        }

        if ($prepayRequired) {
            $output->writeln('<comment>Product requires prepayment (prepay).</comment>');
        } else {
            $output->writeln('<info>Product does not require payment at reservation time.</info>');
        }

        return 0;
    }

    private function runPing(OutputInterface $output): bool
    {
        try {
            $ping = $this->pingModel->getPingInfo();

            if (!$ping['ok']) {
                $output->writeln('<error>Ping failed: ' . $ping['message'] . '</error>');
                return false;
            }

            $output->writeln('<info>Ping OK:</info> ' . $ping['message']);
            return true;
        } catch (\Throwable $e) {
            $output->writeln('<error>Ping failed: ' . $e->getMessage() . '</error>');
            return false;
        }
    }
}
