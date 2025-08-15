<x-app-layout>
  <x-slot name="header"><h2 class="font-semibold text-xl">Messages</h2></x-slot>
  <div class="p-6">
    <a href="{{ route('messages.create') }}" class="px-3 py-2 bg-blue-600 text-white rounded">New Message</a>
    <div class="mt-4 space-y-2">
      @foreach($messages as $m)
        <div class="p-3 border rounded">
          <div class="font-bold">{{ $m->subject }}</div>
          <div class="text-sm text-gray-600">From: {{ $m->sender->name }} | To: {{ $m->receiver->name }}</div>
          <p class="mt-1">{{ $m->body }}</p>
          @if(auth()->user()->isTeacher() || auth()->user()->isAdmin())
            <form method="POST" action="{{ route('messages.reply',$m) }}" class="mt-2">
              @csrf
              <input name="body" class="border p-2 w-full" placeholder="Reply...">
              <button class="mt-2 px-3 py-2 bg-green-600 text-white rounded">Send Reply</button>
            </form>
          @endif
        </div>
      @endforeach
    </div>
  </div>
</x-app-layout>
