<?php

declare(strict_types=1);

use Illuminate\Contracts\Http\Kernel;
use Illuminate\Http\Request;

$basePath = dirname(__DIR__);
$outputPath = $basePath.'/dist';
$staticOrigin = 'https://static-export.invalid';
$pages = [
    '/' => 'index.html',
    '/profil' => 'profil.html',
    '/skema-tuk' => 'skema-tuk.html',
    '/syarat-alur' => 'syarat-alur.html',
    '/layanan' => 'layanan.html',
    '/faq-kontak' => 'faq-kontak.html',
];

require $basePath.'/vendor/autoload.php';

if (is_dir($outputPath)) {
    $files = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($outputPath, FilesystemIterator::SKIP_DOTS),
        RecursiveIteratorIterator::CHILD_FIRST,
    );

    foreach ($files as $file) {
        if ($file->isDir() && ! $file->isLink()) {
            rmdir($file->getPathname());
        } else {
            unlink($file->getPathname());
        }
    }

    rmdir($outputPath);
}

if (! mkdir($outputPath, 0755, true) && ! is_dir($outputPath)) {
    throw new RuntimeException('Direktori output statis tidak dapat dibuat.');
}

$publicPath = $basePath.'/public';
$publicFiles = new RecursiveIteratorIterator(
    new RecursiveDirectoryIterator($publicPath, FilesystemIterator::SKIP_DOTS),
);

foreach ($publicFiles as $file) {
    if (! $file->isFile()) {
        continue;
    }

    $relativePath = substr($file->getPathname(), strlen($publicPath) + 1);

    if (
        $relativePath === 'index.php'
        || $relativePath === '.htaccess'
        || $relativePath === 'hot'
        || $relativePath === 'fonts-manifest.dev.json'
        || str_starts_with($relativePath, 'storage'.DIRECTORY_SEPARATOR)
    ) {
        continue;
    }

    $destination = $outputPath.DIRECTORY_SEPARATOR.$relativePath;
    $destinationDirectory = dirname($destination);

    if (! is_dir($destinationDirectory) && ! mkdir($destinationDirectory, 0755, true) && ! is_dir($destinationDirectory)) {
        throw new RuntimeException('Direktori aset statis tidak dapat dibuat.');
    }

    if (! copy($file->getPathname(), $destination)) {
        throw new RuntimeException('Aset statis tidak dapat disalin: '.$relativePath);
    }
}

$app = require $basePath.'/bootstrap/app.php';
$kernel = $app->make(Kernel::class);

foreach ($pages as $routePath => $filename) {
    $request = Request::create($staticOrigin.$routePath, 'GET');
    $response = $kernel->handle($request);

    if ($response->getStatusCode() !== 200) {
        throw new RuntimeException('Halaman gagal dirender: '.$routePath.' (HTTP '.$response->getStatusCode().')');
    }

    $html = $response->getContent();

    if (! is_string($html)) {
        throw new RuntimeException('Konten halaman tidak valid: '.$routePath);
    }

    $html = preg_replace('/<meta\s+name="csrf-token"[^>]*>\s*/i', '', $html) ?? $html;

    if ($routePath === '/layanan') {
        $notice = '<div class="registration-card" role="note"><strong>Formulir tidak aktif pada versi GitHub Pages.</strong><p>Pendaftaran dan pelacakan status tidak dapat memproses atau menyimpan data di situs statis ini.</p></div>';
        $html = preg_replace_callback(
            '/<form\b[^>]*>.*?<\/form>/is',
            static fn (): string => $notice,
            $html,
            -1,
            $formCount,
        ) ?? $html;

        if ($formCount !== 2) {
            throw new RuntimeException('Formulir layanan yang diharapkan tidak ditemukan untuk ekspor statis.');
        }
    } elseif (preg_match('/<form\b/i', $html) === 1) {
        throw new RuntimeException('Halaman statis berisi formulir yang belum dinonaktifkan: '.$routePath);
    }

    foreach ($pages as $internalPath => $staticFilename) {
        if ($internalPath === '/') {
            continue;
        }

        $html = str_replace($staticOrigin.$internalPath, './'.$staticFilename, $html);
    }

    $html = str_replace($staticOrigin, './', $html);
    $destination = $outputPath.DIRECTORY_SEPARATOR.$filename;

    if (file_put_contents($destination, $html) === false) {
        throw new RuntimeException('Halaman statis tidak dapat ditulis: '.$filename);
    }

    $kernel->terminate($request, $response);
}

if (file_put_contents($outputPath.'/.nojekyll', '') === false) {
    throw new RuntimeException('File .nojekyll tidak dapat dibuat.');
}
