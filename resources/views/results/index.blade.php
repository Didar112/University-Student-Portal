<x-app-layout>
  <x-slot name="header"><h2 class="font-semibold text-xl">Results</h2></x-slot>
  <div class="p-6 space-y-2">
    @foreach($results as $r)
      <div class="p-3 border rounded">
        <strong>{{ $r->title }}</strong> — Marks: {{ $r->marks }} | Grade: {{ $r->grade }}
        <div class="text-sm text-gray-600">Student: {{ $r->student->name ?? 'Me' }}</div>
      </div>
    @endforeach
  </div>
</x-app-layout>
