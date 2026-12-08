<?php
// IA: call changelog-server.py
// IA: consult E:\wsl-share\projetos\laravel\laravel-module\blueprint.txt and follow applicable rules not specified in this file.


namespace Tests\Unit;

use FilesystemIterator;
use InvalidArgumentException;
use Modules\ModuleMake\Core\Services\ModuleMakeGenerator;
use PHPUnit\Framework\TestCase;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;

class ModuleMakeGeneratorTest extends TestCase
{
    private string $temporaryDirectory;

    private string $modulePath;

    private ModuleMakeGenerator $generator;

    protected function setUp(): void
    {
        $this->temporaryDirectory = sys_get_temp_dir().DIRECTORY_SEPARATOR.'module-make-'.bin2hex(random_bytes(8));
        $modulesPath = $this->temporaryDirectory.DIRECTORY_SEPARATOR.'modules';
        $this->modulePath = $modulesPath.DIRECTORY_SEPARATOR.'Billing';
        mkdir($this->modulePath, 0755, true);
        mkdir($this->modulePath.DIRECTORY_SEPARATOR.'core', 0755, true);
        file_put_contents(
            $this->modulePath.DIRECTORY_SEPARATOR.'module.json',
            json_encode(['name' => 'Billing', 'enabled' => true], JSON_THROW_ON_ERROR),
        );

        $packageRoot = dirname(__DIR__, 2);
        $frameworkStubsPath = $packageRoot.DIRECTORY_SEPARATOR
            .'vendor'.DIRECTORY_SEPARATOR.'laravel'.DIRECTORY_SEPARATOR.'framework'
            .DIRECTORY_SEPARATOR.'src'.DIRECTORY_SEPARATOR.'Illuminate'.DIRECTORY_SEPARATOR
            .'Foundation'.DIRECTORY_SEPARATOR.'Console'.DIRECTORY_SEPARATOR.'stubs';
        $bootstrapDirectory = $this->temporaryDirectory.DIRECTORY_SEPARATOR.'bootstrap';
        mkdir($bootstrapDirectory, 0755, true);
        $bootstrapProvidersPath = $bootstrapDirectory.DIRECTORY_SEPARATOR.'providers.php';
        file_put_contents($bootstrapProvidersPath, "<?php\n\nreturn [\n];\n");

        $this->generator = new ModuleMakeGenerator(
            $modulesPath,
            $packageRoot.DIRECTORY_SEPARATOR.'stubs',
            $frameworkStubsPath,
            $bootstrapProvidersPath,
        );
    }

    protected function tearDown(): void
    {
        if (is_dir($this->temporaryDirectory)) {
            foreach (new RecursiveIteratorIterator(
                new RecursiveDirectoryIterator($this->temporaryDirectory, FilesystemIterator::SKIP_DOTS),
                RecursiveIteratorIterator::CHILD_FIRST,
            ) as $entry) {
                $entry->isDir() ? rmdir($entry->getPathname()) : unlink($entry->getPathname());
            }

            rmdir($this->temporaryDirectory);
        }
    }

    public function test_it_generates_module_classes_from_the_project_stubs(): void
    {
        $path = $this->generator->generate('service', 'Billing', 'Invoices/InvoiceService');

        self::assertSame(
            $this->temporaryDirectory.DIRECTORY_SEPARATOR.'modules'.DIRECTORY_SEPARATOR.'Billing'
                .DIRECTORY_SEPARATOR.'core'.DIRECTORY_SEPARATOR.'Services'.DIRECTORY_SEPARATOR.'Invoices'
                .DIRECTORY_SEPARATOR.'InvoiceService.php',
            $path,
        );
        self::assertStringContainsString('namespace Modules\\Billing\\Core\\Services\\Invoices;', file_get_contents($path));
        self::assertStringContainsString('class InvoiceService', file_get_contents($path));
    }

