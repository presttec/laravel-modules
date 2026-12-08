<?php
// IA: call changelog-server.py
// IA: consult E:\wsl-share\projetos\laravel\laravel-module\blueprint.txt and follow applicable rules not specified in this file.


namespace Tests\Unit;

use App\Support\MakeServiceGenerator;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

class MakeServiceGeneratorTest extends TestCase
{
    private string $temporaryDirectory;

    protected function setUp(): void
    {
        $this->temporaryDirectory = sys_get_temp_dir().DIRECTORY_SEPARATOR.'make-service-'.bin2hex(random_bytes(8));
        mkdir($this->temporaryDirectory, 0755, true);
    }

    protected function tearDown(): void
    {
        if (is_dir($this->temporaryDirectory)) {
            foreach (new \RecursiveIteratorIterator(
                new \RecursiveDirectoryIterator($this->temporaryDirectory, \FilesystemIterator::SKIP_DOTS),
                \RecursiveIteratorIterator::CHILD_FIRST,
            ) as $entry) {
                $entry->isDir() ? rmdir($entry->getPathname()) : unlink($entry->getPathname());
            }

            rmdir($this->temporaryDirectory);
        }
    }

    public function test_it_generates_a_service_from_the_stub(): void
    {
        $stubPath = $this->temporaryDirectory.DIRECTORY_SEPARATOR.'service.stub';
        file_put_contents($stubPath, "<?php\nnamespace {{ namespace }};\nclass {{ class }} {}\n");
        $servicesPath = $this->temporaryDirectory.DIRECTORY_SEPARATOR.'Services';
        $generator = new MakeServiceGenerator($servicesPath, $stubPath);

        $servicePath = $generator->generate('PaymentService');

        self::assertSame($servicesPath.DIRECTORY_SEPARATOR.'PaymentService.php', $servicePath);
        self::assertSame(
            "<?php\nnamespace App\\Services;\nclass PaymentService {}\n",
            file_get_contents($servicePath),
        );
    }

    public function test_it_rejects_invalid_and_existing_service_names(): void
    {
        $stubPath = $this->temporaryDirectory.DIRECTORY_SEPARATOR.'service.stub';
        file_put_contents($stubPath, "<?php\nclass {{ class }} {}\n");
        $generator = new MakeServiceGenerator(
            $this->temporaryDirectory.DIRECTORY_SEPARATOR.'Services',
            $stubPath,
        );

        try {
            $generator->generate('../Invalid');
            self::fail('An invalid PHP class name should be rejected.');
        } catch (InvalidArgumentException) {
            self::assertDirectoryDoesNotExist(dirname($this->temporaryDirectory).DIRECTORY_SEPARATOR.'Invalid');
        }

        $generator->generate('PaymentService');

        $this->expectException(InvalidArgumentException::class);
        $generator->generate('PaymentService');
    }
}
