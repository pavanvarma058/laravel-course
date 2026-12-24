<x-layout title="Idea">
    <div class="mt-6 text-white">
        <h2 class="font-bold">Your Idea</h2>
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
