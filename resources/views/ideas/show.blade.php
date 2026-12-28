<x-layout title="Idea">
    <div class="card bg-neutral p-6 text-neutral-content">
        <div>
            {{ $idea->description }}
        </div>

        <div class="mt-10">
            <a href="/ideas/{{ $idea->id }}/edit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline" type="submit">
                Edit
            </a>
        </div>
    </div>
</x-layout>
