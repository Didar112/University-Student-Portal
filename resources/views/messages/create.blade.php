<x-app-layout>
  <x-slot name="header"><h2 class="font-semibold text-xl">New Message</h2></x-slot>
  <div class="p-6">
    <form method="POST" action="{{ route('messages.store') }}" class="space-y-3">
      @csrf
      <input type="hidden" name="receiver_id" value="{{ $admin->id }}">
      <input name="subject" class="border p-2 w-full" placeholder="Subject" required>
      <textarea name="body" class="border p-2 w-full" placeholder="Your message" required></textarea>
      <button class="px-3 py-2 bg-blue-600 text-white rounded">Send</button>
    </form>
  </div>
</x-app-layout>
