<?php

namespace App\Command;

use App\Repository\PersonRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'delete-person',
    description: 'Delete a person entity by ID',
)]
class DeletePersonCommand extends Command
{
    public function __construct(private PersonRepository $personRepository, private EntityManagerInterface $entityManager)
    {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this
            ->addArgument('id', InputArgument::REQUIRED, 'Person ID')
        ;
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        $id = $input->getArgument('id');

        $person = $this->personRepository->find($id);

        if (!$person) {
            $io->error('Person not found.');
            return Command::FAILURE;
        }

        $this->entityManager->remove($person);
        $this->entityManager->flush();

        $io->success('Person deleted.');

        return Command::SUCCESS;
    }
}