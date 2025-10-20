<?php

namespace App\Command;

use App\Repository\SectionRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Uid\Uuid;

#[AsCommand(name: 'app:generate-section-uuid')]
class GenerateSectionUuid extends Command
{
    public function __construct(private SectionRepository $sectionRepository, private EntityManagerInterface $em)
    {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        // $page = 0;
        // do {
        //     $sections = $this->sectionRepository->findBy([], null, 100, ($page) * 100);
        //     foreach ($sections as $section) {
        //         $uuid4 = Uuid::v4();
        //         $refSection = new ReflectionObject($section);
        //         $refUuid = $refSection->getProperty('uuid');
        //         $refUuid->setAccessible(true);
        //         $refUuid->setValue($section, $uuid4);
        //     }
        //     $output->writeln(sprintf('%d', $page));
        //     $this->em->flush();
        //     $page++;
        // } while (\count($sections) > 0);
        $page = 0;
        $limit = 100;
        $connection = $this->em->getConnection();
        do {
            $offset = $page * 100;
            $sql = "SELECT id FROM section LIMIT {$offset},{$limit}";
            $statement = $connection->prepare($sql);
            $result = $statement->executeQuery();
            $count = 0;
            while (($row = $result->fetchAssociative()) !== false) {
                $uuid = Uuid::v4();
                $updateStatement = $connection->prepare("UPDATE section SET uuid = ? WHERE id = ?");
                $binary = $uuid->toBinary();
                $updateStatement->bindParam(1, $binary);
                $updateStatement->bindParam(2, $row['id']);
                $updateStatement->executeStatement();
                $count++;
            }
            $page++;
        } while ($count > 0);


        return Command::SUCCESS;
    }
}
