<?php

namespace Native\Electron\Traits;

use Symfony\Component\Console\Style\SymfonyStyle;

trait Developer
{
    use ExecuteCommand;

    protected ?SymfonyStyle $io = null;

    protected function runDeveloper(string $installer, bool $skip_queue, bool $withoutInteraction = false): void
    {
        [$installer, $command] = $this->getInstallerAndCommand(installer: $installer, type: 'dev');

        $this->io->note("Running the dev script with {$installer}...");

        $this->executeCommand(
            command: $command,
            skip_queue: $skip_queue,
            type: 'serve',
            withoutInteraction: $withoutInteraction
        );
    }
}
