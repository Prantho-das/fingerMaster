<?php

use App\Models\Attendance;
use Livewire\Component;
use Livewire\WithPagination;

new class extends Component
{
    use WithPagination;

    public function with(): array
    {
        return [
            'attendances' => Attendance::with('user', 'device')->latest('timestamp')->paginate(10),
        ];
    }
}; ?>

<div class="flex flex-col gap-6">
    <div class="flex items-center justify-between">
        <flux:heading size="xl">{{ __('Attendances') }}</flux:heading>
        <flux:button :href="route('backpanel.attendances.create')" icon="plus" wire:navigate>{{ __('Add Attendance') }}</flux:button>
    </div>

    <div class="rounded-xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-700 dark:bg-zinc-900">
        <div class="relative overflow-x-auto">
            <table class="w-full text-left text-sm text-zinc-500 dark:text-zinc-400">
                <thead class="bg-zinc-50 text-xs uppercase text-zinc-700 dark:bg-zinc-800 dark:text-zinc-400">
                    <tr>
                        <th scope="col" class="px-6 py-3">{{ __('User') }}</th>
                        <th scope="col" class="px-6 py-3">{{ __('Timestamp') }}</th>
                        <th scope="col" class="px-6 py-3">{{ __('Status') }}</th>
                        <th scope="col" class="px-6 py-3">{{ __('Device SN') }}</th>
                        <th scope="col" class="px-6 py-3">{{ __('Biometric ID') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($attendances as $attendance)
                        <tr class="border-b bg-white hover:bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-900 dark:hover:bg-zinc-800">
                            <th scope="row" class="whitespace-nowrap px-6 py-4 font-medium text-zinc-900 dark:text-white">
                                {{ $attendance->user?->name ?? 'Unknown' }}
                            </th>
                            <td class="px-6 py-4">{{ $attendance->timestamp->format('Y-m-d H:i:s') }}</td>
                            <td class="px-6 py-4">
                                @php
                                    $statusLabel = match($attendance->status) {
                                        0 => 'Check In',
                                        1 => 'Check Out',
                                        default => 'Other'
                                    };
                                    $statusVariant = match($attendance->status) {
                                        0 => 'success',
                                        1 => 'danger',
                                        default => 'neutral'
                                    };
                                @endphp
                                <flux:badge :variant="$statusVariant">{{ $statusLabel }}</flux:badge>
                            </td>
                            <td class="px-6 py-4">{{ $attendance->device_sn }}</td>
                            <td class="px-6 py-4">{{ $attendance->biometric_id }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $attendances->links() }}
        </div>
    </div>
</div>
