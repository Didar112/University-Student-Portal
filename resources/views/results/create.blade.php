<x-app-layout>
  <x-slot name="header"><h2 class="font-semibold text-xl">Publish Result</h2></x-slot>
  <div class="p-6">
    <form method="POST" action="{{ route('results.store') }}" class="space-y-3">
      @csrf
      <select name="student_id" class="border p-2 w-full" required>
        <option value="">Select Student</option>
        @foreach($students as $s)
          <option value="{{ $s->id }}">{{ $s->name }} ({{ $s->student_id }})</option>
        @endforeach
      </select>
      <input name="title" class="border p-2 w-full" placeholder="Result Title" required>
      <input name="marks" type="number" min="0" max="100" class="border p-2 w-full" placeholder="Marks">
      <input name="grade" class="border p-2 w-full" placeholder="Grade (e.g., A)">
      <textarea name="remarks" class="border p-2 w-full" placeholder="Remarks"></textarea>
      <button class="px-3 py-2 bg-green-600 text-white rounded">Publish</button>
    </form>
  </div>
</x-app-layout>
