<?php

namespace App\Events;

use App\Models\Transfer;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class TransferReceived implements ShouldBroadcastNow // مهم: استخدم ShouldBroadcastNow بدلاً من ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $transfer;
    public $newBalance;

    public function __construct(Transfer $transfer, $newBalance)
    {
        $this->transfer = $transfer;
        $this->newBalance = $newBalance;
    }

    public function broadcastOn()
    {
        return new PrivateChannel('user.' . $this->transfer->receiverWallet->user_id);
    }

    public function broadcastWith()
    {
        return [
            'amount' => $this->transfer->amount,
            'newBalance' => $this->newBalance,
            'sender' => $this->transfer->senderWallet->user->name ?? 'مجهول',
            'transfer_id' => $this->transfer->id,
        ];
    }

    public function broadcastAs()
    {
        return 'TransferReceived';
    }
}