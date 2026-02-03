<?php

namespace Native\Electron\Traits;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Process;
use Symfony\Component\Console\Style\SymfonyStyle;

trait HasPreAndPostProcessing
{
    protected ?SymfonyStyle $io = null;

    public function preProcess(): void
    {
        $config = collect(config('nativephp.prebuild'));

        if ($config->isEmpty()) {
            return;
        }

        $this->io?->section('Running pre-process commands...');

        $this->runProcess($config);

        $this->io?->success('Pre-process commands completed.');
    }

    public function postProcess(): void
    {
        $config = collect(config('nativephp.postbuild'));

        if ($config->isEmpty()) {
            return;
        }

        $this->io?->section('Running post-process commands...');

        $this->runProcess($config);

        $this->io?->success('Post-process commands completed.');
    }

    private function runProcess(Collection $configCommands): void
    {
        $configCommands->each(function ($command) {
            $this->io?->note("Running command: {$command}");

            if (is_array($command)) {
                $command = implode(' && ', $command);
            }

            $result = Process::path(base_path())
                ->timeout(300)
                ->tty(\Symfony\Component\Process\Process::isTtySupported())
                ->run($command, function (string $type, string $output) {
                    echo $output;
                });

            if (! $result->successful()) {
                $this->io?->error("Command failed: {$command}");

                return;
            }

            $this->io?->note("Command successful: {$command}");
        });
    }
}
