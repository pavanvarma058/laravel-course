<x-layout title="Ideas">
    @if ($ideas->count())
        <div class="mt-6">
            <h2 class="font-bold">Your Ideas:</h2>
            <ul class="grid grid-cols-2 gap-x-6 gap-y-4 mt-6">
                @foreach($ideas as $idea)
                    <x-idea-card href="/ideas/{{ $idea->id }}">
                        {{ $idea->description }}
                    </x-idea-card>
{{--                    <a href="/ideas/{{ $idea->id }}" class="text-sm">{{ $idea->description }}</a> <br>--}}
                @endforeach
            </ul>
        </div>
    @else
        <p>No ideas yet.</p>
    @endif
    <p class="mt-6"><a href="/ideas/create" class="btn btn-primary">Create a new one</a></p>
</x-layout>
