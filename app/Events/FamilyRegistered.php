<?php

namespace App\Events;

use App\Models\Family;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class FamilyRegistered implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $family;

    /**
     * Create a new event instance.
     */
    public function __construct(Family $family)
    {
        $this->family = $family;
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('evacuation-areas'),
        ];
    }

    public function broadcastAs()
    {
        return 'family.registered';
    }

    public function broadcastWith()
    {
        return [
            'family' => $this->family,
            'evacuation_area_id' => $this->family->evacuation_area_id,
        ];
    }
}
