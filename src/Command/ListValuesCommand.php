<?php

namespace App\Command;

use App\Repository\PersonAttributeValueRepository;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'list-values',
    description: 'List all person attribute values',
)]
class ListValuesCommand extends Command
{
    public function __construct(private PersonAttributeValueRepository $valueRepository)
    {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);

        $values = $this->valueRepository->findAll();

        if (empty($values)) {
            $io->note('No values found.');
            return Command::SUCCESS;
        }

        $table = $io->createTable();
        $table->setHeaders(['ID', 'Person ID', 'Attribute Name', 'Value']);

        foreach ($values as $val) {
            $table->addRow([
                $val->getId(),
                $val->getPerson()->getId(),
                $val->getAttribute()->getAttributeName(),
                $val->getValue() ?: 'N/A',
            ]);
        }

        $table->render();

        return Command::SUCCESS;
    }
}