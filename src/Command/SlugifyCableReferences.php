<?php

namespace App\Command;

use App\Entity\Cable;
use App\Repository\CableRepository;
use Doctrine\ORM\EntityManagerInterface;
use ReflectionObject;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\String\Slugger\SluggerInterface;

#[AsCommand(name: 'app:cable:slugify-references')]
class SlugifyCableReferences extends Command
{
    public function __construct(
        private CableRepository $cableRepository,
        private EntityManagerInterface $em,
        private SluggerInterface $slugger
    ) {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        foreach ($this->cableRepository->findAll() as $cable) {
            $reference = Cable::calculateReference($cable->getManufacturer(), $cable->getName(), $cable->getConductingSection());
            $refCable = new ReflectionObject($cable);
            $refReference = $refCable->getProperty('reference');
            $refReference->setAccessible(true);
            $refReference->setValue($cable, $reference);
        }
        $this->em->flush();
        return Command::SUCCESS;
    }
}
