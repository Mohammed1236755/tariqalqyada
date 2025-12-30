<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class ExportJob implements ShouldQueue
{
    use Queueable, InteractsWithQueue, SerializesModels, Dispatchable;

    public $timeout = 3600; // Maximum time for job execution.

    public function __construct(
        private $exportClass, // Dynamically passed export class.
        private int $batchStart, // Starting point for the batch of data.
        private int $batchSize, // Number of records in a batch.
        private string $masterFilePath, // Path to the master file.
        private ?object $downloadable = null, // Optional object to track progress.
        private ?Array $filters = [], // Optional object to track progress.
        private int $progress = 0, // Initial progress percentage.
        private ?Array $models = [], // Optional object to track progress.
    ) {}

    /**
     * Handle the job execution.
     */
    public function handle()
    {
        $this->logInfo('Starting ExportJob job.');
        ini_set('memory_limit', '-1'); // Increase memory limit to handle large datasets.

        // Check if the master file exists before proceeding.
        if (!$this->fileExists($this->masterFilePath)) {
            $this->logError("Master file does not exist: public/{$this->masterFilePath}");
            return;
        }

        $this->logInfo('Master file found. Generating temporary file path.');
        $tempFilePath = $this->generateTempFilePath(); // Generate a temporary file path.

        $this->logInfo('Storing exported data to temporary file.');
        $this->storeExportedData($tempFilePath); // Export data to the temporary file.

        $this->logInfo('Loading spreadsheets for merging.');
        $tempSpreadsheet = $this->loadSpreadsheet($tempFilePath); // Load the temporary spreadsheet.
        $masterSpreadsheet = $this->loadSpreadsheet($this->masterFilePath); // Load the master spreadsheet.

        $this->logInfo('Merging data from temporary file to master file.');
        $this->mergeData($tempSpreadsheet, $masterSpreadsheet); // Merge data from temp to master file.

        $this->logInfo('Saving updated master spreadsheet.');
        $this->saveSpreadsheet($masterSpreadsheet, $this->masterFilePath); // Save the updated master file.

        $this->logInfo('Deleting temporary file.');
        Storage::delete($tempFilePath); // Delete the temporary file after processing.

        $this->logInfo('Updating progress.');
        $this->updateProgress(); // Update the progress for tracking.

        $this->logInfo("ExportJob job completed successfully for batch {$this->batchStart}.");

        sleep(3); // Optional delay for throttling.
    }

    /**
     * Check if a file exists in the storage.
     */
    private function fileExists(string $filePath): bool
    {
        $this->logInfo("Checking if file exists: public/{$filePath}");
        return Storage::exists('public/' . $filePath);
    }

    /**
     * Log an error message to the daily log channel.
     */
    private function logError(string $message): void
    {
        Log::channel('daily')->error($message);
    }

    /**
     * Log an informational mess
     * age to the daily log channel.
     */
    private function logInfo(string $message): void
    {
        Log::channel('daily')->info($message);
    }

    /**
     * Generate a unique temporary file path for batch export.
     */
    private function generateTempFilePath(): string
    {
        $tempFilePath = 'exports/temp_batch_' . uniqid() . '.xlsx';
        $this->logInfo("Generated temporary file path: {$tempFilePath}");
        return $tempFilePath;
    }

    /**
     * Store exported data into a temporary file using the export class.
     */
    private function storeExportedData(string $tempFilePath): void
    {
        // Resolve and validate the dynamically passed export class.
        $this->logInfo('Resolving export class for data storage.');
        $exportInstance = is_string($this->exportClass)
            ? app($this->exportClass, ['filters' => $this->filters ?? [],'models' => $this->models, 'batchStart' => $this->batchStart, 'batchSize' => $this->batchSize])
            : $this->exportClass;

        if (!method_exists($exportInstance, 'store')) {
            $errorMessage = "The provided export class does not have a 'store' method.";
            $this->logError($errorMessage);
            throw new \InvalidArgumentException($errorMessage);
        }

        $this->logInfo("Exporting data to temporary file: {$tempFilePath}");
        $exportInstance->store($tempFilePath, 'public');
    }

    /**
     * Load a spreadsheet from a specified file path.
     */
    private function loadSpreadsheet(string $filePath): \PhpOffice\PhpSpreadsheet\Spreadsheet
    {
        $this->logInfo("Loading spreadsheet from file: public/{$filePath}");
        return IOFactory::load(Storage::path('public/' . $filePath));
    }

    /**
     * Merge data from the temporary spreadsheet into the master spreadsheet.
     */
    private function mergeData(
        \PhpOffice\PhpSpreadsheet\Spreadsheet $tempSpreadsheet,
        \PhpOffice\PhpSpreadsheet\Spreadsheet $masterSpreadsheet
    ): void {
        $tempSheet = $tempSpreadsheet->getActiveSheet(); // Get the active sheet from the temp file.
        $masterSheet = $masterSpreadsheet->getActiveSheet(); // Get the active sheet from the master file.

        $currentRow = $masterSheet->getHighestRow() + 1; // Determine where to append data.
        $this->logInfo("Starting data merge at row {$currentRow}.");

        for ($row = 2; $row <= $tempSheet->getHighestRow(); $row++) {
            // Extract data from the temp file row by row.
            $rowData = $tempSheet->rangeToArray("A{$row}:{$tempSheet->getHighestColumn()}{$row}", null, true, true, true);
            $masterSheet->fromArray($rowData[$row], null, "A{$currentRow}"); // Append data to the master file.
            $this->logInfo("Merged row {$row} into master file at row {$currentRow}.");
            $currentRow++;
        }
    }

    /**
     * Save the updated spreadsheet to the specified file path.
     */
    private function saveSpreadsheet(
        \PhpOffice\PhpSpreadsheet\Spreadsheet $spreadsheet,
        string $filePath
    ): void {
        $this->logInfo("Saving updated spreadsheet to: public/{$filePath}");
        $writer = new Xlsx($spreadsheet);
        $writer->save(Storage::path('public/' . $filePath));
    }

    /**
     * Update the progress percentage for tracking purposes.
     */
    private function updateProgress(): void
    {
        if ($this->downloadable) {
            $this->logInfo("Updating progress to {$this->progress}%.");
            $this->downloadable->percentage = $this->progress < 100 ? $this->progress : 99;
            $this->downloadable->save();
        }
    }
}
