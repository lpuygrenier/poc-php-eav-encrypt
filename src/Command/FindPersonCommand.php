<?php

namespace App\Command;

use App\Repository\PersonRepository;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'find-person',
    description: 'Display person values by ID',
)]
class FindPersonCommand extends Command
{
    public function __construct(private PersonRepository $personRepository)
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

        $io->title('Person ID: ' . $person->getId());

        foreach ($person->getAttributeValues() as $av) {
            $attribute = $av->getAttribute();
            $value = $av->getValue();
            $io->text($attribute->getAttributeName() . ': ' . ($value ? $value : 'N/A'));
        }

        return Command::SUCCESS;
    }
}
