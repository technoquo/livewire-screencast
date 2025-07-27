<div>
    The current time is: {{ now()->format('H:i:s') }}
    <button
        wire:click="$refresh"
        class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
        Update Time
    </button>
</div>
