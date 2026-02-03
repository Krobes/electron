<?php

namespace Native\Electron\Traits;

use Symfony\Component\Console\Style\SymfonyStyle;

trait OsAndArch
{
    protected ?SymfonyStyle $io = null;
    // Available OS in Build and Publish commands
    protected function getAvailableOs(): array
    {
        return $this->availableOs;
    }

    protected function getDefaultOs(): string
    {
        return match (PHP_OS_FAMILY) {
            'Windows' => 'win',
            'Darwin' => 'mac',
            'Linux' => 'linux',
            default => 'all',
        };
    }

    protected function selectOs(?string $os): string
    {
        $os = $os ?? false;
        if (! in_array($this->argument('os'), $this->getAvailableOs()) || ! $os) {
            $os = $this->io->choice(
                'Please select the operating system to build for',
                $this->getAvailableOs(),
                $this->getDefaultOs()
            );
        }

        return $os;
    }

    /**
     * Get Arch for selected os
     *
     * Make this dynamic at some point
     */
    protected function getArchitectureForOs(string $os): array
    {
        $archs = match ($os) {
            'win' => ['x64'],
            'mac' => ['x86', 'arm64'],
            'linux' => ['x64'],
            default => throw new \InvalidArgumentException('Invalid OS'),
        };

        return [...$archs, 'all'];
    }

    // Depends on the currenty available php executables
    protected function selectArchitectureForOs(string $os, ?string $arch): string
    {
        $arch = $arch ?? false;
        if (! in_array($this->argument('arch'), ($a = $this->getArchitectureForOs($os))) || ! $arch) {
            $arch = $this->io?->choice(
                'Please select Processor Architecture',
                $a,
                'all'
            );
        }

        return $arch;
    }
}