    public function test_it_generates_views_and_migrations_inside_the_module(): void
    {
        $viewPath = $this->generator->generate('view', 'Billing', 'invoices.show');
        $migrationPath = $this->generator->generate('migration', 'Billing', 'create_invoices_table', [
            'create' => 'invoices',
        ]);

        self::assertFileExists($viewPath);
        self::assertStringContainsString('Generated module view', file_get_contents($viewPath));
        $migration = file_get_contents($migrationPath);
        self::assertStringContainsString("Schema::create('invoices'", $migration);
        self::assertStringContainsString("\$table->uuid('invoice_id')->primary();", $migration);
        self::assertStringContainsString(
            '// IA: FIELD: PK(id|uuid) = <singular_table_name>_id UUID',
            $migration,
        );
        self::assertStringContainsString(
            '// IA: FIELD FKS: = cd_<singular_referenced_table_name>',
            $migration,
        );
        self::assertStringStartsWith(
            $this->temporaryDirectory.DIRECTORY_SEPARATOR.'modules'.DIRECTORY_SEPARATOR.'Billing'
                .DIRECTORY_SEPARATOR.'database'.DIRECTORY_SEPARATOR.'migrations'.DIRECTORY_SEPARATOR,
            $migrationPath,
        );
    }

    public function test_it_normalizes_camel_case_migration_names_to_snake_case(): void
    {
        $path = $this->generator->generate('migration', 'Billing', 'createInvoicesTable', [
            'create' => 'invoices',
        ]);

        self::assertMatchesRegularExpression(
            '/^\d{4}_\d{2}_\d{2}_\d{6}_create_invoices_table\.php$/',
            basename($path),
        );
    }

    public function test_generated_models_keep_the_primary_and_foreign_key_conventions(): void
    {
        $path = $this->generator->generate('model', 'Billing', 'Invoices/Invoice');
        $contents = file_get_contents($path);

        self::assertStringContainsString(
            '// IA: FIELD: PK(id|uuid) = <singular_table_name>_id UUID',
            $contents,
        );
        self::assertStringContainsString(
            '// IA: FIELD FKS: = cd_<singular_referenced_table_name>',
            $contents,
        );
        self::assertStringContainsString("protected \$primaryKey = 'invoice_id';", $contents);
        self::assertStringNotContainsString('PRESERVE DADOS E ATUALIZE FOREIGN KEYS', $contents);
    }

    public function test_every_registered_generator_resolves_its_stub_placeholders(): void
    {
        $generators = [
            'cast' => ['inbound' => true],
            'channel' => [],
            'class' => [],
            'command' => [],
            'component' => [],
            'controller' => ['api' => true],
            'enum' => ['backed' => 'string'],
            'event' => [],
            'exception' => [],
            'factory' => [],
            'interface' => [],
            'job' => ['queued' => true],
            'job-middleware' => [],
            'listener' => ['queued' => true],
            'mail' => ['markdown' => true],
            'middleware' => [],
            'model' => ['factory' => true],
            'notification' => ['markdown' => true],
            'policy' => ['model' => 'GeneratedPolicyModel'],
            'provider' => [],
            'request' => [],
            'resource' => ['collection' => true],
            'rule' => ['implicit' => true],
            'scope' => [],
            'seeder' => [],
            'service' => [],
            'test' => ['unit' => true],
            'trait' => [],
            'view' => [],
        ];

        foreach ($generators as $type => $options) {
            $path = $this->generator->generate($type, 'Billing', 'Generated'.str_replace('-', '', ucwords($type, '-')), $options);
            self::assertFileExists($path, "Generator {$type} did not create its file.");
            self::assertDoesNotMatchRegularExpression('/\{\{\s*[^}]+\s*\}\}/', file_get_contents($path));
            if ($type === 'provider') {
                self::assertStringContainsString(
                    DIRECTORY_SEPARATOR.'Providers'.DIRECTORY_SEPARATOR,
                    $path,
                );
            } elseif ($type === 'view') {
                self::assertStringContainsString(
                    DIRECTORY_SEPARATOR.'resources'.DIRECTORY_SEPARATOR.'views'.DIRECTORY_SEPARATOR,
                    $path,
                );
            } else {
                self::assertStringContainsString(
                    DIRECTORY_SEPARATOR.'core'.DIRECTORY_SEPARATOR,
                    $path,
                );
            }
            token_get_all(file_get_contents($path), TOKEN_PARSE);
        }

        foreach ([
            'cache-table',
            'notifications-table',
            'queue-batches-table',
            'queue-failed-table',
            'queue-table',
            'session-table',
        ] as $type) {
            $path = $this->generator->generate($type, 'Billing', null);
            self::assertFileExists($path);
            token_get_all(file_get_contents($path), TOKEN_PARSE);
        }

        $migration = $this->generator->generate(
            'migration',
            'Billing',
            'create_generated_records_table',
            ['create' => 'generated_records'],
        );
        self::assertFileExists($migration);
        token_get_all(file_get_contents($migration), TOKEN_PARSE);
    }

