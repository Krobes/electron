<?php

namespace Native\Electron\Traits;

use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\Filesystem\Path;

trait CopiesCertificateAuthority
{
    protected ?SymfonyStyle $io = null;

    protected function copyCertificateAuthorityCertificate(): void
    {
        try {
            $this->io?->section('Copying latest CA Certificate...');

            $phpBinaryDirectory = base_path('vendor/nativephp/php-bin/');

            $certificateFileName = 'cacert.pem';
            $certFilePath = Path::join($phpBinaryDirectory, $certificateFileName);

            if (! file_exists($certFilePath)) {
                $this->io?->warning('CA Certificate not found at '.$certFilePath.'. Skipping copy.');

                return;
            }

            $copied = copy(
                $certFilePath,
                Path::join(base_path('vendor/nativephp/electron/resources/js/resources'), $certificateFileName)
            );

            if (! $copied) {
                // It returned false, but doesn't give a reason why.
                throw new \Exception('copy() failed for an unknown reason.');
            }
        } catch (\Throwable $e) {
            $this->io?->error('Failed to copy CA Certificate: '.$e->getMessage());
        }
    }
}
