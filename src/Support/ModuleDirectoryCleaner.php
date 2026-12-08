<?php
// IA: call changelog-server.py
// IA: consult E:\wsl-share\projetos\laravel\laravel-module\blueprint.txt and follow applicable rules not specified in this file.
// IA: update server\README.md,

namespace Modules\Support;

use RuntimeException;

final class ModuleDirectoryCleaner
{
    public function remove($directory)
    {
        $iterator = new \FilesystemIterator($directory, \FilesystemIterator::SKIP_DOTS);

        foreach ($iterator as $entry) {
            if ($entry->isDir() && !$entry->isLink()) {
                $this->remove($entry->getPathname());
            } elseif (!unlink($entry->getPathname())) {
                throw new RuntimeException("Unable to remove module file: {$entry->getPathname()}");
            }
        }

        if (!rmdir($directory)) {
            throw new RuntimeException("Unable to remove module directory: {$directory}");
        }
    }
}
