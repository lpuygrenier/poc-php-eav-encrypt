<?php

namespace App\Command;

use App\Repository\PersonAttributeRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'update-attribute',
    description: 'Update a person attribute by ID',
)]
class UpdateAttributeCommand extends Command
{
    public function __construct(private PersonAttributeRepository $attributeRepository, private EntityManagerInterface $entityManager)
    {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this
            ->addArgument('id', InputArgument::REQUIRED, 'Attribute ID')
            ->addOption('name', null, InputOption::VALUE_REQUIRED, 'New attribute name')
            ->addOption('type', null, InputOption::VALUE_REQUIRED, 'New attribute type')
            ->addOption('encrypted', null, InputOption::VALUE_NONE, 'Mark as encrypted')
            ->addOption('not-encrypted', null, InputOption::VALUE_NONE, 'Mark as not encrypted')
            ->addOption('required', null, InputOption::VALUE_NONE, 'Mark as required')
            ->addOption('not-required', null, InputOption::VALUE_NONE, 'Mark as not required')
            ->addOption('default', null, InputOption::VALUE_REQUIRED, 'New default value')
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

        if ($name = $input->getOption('name')) {
            $attribute->setAttributeName($name);
        }
        if ($type = $input->getOption('type')) {
            $attribute->setAttributeType($type);
        }
        if ($input->getOption('encrypted')) {
            $attribute->setIsEncrypted(true);
        }
        if ($input->getOption('not-encrypted')) {
            $attribute->setIsEncrypted(false);
        }
        if ($input->getOption('required')) {
            $attribute->setIsRequired(true);
        }
        if ($input->getOption('not-required')) {
            $attribute->setIsRequired(false);
        }
        if ($input->getOption('default') !== null) {
            $attribute->setDefaultValue($input->getOption('default'));
        }

        $this->entityManager->flush();

        $io->success('Attribute updated.');

        return Command::SUCCESS;
    }
}