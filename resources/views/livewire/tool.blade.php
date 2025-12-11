<div>
    @if (session('is_valid'))
        <span class='w-100 py-3 bg-green-300 text-white rounded'> {{ session('is_valid') }} </span>
    @elseif (session('invalid'))
        <span class='w-100 py-3 bg-red-500 text-white rounded'> {{ session('invalid') }} </span>
    @endif

    <form wire:submit="Add_Social_Security_Number" action="">
        <input class="block rounded border border-gray-100 px-3 py-1 mt-2" wire:model.live="Social_Security_Number" type="textarea" placeholder="Social Security Number">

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

<script>
    window.addEventListener('open-new-tab', event => {
        window.open(event.detail.url, '_blank');
    });
</script>
