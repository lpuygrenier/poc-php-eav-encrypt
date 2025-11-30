<?php

namespace App\Command;

use App\Entity\Person;
use App\Entity\PersonAttribute;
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
    name: 'import-data',
    description: 'Import data from JSON file',
)]
class ImportDataCommand extends Command
{
    public function __construct(
        private EntityManagerInterface $entityManager,
        private PersonAttributeRepository $attributeRepository,
        private PersonRepository $personRepository
    ) {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this
            ->addArgument('file', InputArgument::REQUIRED, 'Path to JSON file')
        ;
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        $filePath = $input->getArgument('file');

        if (!file_exists($filePath)) {
            $io->error('File not found: ' . $filePath);
            return Command::FAILURE;
        }

        $jsonContent = file_get_contents($filePath);
        $data = json_decode($jsonContent, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            $io->error('Invalid JSON: ' . json_last_error_msg());
            return Command::FAILURE;
        }

        if (!isset($data['attributes']) || !isset($data['persons'])) {
            $io->error('JSON must contain "attributes" and "persons" keys.');
            return Command::FAILURE;
        }

        // Create attributes and store name => id mapping
        $attributeMap = [];
        foreach ($data['attributes'] as $attr) {
            $attribute = new PersonAttribute();
            $attribute->setAttributeName($attr['name']);
            $attribute->setAttributeType($attr['type']);
            $attribute->setIsEncrypted($attr['encrypted'] ?? false);
            $attribute->setIsRequired($attr['required'] ?? false);
            $attribute->setDefaultValue($attr['default'] ?? null);

            $this->entityManager->persist($attribute);
            $this->entityManager->flush();

            $attributeMap[$attr['name']] = $attribute->getId();
            $io->writeln('Created attribute: ' . $attr['name'] . ' with ID: ' . $attribute->getId());
        }

        // Create persons and their values
        foreach ($data['persons'] as $personData) {
            $person = new Person();
            $this->entityManager->persist($person);
            $this->entityManager->flush();
            $personId = $person->getId();
            $io->writeln('Created person with ID: ' . $personId);

            foreach ($personData['values'] as $valueData) {
                $attrName = $valueData['attribute_name'];
                if (!isset($attributeMap[$attrName])) {
                    $io->error('Attribute not found: ' . $attrName);
                    return Command::FAILURE;
                }
                $attrId = $attributeMap[$attrName];
                $value = $valueData['value'];

                $personEntity = $this->personRepository->find($personId);
                $attribute = $this->attributeRepository->find($attrId);

                $attributeValue = new PersonAttributeValue();
                $attributeValue->setPerson($personEntity);
                $attributeValue->setAttribute($attribute);
                $attributeValue->setValue($value);

                $this->entityManager->persist($attributeValue);
                $this->entityManager->flush();

                $io->writeln('Added value: ' . $value . ' for attribute: ' . $attrName);
            }
        }

        $io->success('Data imported successfully.');

        return Command::SUCCESS;
    }
}
