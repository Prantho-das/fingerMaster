<?php

use App\Models\Attendance;
use App\Models\User;
use App\Models\Device;
use Illuminate\Support\Carbon;
use Livewire\Component;

new class extends Component
{
    public ?int $user_id = null;
    public string $device_sn = '';
    public string $timestamp = '';
    public int $status = 0; // 0=check-in, 1=check-out

    public function mount()
    {
        $this->timestamp = now()->format('Y-m-d\TH:i');
        $this->device_sn = Device::first()?->sn ?? 'MANUAL01';
    }

    public function save()
    {
        $this->validate([
            'user_id' => 'required|exists:users,id',
            'device_sn' => 'required|string',
            'timestamp' => 'required|date',
            'status' => 'required|in:0,1',
        ]);

        $user = User::find($this->user_id);

        Attendance::create([
            'user_id' => $this->user_id,
            'biometric_id' => $user->biometric_id ?? 'N/A',
            'device_sn' => $this->device_sn,
            'timestamp' => Carbon::parse($this->timestamp),
            'status' => $this->status,
        ]);

        return redirect()->route('backpanel.attendances.index');
    }
    
    public function with()
    {
        return [
            'users' => User::orderBy('name')->get(),
            'devices' => Device::all(),
        ];
    }
}; ?>

<div class="flex flex-col gap-6 max-w-2xl mx-auto">
    <div class="flex items-center gap-2">
        <flux:button icon="chevron-left" variant="ghost" :href="route('backpanel.attendances.index')" wire:navigate />
        <flux:heading size="xl">{{ __('Log Manual Attendance') }}</flux:heading>
    </div>

    <div class="rounded-xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-700 dark:bg-zinc-900">
        <form wire:submit="save" class="space-y-6">
            <flux:select wire:model="user_id" :label="__('User')" placeholder="Select a user..." required>
                @foreach ($users as $user)
                    <flux:select.option :value="$user->id">{{ $user->name }} ({{ $user->email }})</flux:select.option>
                @endforeach
            </flux:select>

            <flux:input wire:model="device_sn" :label="__('Device SN')" required />

            <flux:input wire:model="timestamp" :label="__('Timestamp')" type="datetime-local" required />

            <flux:select wire:model="status" :label="__('Status')">
                <flux:select.option :value="0">{{ __('Check In') }}</flux:select.option>
                <flux:select.option :value="1">{{ __('Check Out') }}</flux:select.option>
            </flux:select>

            <div class="flex justify-end">
                <flux:button type="submit" variant="primary">{{ __('Log Attendance') }}</flux:button>
            </div>
        </form>
    </div>
</div>
