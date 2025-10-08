<x-filament-panels::page>
    <div class="space-y-6">
        <div class="bg-white dark:bg-gray-800 shadow rounded-lg p-6">
            <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">
                Competition: {{ $competition->title }}
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
                <div>
                    <span class="font-medium text-gray-500 dark:text-gray-400">Type:</span>
                    <span class="ml-2 text-gray-900 dark:text-gray-100">{{ $competition->type }}</span>
                </div>
                <div>
                    <span class="font-medium text-gray-500 dark:text-gray-400">Target Role:</span>
                    <span class="ml-2 text-gray-900 dark:text-gray-100">
                        @switch($competition->target_role)
                            @case('above_puc')
                                Above PUC
                                @break
                            @case('below_puc')
                                Below PUC
                                @break
                            @case('both')
                                Both
                                @break
                        @endswitch
                    </span>
                </div>
                <div>
                    <span class="font-medium text-gray-500 dark:text-gray-400">Total Submissions:</span>
                    <span class="ml-2 text-gray-900 dark:text-gray-100">{{ $competition->submissions()->count() }}</span>
                </div>
            </div>
        </div>

        <div>
            {{ $this->table }}
        </div>
    </div>
</x-filament-panels::page>
