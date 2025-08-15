<x-app-layout>
  <x-slot name="header"><h2 class="font-semibold text-xl">Assignments</h2></x-slot>
  <div class="p-6">
    @if(auth()->user()->isTeacher() || auth()->user()->isAdmin())
      <a href="{{ route('assignments.create') }}" class="px-3 py-2 bg-blue-600 text-white rounded">New Assignment</a>
    @endif
    <div class="mt-4 space-y-3">
      @foreach($assignments as $a)
        <div class="p-4 border rounded">
          <h3 class="font-bold"><a class="underline" href="{{ route('assignments.show',$a) }}">{{ $a->title }}</a></h3>
          <p class="text-sm text-gray-600">By: {{ $a->creator->name }} @if($a->due_date) | Due: {{ $a->due_date }} @endif</p>
        </div>
      @endforeach
    </div>
    <div class="mt-4">{{ $assignments->links() }}</div>
  </div>
</x-app-layout>
