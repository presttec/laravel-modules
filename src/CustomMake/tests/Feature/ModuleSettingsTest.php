<?php
// IA: call changelog-server.py
// IA: consult E:\wsl-share\projetos\laravel\laravel-module\blueprint.txt and follow applicable rules not specified in this file.


namespace Modules\CustomMake\Tests;

use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class ModuleSettingsTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function admin_can_update_module_metadata_settings(): void
    {
        $role = Role::query()->firstOrCreate(['name' => 'admin']);
        $admin = User::factory()->create(['role_id' => $role->getKey()]);
        $manifestPath = base_path('modules/CustomMake/module.json');
        $originalManifest = file_get_contents($manifestPath);
        $this->assertIsString($originalManifest);
        $settings = json_decode($originalManifest, true, 512, JSON_THROW_ON_ERROR);

        try {
            $this->actingAs($admin)
                ->get(route('modules.make.admin.settings.index'))
                ->assertOk()
                ->assertViewIs('custom-make::admin.settings.index')
                ->assertSee('Font Awesome icon classes');

            $this->actingAs($admin)
                ->put(route('modules.make.admin.settings.update'), [
                    'description' => 'CustomMake settings test',
                    'enabled' => (int) $settings['enabled'],
                    'icon' => $settings['icon'],
                    'showWeb' => (int) $settings['showWeb'],
                    'showClient' => (int) $settings['showClient'],
                    'showSideBarClient' => (int) $settings['showSideBarClient'],
                ])
                ->assertRedirect(route('modules.make.admin.settings.index'))
                ->assertSessionHas('status');

            $updated = json_decode(
                (string) file_get_contents($manifestPath),
                true,
                512,
                JSON_THROW_ON_ERROR,
            );
            $this->assertSame('CustomMake settings test', $updated['description']);
            $this->assertSame($settings['icon'], $updated['icon']);
            $this->assertSame($settings['name'], $updated['name']);
        } finally {
            file_put_contents($manifestPath, $originalManifest);
        }
    }
}
