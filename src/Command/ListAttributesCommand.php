<?php

namespace App\Command;

use App\Repository\PersonAttributeRepository;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'list-attributes',
    description: 'List all person attributes',
)]
class ListAttributesCommand extends Command
{
    public function __construct(private PersonAttributeRepository $attributeRepository)
    {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);

        $attributes = $this->attributeRepository->findAll();

        if (empty($attributes)) {
            $io->note('No attributes found.');
            return Command::SUCCESS;
        }

        $table = $io->createTable();
        $table->setHeaders(['ID', 'Name', 'Type', 'Encrypted', 'Required', 'Default']);

        foreach ($attributes as $attr) {
            $table->addRow([
                $attr->getId(),
                $attr->getAttributeName(),
                $attr->getAttributeType(),
                $attr->isEncrypted() ? 'Yes' : 'No',
                $attr->isRequired() ? 'Yes' : 'No',
                $attr->getDefaultValue() ?: 'N/A',
            ]);
        }

        $table->render();

        return Command::SUCCESS;
    }
}