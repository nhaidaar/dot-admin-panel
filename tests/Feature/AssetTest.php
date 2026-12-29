<?php

namespace Tests\Feature;

use App\Models\Location;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use RuntimeException;
use Tests\TestCase;

class AssetTest extends TestCase
{
    use RefreshDatabase;

    private function failDatabaseWrites(): void
    {
        DB::beforeExecuting(function ($sql) {
            if (preg_match('/^(insert|update|delete) /i', $sql)) {
                throw new QueryException('testing', $sql, [], new RuntimeException('Database read-only'));
            }
        });
    }

    public function test_failed_insert_keeps_the_form_input(): void
    {
        $this->actingAs(User::factory()->create());
        $room = Location::create(['name' => 'Gudang']);
        $this->failDatabaseWrites();

        $this->from('/assets/create')->post('/assets', [
            'code' => 'K01',
            'name' => 'Kursi',
            'location_id' => $room->id,
            'condition' => 'Baik',
        ])->assertRedirect('/assets/create')->assertSessionMissing('success');

        $this->get('/assets/create')->assertSeeText('Aset gagal ditambahkan.')
            ->assertSee('value="K01"', false)->assertDontSee('Database read-only');
    }

    public function test_failed_update_keeps_the_unsaved_changes_in_the_edit_form(): void
    {
        $this->actingAs(User::factory()->create());
        $room = Location::create(['name' => 'Gudang']);
        $asset = $room->assets()->create(['code' => 'K01', 'name' => 'Kursi', 'condition' => 'Baik']);
        $this->failDatabaseWrites();

        $this->from("/assets/$asset->id/edit")->put("/assets/$asset->id", [
            'code' => 'K01',
            'name' => 'Kursi Putar',
            'location_id' => $room->id,
            'condition' => 'Baik',
        ])->assertRedirect("/assets/$asset->id/edit")->assertSessionMissing('success');

        $this->get("/assets/$asset->id/edit")->assertSeeText('Perubahan aset gagal disimpan.')
            ->assertSee('value="Kursi Putar"', false);
    }

    public function test_failed_delete_returns_to_the_filtered_list_with_an_error(): void
    {
        $this->actingAs(User::factory()->create());
        $room = Location::create(['name' => 'Gudang']);
        $asset = $room->assets()->create(['code' => 'K01', 'name' => 'Kursi', 'condition' => 'Baik']);
        $this->failDatabaseWrites();

        $this->from('/assets?search=K01')->delete("/assets/$asset->id")
            ->assertRedirect('/assets?search=K01')->assertSessionMissing('success');

        $this->get('/assets?search=K01')->assertSeeText('Aset gagal dihapus.')->assertSeeText('Kursi');
    }

    public function test_invalid_filters_return_to_the_asset_list_with_errors(): void
    {
        $this->actingAs(User::factory()->create());

        $this->get('/assets?search='.str_repeat('a', 101).'&location_id=999')
            ->assertRedirect('/assets')
            ->assertSessionHasErrors(['search', 'location_id']);
    }

    public function test_demo_account_can_browse_assets_and_their_locations(): void
    {
        $this->seed();
        $this->post('/login', ['email' => 'admin@example.com', 'password' => 'inventaris123'])
            ->assertRedirect('/assets');

        $this->get('/assets')->assertOk()->assertSeeText('INV-025')->assertDontSeeText('INV-001');
        $this->get('/assets?page=3')->assertSeeInOrder(['INV-001', 'Laptop Lenovo ThinkPad T480', 'Ruang IT']);
    }

    public function test_admin_can_add_an_asset(): void
    {
        $this->actingAs(User::factory()->create());
        $room = Location::create(['name' => 'Gudang']);

        $this->get('/assets/create')->assertOk()->assertSeeText('Gudang');
        $this->post('/assets', [
            'code' => 'INV-100',
            'name' => 'Kipas Angin',
            'location_id' => $room->id,
            'condition' => 'Baik',
        ])->assertRedirect('/assets');

        $this->get('/assets')->assertSeeInOrder(['INV-100', 'Kipas Angin', 'Gudang', 'Baik']);
    }

    public function test_admin_can_change_condition_without_changing_the_code(): void
    {
        $this->actingAs(User::factory()->create());
        $room = Location::create(['name' => 'Gudang']);
        $asset = $room->assets()->create(['code' => 'K01', 'name' => 'Kursi', 'condition' => 'Baik']);

        $this->get("/assets/$asset->id/edit")->assertOk()->assertSee('K01');
        $this->put("/assets/$asset->id", [
            'code' => 'K01',
            'name' => 'Kursi',
            'location_id' => $room->id,
            'condition' => 'Rusak Ringan',
            'notes' => 'Roda lepas',
        ])->assertRedirect('/assets');

        $this->get('/assets')->assertSeeText('Rusak Ringan');
        $this->get("/assets/$asset->id/edit")->assertSeeText('Roda lepas');
    }

    public function test_invalid_asset_data_is_rejected(): void
    {
        $this->actingAs(User::factory()->create());
        $room = Location::create(['name' => 'Gudang']);
        $room->assets()->create(['code' => 'K01', 'name' => 'Kursi', 'condition' => 'Baik']);

        $this->post('/assets', [
            'code' => 'K01',
            'location_id' => 999,
            'condition' => 'Dipinjam',
        ])->assertSessionHasErrors(['code', 'name', 'location_id', 'condition']);
    }

    public function test_admin_can_delete_an_asset(): void
    {
        $room = Location::create(['name' => 'Gudang']);
        $asset = $room->assets()->create(['code' => 'K01', 'name' => 'Kursi', 'condition' => 'Baik']);

        $this->delete("/assets/$asset->id")->assertRedirect('/login');
        $this->actingAs(User::factory()->create());
        $this->get('/assets')->assertSeeText('K01');
        $this->delete("/assets/$asset->id")->assertRedirect('/assets');
        $this->get('/assets')->assertDontSeeText('K01');
    }

    public function test_search_and_location_filter_work_together_across_pages(): void
    {
        $this->actingAs(User::factory()->create());
        $room = Location::create(['name' => 'Gudang']);
        $other = Location::create(['name' => 'Pantry']);
        $other->assets()->create(['code' => 'K000', 'name' => 'Kursi', 'condition' => 'Baik']);
        $room->assets()->create(['code' => 'M11', 'name' => 'Meja', 'condition' => 'Baik']);

        for ($i = 1; $i <= 11; $i++) {
            $room->assets()->create(['code' => "K0$i", 'name' => 'Kursi', 'condition' => 'Baik']);
        }

        $url = "/assets?search=0&location_id=$room->id";
        $this->get($url)->assertSeeText('K011')->assertSee('search=0&amp;location_id='.$room->id.'&amp;page=2', false);
        $this->get($url.'&page=2')->assertSeeText('K01')->assertDontSeeText('K000')->assertDontSeeText('M11');
        $this->get("/assets?search=Kursi&location_id=$other->id")->assertSeeText('K000')->assertDontSeeText('K011');
    }
}
