<?php

namespace App\Command;

use App\Service\JsonImportService;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'app:import-json',
    description: 'Imports legacy JSON data into MariaDB using JsonImportService',
)]
class ImportJsonCommand extends Command
{
    public function __construct(
        private JsonImportService $jsonImportService,
        private string $projectDir
    ) {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this
            ->addArgument('filename', InputArgument::REQUIRED, 'JSON file name (relative to project root)')
            ->addArgument('slug', InputArgument::REQUIRED, 'Museum slug (unique identifier)');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        $filename = $input->getArgument('filename');
        $slug = $input->getArgument('slug');

        $jsonPath = $this->projectDir . '/' . $filename;

        if (!file_exists($jsonPath)) {
            $io->error("File $filename not found at path: $jsonPath");
            return Command::FAILURE;
        }

        $io->title("Starting Import: $slug");

        try {
            $jsonContent = file_get_contents($jsonPath);
            $data = json_decode($jsonContent, true);

            if (json_last_error() !== JSON_ERROR_NONE) {
                $io->error("Invalid JSON format: " . json_last_error_msg());
                return Command::FAILURE;
            }

            $io->text("Processing data and persisting to database...");

            // Appel au service
            $this->jsonImportService->importFullJson($data, $slug);

            $io->success("Import of '$filename' for Museum '$slug' completed successfully!");
            return Command::SUCCESS;

        } catch (\Exception $e) {
            $io->error("An error occurred during import: " . $e->getMessage());
            return Command::FAILURE;
        }
    }
}