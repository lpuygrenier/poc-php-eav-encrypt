<?php

namespace App\Command;

use App\Repository\PersonAttributeValueRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'delete-value',
    description: 'Delete a person attribute value by ID',
)]
class DeleteValueCommand extends Command
{
    public function __construct(private PersonAttributeValueRepository $valueRepository, private EntityManagerInterface $entityManager)
    {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this
            ->addArgument('id', InputArgument::REQUIRED, 'Value ID')
        ;
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        $id = $input->getArgument('id');

        $attributeValue = $this->valueRepository->find($id);

        if (!$attributeValue) {
            $io->error('Value not found.');
            return Command::FAILURE;
        }

        $this->entityManager->remove($attributeValue);
        $this->entityManager->flush();

        $io->success('Value deleted.');

        return Command::SUCCESS;
    }
}