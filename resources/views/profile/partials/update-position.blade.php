<section>
    <header>
        <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">
            {{ __('Position') }}
        </h2>

        <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
            {{ __("Edit or add a new position") }}
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('position.update') }}" class="mt-6 space-y-6">
        @csrf
        @method('put')

        <div class="flex gap-2 items-center">
            <div class="flex-1">
                <x-input-label for="positions" :value="__('Position')"/>
                <x-bladewind::select
                    id="positions"
                    name="position"
                    placeholder="Select position"
                    :data="$positions"/>
            </div>
            <x-bladewind::button class="h-fit flex-5" onclick="showModal('edit-position')">Add</x-bladewind::button>
            <x-bladewind::modal
                name="edit-position"
                title="Add Position"
                ok_button_action="dom_el('#add').submit()"
                ok_button_label="Save"
            >

                <form method="post" action="{{ route('position.create') }}" class="profile-form" id="add">
                    @csrf
                    <x-bladewind::input required="true" name="position"
                                        error_message="Please enter your email" label="Position" />
                </form>

            </x-bladewind::modal>
        </div>

        <div class="flex items-center gap-4">
            <x-bladewind::button can-submit="true">{{ __('Save') }}</x-bladewind::button>

            @if (session('status') === 'profile-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-gray-600 dark:text-gray-400"
                >{{ __('Saved.') }}</p>
            @endif
        </div>
    </form>
</section>
