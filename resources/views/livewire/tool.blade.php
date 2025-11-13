<div>
    @if (session('message'))
        <span class='w-100 py-3 bg-green-300 text-white rounded'> {{ session('message') }} </span>
    @endif

    <form action="">
        <input class="block rounded border border-gray-100 px-3 py-1 mt-2" wire:model.live="Social_Security_Number" type="text" placeholder="Social Security Number">

        @error('Social_Security_Number')
            <span class="text-red-500 text-xs">{{ $message }}</span>
        @enderror

        <input class="block rounded border border-gray-100 px-3 py-1 mt-2" wire:model.live="Birthday" type="date">

        @error('Birthday')
            <span class="text-red-500 text-xs">{{ $message }}</span>
        @enderror

        <button class="block rounded px-3 py-1 bg-gray-400 text-white">Add</button>
    </form>
</div>
