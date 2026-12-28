<x-layout title="Contact">
    <div class="mt-6 max-w-xl mx-auto">
        <h1 class="text-3xl font-bold">Contact Us</h1>
        <p class="mt-2 mb-6 opacity-70">Have a question or some feedback about the app? Send us a message.</p>

        <x-card>
            <form class="text-left">
                <label for="name" class="block text-sm/6 font-medium">Name</label>
                <input id="name" name="name" type="text" autocomplete="name" class="input text-base-content w-full mt-2">

                <label for="email" class="block mt-4 text-sm/6 font-medium">Email</label>
                <input id="email" name="email" type="email" autocomplete="email" class="input text-base-content w-full mt-2">

                <label for="message" class="block mt-4 text-sm/6 font-medium">Message</label>
                <textarea id="message" name="message" rows="5" class="textarea text-base-content w-full mt-2"></textarea>

                <div class="mt-6 flex items-center justify-between gap-4">
                    <p class="text-sm text-gray-400">Sending messages is coming soon.</p>
                    <button type="submit" class="btn btn-primary disabled:bg-white/10! disabled:text-white/50!" disabled>Send Message</button>
                </div>
            </form>
        </x-card>
    </div>
</x-layout>