    public function test_it_registers_generated_providers_like_make_provider(): void
    {
        $path = $this->generator->generate('provider', 'Billing', 'BillingServiceProvider');

        self::assertFileExists($path);
        self::assertStringContainsString(
            'ModuleCoreAutoloader::registerProviderModule($this)',
            file_get_contents($path),
        );
        $bootstrapProviders = file_get_contents(
            $this->temporaryDirectory.DIRECTORY_SEPARATOR.'bootstrap'.DIRECTORY_SEPARATOR.'providers.php',
        );
        self::assertStringContainsString('Modules\\Billing\\Providers\\BillingServiceProvider::class,', $bootstrapProviders);
    }

    public function test_generating_an_observer_registers_it_in_the_module_provider(): void
    {
        $providerDirectory = $this->modulePath.DIRECTORY_SEPARATOR.'Providers';
        mkdir($providerDirectory, 0755, true);
        $providerPath = $providerDirectory.DIRECTORY_SEPARATOR.'BillingServiceProvider.php';
        file_put_contents($providerPath, "<?php\n\nnamespace Modules\\Billing\\Providers;\n\nuse Illuminate\\Support\\ServiceProvider;\n\nclass BillingServiceProvider extends ServiceProvider\n{\n    protected array \$observers = [];\n\n    public function boot(): void\n    {\n        foreach (\$this->observers as \$model => \$observer) {\n            \$model::observe(\$observer);\n        }\n    }\n}\n");

        $observerPath = $this->generator->generate(
            'observer',
            'Billing',
            'InvoiceObserver',
            ['model' => 'Invoice'],
        );

        $observerContents = file_get_contents($observerPath);
        foreach ([
            'creating',
            'created',
            'updating',
            'updated',
            'saving',
            'saved',
            'deleting',
            'deleted',
            'restoring',
            'restored',
            'forceDeleting',
            'forceDeleted',
        ] as $event) {
            self::assertStringContainsString("public function {$event}(Invoice \$invoice): void", $observerContents);
            self::assertStringContainsString("parent::{$event}(\$invoice);", $observerContents);
        }
        self::assertStringContainsString('use Modules\\Billing\\Core\\Models\\Invoice;', $observerContents);
        token_get_all($observerContents, TOKEN_PARSE);

        $contents = file_get_contents($providerPath);
        self::assertStringContainsString('Modules\\Billing\\Core\\Models\\Invoice::class => Modules\\Billing\\Core\\Observers\\InvoiceObserver::class,', $contents);
        self::assertStringContainsString('foreach ($this->observers as $model => $observer)', $contents);
    }

    public function test_it_rejects_invalid_names_and_nonexistent_modules(): void
    {
        try {
            $this->generator->generate('service', 'Billing', '../Unsafe');
            self::fail('Path traversal in generated class names must be rejected.');
        } catch (InvalidArgumentException $exception) {
            self::assertStringContainsString('valid PHP identifier', $exception->getMessage());
        }

        $this->expectException(InvalidArgumentException::class);
        $this->generator->generate('service', 'Unknown', 'ExampleService');
    }

    public function test_it_rejects_existing_files_unless_force_is_requested(): void
    {
        $path = $this->generator->generate('service', 'Billing', 'InvoiceService');

        try {
            $this->generator->generate('service', 'Billing', 'InvoiceService');
            self::fail('Existing files must not be overwritten by default.');
        } catch (InvalidArgumentException) {
            self::assertFileExists($path);
        }

        $this->generator->generate('service', 'Billing', 'InvoiceService', ['force' => true]);
        self::assertFileExists($path);
    }

