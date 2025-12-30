<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class AppTest extends Command
{
    protected $signature = 'app:test
        {--all : Run all tests}
        {--filter= : Specify a custom test filter}';

    protected $description = 'Run deployment sequence with testing options';

    public function handle()
    {
        $this->startDeploymentSequence();
        $this->runTestingPhase();
        $this->completeDeployment();
    }

    protected function startDeploymentSequence()
    {
        $this->call('queue:restart');
        $this->call('optimize:clear');
        $this->countdown('Starting tests in', 3);
    }

    protected function runTestingPhase()
    {
        $testCommand = $this->shouldRunAllTests()
            ? $this->getFullTestCommand()
            : $this->getFilteredTestCommand();

        $this->call('test', $testCommand);
    }

    protected function completeDeployment()
    {
        $this->call('optimize');
        $this->newLine();
        $this->info('Deployment completed successfully!');
    }

    protected function shouldRunAllTests(): bool
    {
        if ($this->option('all')) return true;
        if ($this->option('filter')) return false;

        return !$this->confirmInteractiveChoice();
    }

    protected function confirmInteractiveChoice(): bool
    {
        return $this->choice(
            'Which tests would you like to run?',
            ['All tests', 'Filtered test (PointTest)'],
            1
        ) === 'Filtered test (PointTest)';
    }

    protected function getFullTestCommand(): array
    {
        return ['--stop-on-failure' => true];
    }

    protected function getFilteredTestCommand(): array
    {
        return [
            '--filter' => $this->option('filter') ?: 'PointTest',
            '--stop-on-failure' => true
        ];
    }

    protected function countdown(string $message, int $seconds)
    {
        $this->info($message . " {$seconds}");

        foreach (range($seconds - 1, 1) as $remaining) {
            sleep(1);
            $this->info((string)$remaining);
        }

        sleep(1);
    }
}
