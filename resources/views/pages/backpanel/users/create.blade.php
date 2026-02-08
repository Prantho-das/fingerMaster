<?php

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;

new class extends Component
{
    public string $name = '';

    public string $email = '';

    public string $password = '';

    public string $biometric_id = '';

    public function save()
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
            'biometric_id' => 'nullable|string|max:255',
        ]);

        User::create([
            'name' => $this->name,
            'email' => $this->email,
            'password' => Hash::make($this->password),
            'biometric_id' => $this->biometric_id,
        ]);

        return redirect()->route('backpanel.users.index');
    }
}; ?>

<div class="flex flex-col gap-6 max-w-2xl mx-auto">
    <div class="flex items-center gap-2">
        <flux:button icon="chevron-left" variant="ghost" :href="route('backpanel.users.index')" wire:navigate />
        <flux:heading size="xl">{{ __('Create New User') }}</flux:heading>
    </div>

    <div class="rounded-xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-700 dark:bg-zinc-900">
        <form wire:submit="save" class="space-y-6">
            <flux:input wire:model="name" :label="__('Name')" required autofocus />
            <flux:input wire:model="email" :label="__('Email')" type="email" required />
            <flux:input wire:model="password" :label="__('Password')" type="password" required />
            <flux:input wire:model="biometric_id" :label="__('Biometric ID')" placeholder="Optional ID from device" />

            <div class="flex justify-end">
                <flux:button type="submit" variant="primary">{{ __('Create User') }}</flux:button>
            </div>
        </form>
    </div>
</div>
