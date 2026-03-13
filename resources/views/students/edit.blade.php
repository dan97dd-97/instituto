<x-layouts.layout>

    <div class="flex justify-center items-center min-h-full bg-gray-200">

        <form method="POST"
              onsubmit="return confirm('¿Quieres actualizar este estudiante?');"
              action="{{ route('students.update', $student->id) }}"
              class="bg-white p-4 rounded-2xl">

            @csrf
            @method('PATCH')

            <!-- Name -->
            <div>
                <x-input-label for="name" :value="__('Name')" />
                <x-text-input
                    id="name"
                    class="block mt-1 w-full"
                    type="text"
                    name="name"
                    :value="$student->name"
                    required
                />
            </div>

            <!-- Year -->
            <div class="mt-4">
                <x-input-label for="year" :value="__('Year')" />
                <x-text-input
                    id="year"
                    class="block mt-1 w-full"
                    type="text"
                    name="year"
                    :value="$student->year"
                    required
                />
            </div>

            <!-- Email -->
            <div class="mt-4">
                <x-input-label for="email" :value="__('Email')" />
                <x-text-input
                    id="email"
                    class="block mt-1 w-full"
                    type="text"
                    name="email"
                    :value="$student->email"
                    required
                />
            </div>

            <!-- DNI -->
            <div class="mt-4">
                <x-input-label for="dni" :value="__('DNI')" />
                <x-text-input
                    id="dni"
                    class="block mt-1 w-full"
                    type="text"
                    name="dni"
                    :value="$student->dni"
                    required
                />
            </div>

            <div class="flex justify-end mt-6 space-x-2">

                <x-primary-button>
                    {{ __('Update Student') }}
                </x-primary-button>

                <a href="{{ route('students.index') }}">
                    <x-primary-button>
                        {{ __('Cancel') }}
                    </x-primary-button>
                </a>

            </div>

        </form>

    </div>

</x-layouts.layout>
