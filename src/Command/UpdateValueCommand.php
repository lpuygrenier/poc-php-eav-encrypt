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
    name: 'update-value',
    description: 'Update a person attribute value by ID',
)]
class UpdateValueCommand extends Command
{
    public function __construct(private PersonAttributeValueRepository $valueRepository, private EntityManagerInterface $entityManager)
    {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this
            ->addArgument('id', InputArgument::REQUIRED, 'Value ID')
            ->addArgument('value', InputArgument::REQUIRED, 'New value')
        ;
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        $id = $input->getArgument('id');
        $value = $input->getArgument('value');

        $attributeValue = $this->valueRepository->find($id);

        if (!$attributeValue) {
            $io->error('Value not found.');
            return Command::FAILURE;
        }

        $attributeValue->setValue($value);
        $this->entityManager->flush();

        $io->success('Value updated.');

        return Command::SUCCESS;
    }
}