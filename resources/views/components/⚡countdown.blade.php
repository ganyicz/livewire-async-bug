<?php

use Livewire\Attributes\On;
use Livewire\Component;

new class extends Component
{
    #[On('start-countdown')]
    public function startCountdown()
    {
        $value = 3;

        while ($value > 0) {
            $this->stream($value, true, ref: 'countdown');
            sleep(1);
            $value--;
        }
    }
};
?>

<div style="border: 1px solid gray; padding: 10px; margin: 10px">
    Countdown: <span wire:ref="countdown"></span>
</div>
