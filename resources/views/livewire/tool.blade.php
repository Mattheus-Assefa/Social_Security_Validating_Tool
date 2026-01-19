<div>
    @if (session('is_valid'))
        <span class='w-100 py-3 bg-green-300 text-white rounded'> {{ session('is_valid') }} </span>
    @elseif (session('invalid'))
        <span class='w-100 py-3 bg-red-500 text-white rounded'> {{ session('invalid') }} </span>
    @endif

    <form>
        @error('Social_Security_Number')
            <div class="flex flex-col gap-3">
                <div
                    class="flex bg-white items-center px-6 py-4 text-sm border-t-2 rounded-b shadow-sm border-red-500">
                    <svg viewBox="0 0 24 24" class="w-8 h-8 text-red-500 stroke-current" fill="none"
                        xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M12 8V12V8ZM12 16H12.01H12ZM21 12C21 16.9706 16.9706 21 12 21C7.02944 21 3 16.9706 3 12C3 7.02944 7.02944 3 12 3C16.9706 3 21 7.02944 21 12Z"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                    <div class="ml-3">
                        <div class="font-bold text-left text-black ">Error</div>
                        <div class="w-full text-gray-900  mt-1">{{ $message }}</div>
                    </div>
                </div>
            </div>
        @enderror

        @error('Birthday')
            <div class="flex items-start sm:items-center p-4 mb-4 text-sm text-fg-danger-strong rounded-base bg-danger-soft border border-danger-subtle"
                role="alert">
                <svg class="w-4 h-4 me-2 shrink-0 mt-0.5 sm:mt-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                    width="24" height="24" fill="none" viewBox="0 0 24 24">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M10 11h2v5m-2 0h4m-2.592-8.5h.01M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                </svg>
                <p><span class="font-medium me-1"></span> {{ $message }}</p>
            </div>
        @enderror
    </form>

    <div class="flex min-h-full flex-col justify-center px-6 py-12 lg:px-8">
        <div class="sm:mx-auto sm:w-full sm:max-w-sm">
            <h2 class="text-center text-2xl/9 font-bold tracking-tight text-gray-900">Social Security Checker</h2>
        </div>

        <div class="mt-5 sm:mx-auto sm:w-full sm:max-w-sm">
            <form wire:submit="Add_Social_Security_Number" action="" class="space-y-6">
                <div>
                    <div class="mt-2">
                        <input id="email" type="email" name="email" required autocomplete="email"
                            class="block w-full rounded-md bg-white px-3 py-1.5 text-base text-gray-900 outline-1 -outline-offset-1 outline-gray-300 placeholder:text-gray-400 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-600 sm:text-sm/6"
                            wire:model.live="Social_Security_Number" placeholder="Social Security Number" />
                    </div>
                </div>

                <div>
                    <div class="mt-2">
                        <input wire:model.live="Birthday" type="date"
                            class="block w-full rounded-md bg-white px-3 py-1.5 text-base text-gray-900 outline-1 -outline-offset-1 outline-gray-300 placeholder:text-gray-400 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-600 sm:text-sm/6" />
                    </div>
                </div>

                <div>
                    <button type="submit"
                        class="flex w-full justify-center rounded-md bg-indigo-600 px-3 py-1.5 text-sm/6 font-semibold text-white shadow-xs hover:bg-indigo-500 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">
                        Add Social Security Number
                    </button>
                </div>
            </form>
        </div>
    </div>


</div>



<script>
    window.addEventListener('open-new-tab', event => {
        window.open(event.detail.url, '_blank');
    });
</script>
