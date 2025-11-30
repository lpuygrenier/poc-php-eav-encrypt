<?php

namespace App\Command;

use App\Entity\PersonAttribute;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'create-attribute',
    description: 'Create a new person attribute',
)]
class CreateAttributeCommand extends Command
{
    public function __construct(private EntityManagerInterface $entityManager)
    {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this
            ->addArgument('name', InputArgument::REQUIRED, 'Attribute name')
            ->addArgument('type', InputArgument::REQUIRED, 'Attribute type')
            ->addOption('encrypted', null, InputOption::VALUE_NONE, 'Mark as encrypted')
            ->addOption('required', null, InputOption::VALUE_NONE, 'Mark as required')
            ->addArgument('default', InputArgument::OPTIONAL, 'Default value')
        ;
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        $name = $input->getArgument('name');
        $type = $input->getArgument('type');
        $encrypted = $input->getOption('encrypted');
        $required = $input->getOption('required');
        $default = $input->getArgument('default');

        $attribute = new PersonAttribute();
        $attribute->setAttributeName($name);
        $attribute->setAttributeType($type);
        $attribute->setIsEncrypted($encrypted);
        $attribute->setIsRequired($required);
        $attribute->setDefaultValue($default);

        $this->entityManager->persist($attribute);
        $this->entityManager->flush();

        $io->success('Attribute created with ID: ' . $attribute->getId());

        return Command::SUCCESS;
    }
}