    public function test_generators_create_their_required_companion_files(): void
    {
        $controller = $this->generator->generate('controller', 'Billing', 'InvoiceController', [
            'model' => 'Invoice',
        ]);
        $apiController = $this->generator->generate('controller', 'Billing', 'PaymentController', [
            'api' => true,
            'model' => 'Payment',
        ]);
        $component = $this->generator->generate('component', 'Billing', 'Forms/SubmitButton');
        $mail = $this->generator->generate('mail', 'Billing', 'InvoiceMail');
        $model = $this->generator->generate('model', 'Billing', 'Invoice', ['factory' => true]);

        self::assertFileExists($controller);
        $modelContents = file_get_contents($model);
        self::assertStringContainsString("protected \$primaryKey = 'invoice_id';", $modelContents);
        self::assertStringContainsString("protected \$table = 'invoices';", $modelContents);
        token_get_all($modelContents, TOKEN_PARSE);
        $controllerContents = file_get_contents($controller);
        self::assertStringContainsString('Modules\\Billing\\Core\\Http\\Requests\\StoreInvoiceRequest', $controllerContents);
        self::assertStringContainsString('Modules\\Billing\\Core\\Http\\Requests\\UpdateInvoiceRequest', $controllerContents);
        token_get_all($controllerContents, TOKEN_PARSE);
        token_get_all(file_get_contents($apiController), TOKEN_PARSE);
        self::assertFileExists($this->modulePath.DIRECTORY_SEPARATOR.'core'.DIRECTORY_SEPARATOR.'Http'.DIRECTORY_SEPARATOR.'Requests'.DIRECTORY_SEPARATOR.'StoreInvoiceRequest.php');
        self::assertFileExists($this->modulePath.DIRECTORY_SEPARATOR.'core'.DIRECTORY_SEPARATOR.'Http'.DIRECTORY_SEPARATOR.'Requests'.DIRECTORY_SEPARATOR.'UpdateInvoiceRequest.php');
        self::assertFileExists($this->modulePath.DIRECTORY_SEPARATOR.'core'.DIRECTORY_SEPARATOR.'Http'.DIRECTORY_SEPARATOR.'Requests'.DIRECTORY_SEPARATOR.'StorePaymentRequest.php');
        self::assertFileExists($this->modulePath.DIRECTORY_SEPARATOR.'core'.DIRECTORY_SEPARATOR.'Http'.DIRECTORY_SEPARATOR.'Requests'.DIRECTORY_SEPARATOR.'UpdatePaymentRequest.php');
        self::assertFileExists($this->modulePath.DIRECTORY_SEPARATOR.'resources'.DIRECTORY_SEPARATOR.'views'.DIRECTORY_SEPARATOR.'components'.DIRECTORY_SEPARATOR.'forms'.DIRECTORY_SEPARATOR.'submit-button.blade.php');
        self::assertFileExists($this->modulePath.DIRECTORY_SEPARATOR.'resources'.DIRECTORY_SEPARATOR.'views'.DIRECTORY_SEPARATOR.'emails'.DIRECTORY_SEPARATOR.'invoice-mail.blade.php');
        self::assertFileExists($this->modulePath.DIRECTORY_SEPARATOR.'core'.DIRECTORY_SEPARATOR.'Database'.DIRECTORY_SEPARATOR.'Factories'.DIRECTORY_SEPARATOR.'InvoiceFactory.php');
        self::assertStringContainsString(
            '\\Modules\\Billing\\Core\\Database\\Factories\\InvoiceFactory::new()',
            $modelContents,
        );
    }

    public function test_nested_model_factories_stay_under_the_core_namespace(): void
    {
        $modelPath = $this->generator->generate('model', 'Billing', 'Invoices/Invoice', ['factory' => true]);
        $factoryPath = $this->modulePath.DIRECTORY_SEPARATOR.'core'.DIRECTORY_SEPARATOR.'Database'
            .DIRECTORY_SEPARATOR.'Factories'.DIRECTORY_SEPARATOR.'Invoices'
            .DIRECTORY_SEPARATOR.'InvoiceFactory.php';

        self::assertFileExists($modelPath);
        self::assertFileExists($factoryPath);
        self::assertStringContainsString(
            '\\Modules\\Billing\\Core\\Database\\Factories\\Invoices\\InvoiceFactory::new()',
            file_get_contents($modelPath),
        );
        self::assertStringContainsString(
            'namespace Modules\\Billing\\Core\\Database\\Factories\\Invoices;',
            file_get_contents($factoryPath),
        );
    }
}
