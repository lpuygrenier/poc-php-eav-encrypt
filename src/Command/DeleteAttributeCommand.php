<?php

namespace App\Command;

use App\Repository\PersonAttributeRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'delete-attribute',
    description: 'Delete a person attribute by ID',
)]
class DeleteAttributeCommand extends Command
{
    public function __construct(private PersonAttributeRepository $attributeRepository, private EntityManagerInterface $entityManager)
    {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this
            ->addArgument('id', InputArgument::REQUIRED, 'Attribute ID')
        ;
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        $id = $input->getArgument('id');

        $attribute = $this->attributeRepository->find($id);

        if (!$attribute) {
            $io->error('Attribute not found.');
            return Command::FAILURE;
        }

        $this->entityManager->remove($attribute);
        $this->entityManager->flush();

        $io->success('Attribute deleted.');

        return Command::SUCCESS;
    }
}