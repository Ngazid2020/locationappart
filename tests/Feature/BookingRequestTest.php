<?php

namespace Tests\Feature;

use App\Livewire\PropertyShow;
use App\Models\Booking;
use App\Models\Property;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class BookingRequestTest extends TestCase
{
    use RefreshDatabase;

    private function requestBooking(Property $property, string $checkIn, string $checkOut)
    {
        return Livewire::test(PropertyShow::class, ['slug' => $property->slug])
            ->set('checkIn', $checkIn)
            ->set('checkOut', $checkOut)
            ->call('requestBooking');
    }

    public function test_plusieurs_personnes_peuvent_reserver_les_memes_dates(): void
    {
        $property = Property::factory()->create(['max_guests' => 4]);
        $checkIn = now()->addDays(10)->toDateString();
        $checkOut = now()->addDays(13)->toDateString();

        $this->requestBooking($property, $checkIn, $checkOut)->assertHasNoErrors();
        $this->requestBooking($property, $checkIn, $checkOut)->assertHasNoErrors();

        $this->assertSame(2, Booking::where('property_id', $property->id)->count());
        $this->assertSame(2, Booking::where('status', 'pending')->count());
    }

    public function test_une_periode_qui_chevauche_une_reservation_confirmee_reste_reservable(): void
    {
        $property = Property::factory()->create(['max_guests' => 4]);

        Booking::create([
            'property_id' => $property->id,
            'guest_name' => 'Client confirmé',
            'guest_email' => 'confirme@example.com',
            'check_in' => now()->addDays(10)->toDateString(),
            'check_out' => now()->addDays(15)->toDateString(),
            'guests' => 2,
            'total_price' => 500,
            'status' => 'confirmed',
        ]);

        $this->requestBooking($property, now()->addDays(12)->toDateString(), now()->addDays(14)->toDateString())
            ->assertHasNoErrors()
            ->assertSee('le propriétaire vous confirmera la disponibilité');

        $this->assertSame(2, $property->bookings()->count());
    }

    public function test_les_dates_restent_validees(): void
    {
        $property = Property::factory()->create();

        $this->requestBooking($property, now()->subDay()->toDateString(), now()->addDay()->toDateString())
            ->assertHasErrors(['checkIn' => 'after_or_equal']);

        $this->assertSame(0, Booking::count());
    }
}
