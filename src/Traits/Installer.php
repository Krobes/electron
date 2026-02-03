<?php

namespace Native\Electron\Traits;

use Symfony\Component\Console\Style\SymfonyStyle;

trait Installer
{
    use ExecuteCommand;

    protected ?SymfonyStyle $io = null;

    protected function installNPMDependencies(bool $force, ?string $installer = 'npm', bool $withoutInteraction = false): void
    {
        $shouldPrompt = $force || $withoutInteraction;

        if ($shouldPrompt || $this->io->confirm('Would you like to install the NativePHP NPM dependencies?', true)) {
            $this->io->note('Installing NPM dependencies (This may take a while)...');

            if (! $installer) {
                $this->installDependencies(withoutInteraction: $withoutInteraction);
            } else {
                $this->installDependencies(installer: $installer, withoutInteraction: $withoutInteraction);
            }
            $this->output->newLine();
        }
    }

    protected function installDependencies(?string $installer = null, bool $withoutInteraction = false): void
    {
        [$installer, $command] = $this->getInstallerAndCommand(installer: $installer);

        $this->io->note("Installing NPM dependencies using the {$installer} package manager...");
        $this->executeCommand(command: $command, withoutInteraction: $withoutInteraction);
    }

    protected function getInstallerAndCommand(?string $installer, $type = 'install'): array
    {
        $commands = $this->getCommandArrays(type: $type);
        $installer = $this->getInstaller(installer: $installer);

        return [$installer, $commands[$installer]];
    }

    protected function getInstaller(string $installer): int|string
    {
        if (! array_key_exists($installer, $this->getCommandArrays())) {
            $this->io->error("Invalid installer ** {$installer} ** provided.");
            $keys = array_keys($this->getCommandArrays());
            $techs = implode(', ', $keys);
            $installer = $this->io->choice('Choose one of the following installers: '.$techs, $keys, 0);
        }

        return $installer;
    }
}
