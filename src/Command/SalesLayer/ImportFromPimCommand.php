<?php

namespace App\Command\SalesLayer;

use App\Model\Shared\ImportFromSalesLayerException;
use App\Service\Import\ImportFromPim;
use CuyZ\Valinor\Mapper\MappingError;
use CuyZ\Valinor\Mapper\Tree\Message\Messages;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use Throwable;

#[AsCommand(name: 'app:pim:import')]
class ImportFromPimCommand extends Command
{
    public function __construct(private ImportFromPim $importFromPim)
    {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this->addOption('ignoreMappingErrors', null, InputOption::VALUE_NONE);
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $ignoreMappingErrors = $input->getOption('ignoreMappingErrors');
        try {
            ($this->importFromPim)($ignoreMappingErrors);
        } catch (ImportFromSalesLayerException $importFromSalesLayerException) {
            $previousException = $importFromSalesLayerException->getPrevious();
            if ($previousException instanceof MappingError) {
                $messages = Messages::flattenFromNode(
                    $previousException->node()
                );
                $errorMessages = $messages->errors();
                foreach ($errorMessages as $message) {
                    $output->writeln($message->node()->path());
                    $output->writeln($message);
                }
            } else {
                $output->writeln($importFromSalesLayerException->getMessage());
            }
            $json = json_encode($importFromSalesLayerException->json);
            if ($json !== false) {
                $output->writeln($json);
            } else {
                $output->writeln('Invalid json');
            }
            return Command::FAILURE;
        } catch (Throwable $t) {
            $output->writeln($t->getTraceAsString());
            $output->writeln($t->getMessage());
            return Command::FAILURE;
        }
        $output->writeln('Success');
        return Command::SUCCESS;
    }
}
