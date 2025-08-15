<x-app-layout>
  <x-slot name="header"><h2 class="font-semibold text-xl">Student Dashboard</h2></x-slot>
  <div class="p-6">
    <h3 class="font-bold mb-2">Assignments</h3>
    <ul class="list-disc ml-6">
      @foreach($assignments as $a)
        <li>
          <a class="text-blue-600 underline" href="{{ route('assignments.show',$a) }}">{{ $a->title }}</a>
          @if($a->due_date) <span class="text-sm text-gray-500"> (Due: {{ $a->due_date }})</span> @endif
        </li>
      @endforeach
    </ul>

    <h3 class="font-bold mt-6 mb-2">My Submissions</h3>
    <ul class="list-disc ml-6">
      @foreach($mySubmissions as $s)
        <li>{{ $s->assignment->title }} — {{ $s->status }} @if(!is_null($s->grade)) | Grade: {{ $s->grade }} @endif</li>
      @endforeach
    </ul>

    <h3 class="font-bold mt-6 mb-2">My Results</h3>
    <ul class="list-disc ml-6">
      @forelse($myResults as $r)
        <li>{{ $r->title }} — Marks: {{ $r->marks }} | Grade: {{ $r->grade }}</li>
      @empty <li>No results yet.</li> @endforelse
    </ul>
  </div>
</x-app-layout>
