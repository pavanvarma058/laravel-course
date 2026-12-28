<x-layout title="Ideas">
    <form method="POST" action="/ideas">
        @csrf
        <div class="col-span-full">
            <label for="description" class="block text-sm/6 font-medium">New Idea</label>
            <div class="mt-2">
                <textarea id="description" name="description" rows="3" class="textarea w-full @error('description') textarea-error @enderror"></textarea>

{{--                @if($errors->has('description'))--}}
{{--                    <p class="text-xs text-red-500 mt-1">{{ $errors->first('description') }}</p>--}}
{{--                @endif--}}
                <x-forms.error name="description"/>
            </div>
            <p class="mt-3 text-sm/6 opacity-70">Have an idea you want to save for later?</p>
        </div>
        <div class="flex items-center mt-10">
            <button class="bg-blue-500 hover:bg-blue-700 text-white cursor-pointer font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline" type="submit">
                Save
            </button>
        </div>
    </form>
</x-layout>
