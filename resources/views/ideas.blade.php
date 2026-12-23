<x-layout title="Ideas">
    @csrf
    <form method="POST" action="/ideas">
        <div class="col-span-full">
            <label for="idea" class="block text-sm/6 font-medium text-white">New Idea</label>
            <div class="mt-2">
                <textarea id="idea" name="idea" rows="3" class="block w-full rounded-md bg-white/5 px-3"></textarea>
            </div>
            <p class="mt-3 text-sm/6 text-gray-400">Have an idea you want to save for later?</p>
        </div>
        <div class="flex items-center justify-end">
            <button class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline" type="submit   ">
                Save
            </button>
        </div>
    </form>
    @if ($ideas->count())
        <div class="mt-6 text-white">
            <h2 class="font-bold">Your Ideas:</h2>
            @foreach($ideas as $idea)
                <li class="text-sm">{{ $idea->description }}</li>
            @endforeach
        </div>
    @endif
</x-layout>
