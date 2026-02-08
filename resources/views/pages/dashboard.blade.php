<?php

use App\Models\User;
use App\Models\Attendance;
use Livewire\Component;
use function Livewire\Volt\{title};


new class extends Component {
    public function with()
    {
        return [
            'totalUsers' => User::count(),
            'totalAttendances' => Attendance::count(),
            'todayAttendances' => Attendance::whereDate('timestamp', now()->toDateString())->count(),
            'recentAttendances' => Attendance::with('user')->latest('timestamp')->take(5)->get(),
        ];
    }
}; ?>

<div class="flex flex-col gap-8">
    <div>
        <flux:heading size="xl" level="1">{{ __('Dashboard') }}</flux:heading>
        <flux:subheading>{{ __('Welcome back to your attendance management system.') }}</flux:subheading>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 gap-6 md:grid-cols-3">
        <div class="rounded-xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-700 dark:bg-zinc-900">
            <div class="flex items-center gap-4">
                <div class="rounded-lg bg-blue-50 p-3 dark:bg-blue-900/20">
                    <flux:icon name="users" class="size-6 text-blue-600 dark:text-blue-400" />
                </div>
                <div>
                    <flux:heading size="sm" class="text-zinc-500 dark:text-zinc-400 uppercase tracking-wider">{{ __('Total Users') }}</flux:heading>
                    <flux:text size="xl" class="font-bold">{{ $totalUsers }}</flux:text>
                </div>
            </div>
        </div>

        <div class="rounded-xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-700 dark:bg-zinc-900">
            <div class="flex items-center gap-4">
                <div class="rounded-lg bg-green-50 p-3 dark:bg-green-900/20">
                    <flux:icon name="calendar-days" class="size-6 text-green-600 dark:text-green-400" />
                </div>
                <div>
                    <flux:heading size="sm" class="text-zinc-500 dark:text-zinc-400 uppercase tracking-wider">{{ __('Total Attendances') }}</flux:heading>
                    <flux:text size="xl" class="font-bold">{{ $totalAttendances }}</flux:text>
                </div>
            </div>
        </div>

        <div class="rounded-xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-700 dark:bg-zinc-900">
            <div class="flex items-center gap-4">
                <div class="rounded-lg bg-amber-50 p-3 dark:bg-amber-900/20">
                    <flux:icon name="clock" class="size-6 text-amber-600 dark:text-amber-400" />
                </div>
                <div>
                    <flux:heading size="sm" class="text-zinc-500 dark:text-zinc-400 uppercase tracking-wider">{{ __('Today Attendances') }}</flux:heading>
                    <flux:text size="xl" class="font-bold">{{ $todayAttendances }}</flux:text>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Activity Section -->
    <div class="rounded-xl border border-zinc-200 bg-white shadow-sm dark:border-zinc-700 dark:bg-zinc-900">
        <div class="border-b border-zinc-200 p-6 dark:border-zinc-700">
            <flux:heading size="lg">{{ __('Recent Attendances') }}</flux:heading>
            <flux:subheading>{{ __('Latest 5 biometric records captured.') }}</flux:subheading>
        </div>
        
        <div class="relative overflow-x-auto">
            <table class="w-full text-left text-sm text-zinc-500 dark:text-zinc-400">
                <thead class="bg-zinc-50 text-xs uppercase text-zinc-700 dark:bg-zinc-800 dark:text-zinc-400">
                    <tr>
                        <th scope="col" class="px-6 py-3">{{ __('User') }}</th>
                        <th scope="col" class="px-6 py-3">{{ __('Status') }}</th>
                        <th scope="col" class="px-6 py-3 text-right">{{ __('Timestamp') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-200 dark:divide-zinc-700">
                    @forelse($recentAttendances as $attendance)
                        <tr class="bg-white hover:bg-zinc-50 dark:bg-zinc-900 dark:hover:bg-zinc-800">
                            <td class="whitespace-nowrap px-6 py-4 font-medium text-zinc-900 dark:text-white">
                                {{ $attendance->user?->name ?? 'Unknown' }}
                            </td>
                            <td class="px-6 py-4">
                                <flux:badge :variant="$attendance->status === 0 ? 'success' : 'danger'">
                                    {{ $attendance->status === 0 ? __('In') : __('Out') }}
                                </flux:badge>
                            </td>
                            <td class="px-6 py-4 text-right">
                                {{ $attendance->timestamp->diffForHumans() }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="px-6 py-8 text-center text-zinc-500">
                                {{ __('No recent attendance records found.') }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 bg-zinc-50 dark:bg-zinc-800/50 flex justify-center">
            <flux:button :href="route('backpanel.attendances.index')" variant="ghost" size="sm" wire:navigate>
                {{ __('View All Attendances') }}
            </flux:button>
        </div>
    </div>
</div>

