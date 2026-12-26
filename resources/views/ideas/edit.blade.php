<x-layout title="Ideas">
    <form method="POST" action="/ideas/{{ $idea->id }}">
        @csrf
        @method('PATCH')
        <div class="col-span-full">
            <label for="description" class="block text-sm/6 font-medium text-white">Edit Your Idea</label>
            <div class="mt-2">
                <textarea id="description" name="description" rows="3" class="block w-full rounded-md bg-white/5 px-3 text-white">{{ $idea->description }}</textarea>
                <x-forms.error name="description" />
            </div>
        </div>
        <div class="flex items-center mt-10">
            <button class="bg-blue-500 hover:bg-blue-700 cursor-pointer text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline" type="submit">
                Update
            </button>
            <button class="bg-red-500 hover:bg-red-900 ml-10 cursor-pointer text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline" type="submit"
            form="delete-idea-form">
                Delete
            </button>
        </div>
    </form>

    <form id="delete-idea-form" method="POST" action="/ideas/{{$idea->id}}">
        @csrf
        @method('DELETE')
    </form>
</x-layout>
