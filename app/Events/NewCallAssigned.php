<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Modules\Calls\Models\Call;

class NewCallAssigned implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct(private $supervisorId, private $callId)
    {
        //
    }

    /**
     * Get the channels the event should be broadcast on.
     */
    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('supervisor.' . $this->supervisorId),
        ];
    }

    public function broadcastAs(): string
    {
        return 'NewCallAssigned';
    }

    public function broadcastWith()
    {
        $call = Call::find($this->callId);
//            (new CallService)->getCallDetails($this->callId);

        /*
         * Convert The Returned Value of The resource To Collection
         * Because The MergeValue Class Doesn't Directly Support Converting To Array
         */

        return collect(($call))->toArray();
    }
}
