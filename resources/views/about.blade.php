<x-layout title="About Us">
    <div class="mt-6 max-w-xl mx-auto">
        <h1 class="text-3xl font-bold">About Idea</h1>
        <p class="mt-2 mb-6 text-gray-400">
            Idea is a simple app for saving your ideas before you forget them.
            It's a practice project, built while learning Laravel.
        </p>

        <x-card>
            <div class="text-left">
                <h2 class="text-xl font-bold">What you can do</h2>
                <ul class="mt-4 list-disc list-inside space-y-2">
                    <li>Write down a new idea</li>
                    <li>See all your saved ideas in one place</li>
                    <li>Edit an idea as it develops</li>
                    <li>Delete the ones you no longer need</li>
                </ul>
            </div>
        </x-card>

        <div class="mt-6 flex flex-wrap gap-4">
            <a href="/ideas/create" class="btn btn-primary">Create an Idea</a>
            <a href="/" class="btn btn-outline">Return Home</a>
        </div>
    </div>
</x-layout>
