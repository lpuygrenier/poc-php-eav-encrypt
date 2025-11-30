<?php

namespace App\Command;

use App\Entity\PersonAttributeValue;
use App\Repository\PersonAttributeRepository;
use App\Repository\PersonRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'create-value',
    description: 'Create a new person attribute value',
)]
class CreateValueCommand extends Command
{
    public function __construct(
        private PersonRepository $personRepository,
        private PersonAttributeRepository $attributeRepository,
        private EntityManagerInterface $entityManager
    ) {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this
            ->addArgument('person-id', InputArgument::REQUIRED, 'Person ID')
            ->addArgument('attribute-id', InputArgument::REQUIRED, 'Attribute ID')
            ->addArgument('value', InputArgument::REQUIRED, 'Value')
        ;
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        $personId = $input->getArgument('person-id');
        $attributeId = $input->getArgument('attribute-id');
        $value = $input->getArgument('value');

        $person = $this->personRepository->find($personId);
        if (!$person) {
            $io->error('Person not found.');
            return Command::FAILURE;
        }

        $attribute = $this->attributeRepository->find($attributeId);
        if (!$attribute) {
            $io->error('Attribute not found.');
            return Command::FAILURE;
        }

        $attributeValue = new PersonAttributeValue();
        $attributeValue->setPerson($person);
        $attributeValue->setAttribute($attribute);
        $attributeValue->setValue($value);

        $this->entityManager->persist($attributeValue);
        $this->entityManager->flush();

        $io->success('Value created with ID: ' . $attributeValue->getId());

        return Command::SUCCESS;
    }
}