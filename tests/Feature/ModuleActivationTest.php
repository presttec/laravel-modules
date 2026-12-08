<?php
// IA: call changelog-server.py
// IA: consult E:\wsl-share\projetos\laravel\laravel-module\blueprint.txt and follow applicable rules not specified in this file.

namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Tests\TestCase;

class ModuleActivationTest extends TestCase
{
    use RefreshDatabase;

    private string $manifestPath;

    private ?string $originalManifest = null;

    protected function setUp(): void
    {
        parent::setUp();

        $this->manifestPath = base_path('modules/MobileMessage/module.json');
        $contents = file_get_contents($this->manifestPath);
        $this->assertNotFalse($contents);
        $this->originalManifest = $contents;
    }

    protected function tearDown(): void
    {
        if ($this->originalManifest !== null) {
            file_put_contents($this->manifestPath, $this->originalManifest, LOCK_EX);
            Artisan::call('route:clear');
        }

        parent::tearDown();
    }

    public function test_admin_dashboard_lists_enabled_and_disabled_modules_without_open_links(): void
    {
        $this->actingAs($this->makeUser('admin'))
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Modules')
            ->assertSee('<h2>Mobile Message</h2>', false)
            ->assertSee('OAuth')
            ->assertSee('Activate')
            ->assertSee('Deactivate')
            ->assertSee('<h2>CRM</h2>', false)
            ->assertDontSee('<h2>CustomCRM</h2>', false)
            ->assertDontSee('Open dashboard')
            ->assertSee(route('admin.modules.activation.update', ['module' => 'MobileMessage']), false);
    }

    public function test_admin_can_activate_and_deactivate_a_module_in_its_manifest(): void
    {
        $admin = $this->makeUser('admin');
        $url = route('admin.modules.activation.update', ['module' => 'MobileMessage']);

        $this->actingAs($admin)
            ->patch($url, ['enabled' => '0'])
            ->assertRedirect(route('admin.dashboard'));

        $manifest = json_decode(file_get_contents($this->manifestPath), true, 512, JSON_THROW_ON_ERROR);
        $this->assertFalse($manifest['enabled']);
        $this->assertTrue($manifest['is_app']);

        $this->patch($url, ['enabled' => '1'])
            ->assertRedirect(route('admin.dashboard'));

        $manifest = json_decode(file_get_contents($this->manifestPath), true, 512, JSON_THROW_ON_ERROR);
        $this->assertTrue($manifest['enabled']);
        $this->assertTrue($manifest['is_app']);
    }

    public function test_non_admin_cannot_toggle_module_activation(): void
    {
        $before = file_get_contents($this->manifestPath);
        $user = $this->makeUser('user');

        $this->actingAs($user)
            ->patch(route('admin.modules.activation.update', ['module' => 'MobileMessage']), [
                'enabled' => '0',
            ])
            ->assertForbidden();

        $this->assertSame($before, file_get_contents($this->manifestPath));
    }

    private function makeUser(string $roleName): User
    {
        $role = Role::query()->firstOrCreate(['name' => $roleName]);

        return User::query()->create([
            'name' => 'Module activation test user',
            'email' => $roleName.'-module-test@example.test',
            'password' => 'test-password',
            'role_id' => $role->getKey(),
        ]);
    }
}
