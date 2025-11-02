<?php

use Livewire\Attributes\Async;
use Livewire\Component;
use Livewire\Attributes\Isolate;

new
// #[Isolate]
class extends Component
{
    public string $startTime;

    #[Async]
    public function updateTime()
    {
        $this->startTime = now()->format('Y-m-d H:i:s');
    }
};
?>

<div style="border: 1px solid gray; padding: 10px; margin: 10px;">
    <button x-on:click="() => {
        $dispatch('start-countdown')
        $wire.updateTime()
    }">Start</button>
    <span>{{ $startTime }}</span>
</div>
