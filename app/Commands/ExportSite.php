<?php

namespace App\Commands;

use App\Controllers\Home;
use Config\Website;
use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;
use CodeIgniter\Files\FileCollection;

class ExportSite extends BaseCommand
{
    protected $group = 'Website';
    protected $name = 'site:export';
    protected $description = 'Render the landing page and copy public assets for static hosting.';

    public function run(array $params)
    {
        $destination = ROOTPATH . 'dist/';
        $assets = $destination . 'assets/';
        if (! is_dir($assets) && ! mkdir($assets, 0755, true)) {
            throw new \RuntimeException('Could not create the export directory.');
        }

        foreach (new FileCollection([FCPATH . 'assets']) as $file) {
            if (! copy($file->getRealPath(), $assets . $file->getFilename())) {
                throw new \RuntimeException('Could not export ' . $file->getFilename());
            }
        }

        if (! copy(FCPATH . 'favicon.ico', $destination . 'favicon.ico')) {
            throw new \RuntimeException('Could not export favicon.ico.');
        }

        $controller = new Home();
        foreach (array_keys(Website::POLICIES) as $slug) {
            $directory = $destination . $slug;
            if (! is_dir($directory) && ! mkdir($directory, 0755, true)) {
                throw new \RuntimeException('Could not create ' . $directory);
            }
            if (file_put_contents($directory . '/index.html', $controller->policy($slug)) === false) {
                throw new \RuntimeException('Could not export ' . $slug);
            }
        }
        if (file_put_contents($destination . 'index.html', $controller->index()) === false) {
            throw new \RuntimeException('Could not write index.html.');
        }
        CLI::write('Exported JobsLoot to dist/.', 'green');
    }
}
