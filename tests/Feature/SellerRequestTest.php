<?php

namespace Tests\Feature;

use App\Models\Seller;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class SellerRequestTest extends TestCase
{
    use RefreshDatabase;

    public function test_first_time_applicant_can_submit_a_seller_request(): void
    {
        $user = User::factory()->create(['mobile' => '09123456789']);

        $this->actingAs($user);

        Livewire::test('pages::store.seller_request')
            ->set('title', 'فروشگاه آزمایشی')
            ->set('phone', '09123456789')
            ->set('description', 'توضیحات فروشگاه')
            ->call('updateSeller')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('sellers', [
            'user_id' => $user->id,
            'title' => 'فروشگاه آزمایشی',
            'phone' => '09123456789',
            'description' => 'توضیحات فروشگاه',
        ]);
    }

    public function test_invalid_phone_and_website_values_are_rejected(): void
    {
        $user = User::factory()->create(['mobile' => '09123456789']);

        $this->actingAs($user);

        Livewire::test('pages::store.seller_request')
            ->set('title', 'فروشگاه آزمایشی')
            ->set('phone', 'not-a-phone')
            ->set('website', 'not-a-url')
            ->call('updateSeller')
            ->assertHasErrors([
                'phone' => 'regex',
                'website' => 'url',
            ]);

        $this->assertDatabaseCount('sellers', 0);
    }

    public function test_existing_seller_is_loaded_and_updated_by_owner(): void
    {
        $user = User::factory()->create(['mobile' => '09123456789']);
        $otherUser = User::factory()->create(['mobile' => '09123456780']);

        Seller::query()->create([
            'user_id' => $otherUser->id,
            'title' => 'فروشگاه کاربر دیگر',
            'slug' => 'other-store',
            'phone' => '09123456780',
        ]);
        $seller = Seller::query()->create([
            'user_id' => $user->id,
            'title' => 'فروشگاه من',
            'slug' => 'my-store',
            'phone' => '09123456789',
            'description' => 'توضیح قبلی',
        ]);

        $this->actingAs($user);

        Livewire::test('pages::store.seller_request')
            ->assertSet('title', 'فروشگاه من')
            ->assertSet('description', 'توضیح قبلی')
            ->set('title', 'فروشگاه به‌روزشده')
            ->set('description', 'توضیح جدید')
            ->call('updateSeller')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('sellers', [
            'id' => $seller->id,
            'user_id' => $user->id,
            'title' => 'فروشگاه به‌روزشده',
            'description' => 'توضیح جدید',
        ]);
        $this->assertDatabaseHas('sellers', [
            'user_id' => $otherUser->id,
            'title' => 'فروشگاه کاربر دیگر',
        ]);
    }
}
