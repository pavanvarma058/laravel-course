<x-layout title="About Us">
    <h1>About Us</h1>

    @forelse($tasks as $task)
        <li>{{ $task }}</li>
    @empty
        <p>The are no active tasks.</p>
    @endforelse
    <div>
        <a href="/">Return Home</a>
    </div>
</x-layout>
