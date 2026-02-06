<div>
    <x-slot name="header">
        <h2
            class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200">
            {{ __('To Do List') }}
        </h2>
    </x-slot>
    <div class="py-12">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
            <div class="flex flex-col gap-3 p-5 overflow-hidden bg-white shadow-sm dark:bg-gray-800 sm:rounded-lg"
                 x-data="{ open: false }">
                @forelse($tasks as $task)
                    <div class="flex items-center justify-between" x-data="{ edit: false, todo: '{{ $task->todo }}' }">
                        <!-- View Mode -->
                        <div x-show="!edit" class="flex-grow">
                            <x-bladewind::checkbox label="{{ $task->todo }}"
                                                   label-css="text-gray-800 dark:text-gray-200 text-xl"
                                                   class="hover:cursor-pointer"
                                                   checked="{{(bool)$task->end_date}}"
                                                   @click="dom_el('#finish-{{ $task->uuid }}').submit()"/>
                            <form action="{{ route('dashboard.finish', $task) }}" method="POST"
                                  id="finish-{{ $task->uuid }}">
                                @csrf
                                @method('PUT')
                            </form>
                        </div>                        <!-- Edit Mode -->
                        <form x-show="edit" action="{{ route('dashboard.update', $task) }}" method="POST"
                              class="flex items-center flex-grow gap-3">
                            @csrf
                            @method('PUT')
                            <x-bladewind::input required="true" label="Task" name="todo" x-model="todo" class="w-full"/>
                            <x-bladewind::button can_submit="true" size="small">Save</x-bladewind::button>
                            <x-bi-x class="w-5 h-5 dark:text-gray-200 hover:cursor-pointer" @click="edit = false"/>
                        </form>
                        <div x-show="!edit" class="flex gap-2">
                            <x-bladewind::button uppercasing="false" @click="edit = true"
                                                 class="w-fit p-2 text-gray-800 dark:text-gray-200 transition bg-[var(--primary)] hover:bg-[var(--hover-primary)]">
                                <x-bi-pencil/>
                            </x-bladewind::button>
                            <x-bladewind::button uppercasing="false" color="red"
                                                 onclick="showModal('delete-dialog-{{ $task->uuid }}')"
                                                 class="w-fit p-2 text-gray-800 dark:text-gray-200 transition bg-[var(--primary)] hover:bg-[var(--hover-primary)]">
                                <x-bi-trash/>
                            </x-bladewind::button>
                            <x-bladewind::modal name="delete-dialog-{{ $task->uuid }}"
                                                title="Are you sure you want to delete '{{ $task->todo }}' task?"
                                                ok-button-action="dom_el('#delete-{{ $task->uuid }}').submit()"
                                                blur-size="none"> This action cannot be
                                undone. It will permanently delete the {{ $task->todo }} from our server.
                                <form action="{{ route('dashboard.delete', $task) }}" method="POST"
                                      id="delete-{{ $task->uuid }}">
                                    @csrf
                                    @method('DELETE')
                                </form>
                            </x-bladewind::modal>
                        </div>
                    </div>
                @empty
                    <p class="text-center text-gray-800 dark:text-gray-200">Your To-Do List is empty.</p>
                @endforelse
                <form x-show="open" class="flex items-center gap-3 mb-1 w-fit" method="POST">
                    @csrf
                    <x-bladewind::input required="true" label="Task" name="todo" error_message="Task cannot be empty"/>
                    <x-bladewind::button uppercasing="false" class="p-2 text-gray-800 w-fit dark:text-gray-200 me-1"
                                         can_submit="true" has_spinner="true" size="small"> Input
                    </x-bladewind::button>
                    <x-bi-x class="w-5 h-5 dark:text-gray-200 hover:cursor-pointer" @click="open = false"/>
                </form>
                <x-bladewind::button uppercasing="false" class="p-2 mt-1 text-gray-800 w-fit dark:text-gray-200"
                                     @click="open = true" size="regular"> Add To-Do
                </x-bladewind::button>
            </div>
        </div>
    </div>
</div>
