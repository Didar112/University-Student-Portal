<x-app-layout>
  <x-slot name="header"><h2 class="font-semibold text-xl">Teacher/Admin Dashboard</h2></x-slot>
  <div class="p-6">
    <a href="{{ route('assignments.create') }}" class="px-3 py-2 bg-blue-600 text-white rounded">New Assignment</a>
    <a href="{{ route('results.create') }}" class="px-3 py-2 bg-green-600 text-white rounded ml-2">Publish Result</a>

    <h3 class="font-bold mt-6 mb-2">Your Assignments</h3>
    <ul class="list-disc ml-6">
      @foreach($assignments as $a)
        <li><a class="text-blue-600 underline" href="{{ route('assignments.show',$a) }}">{{ $a->title }}</a></li>
      @endforeach
    </ul>

    <h3 class="font-bold mt-6 mb-2">Recent Submissions</h3>
    <ul class="list-disc ml-6">
      @foreach($recentSubmissions as $s)
        <li>{{ $s->student->name }} → {{ $s->assignment->title }} ({{ $s->status }})
          @if(!is_null($s->grade)) | Grade: {{ $s->grade }} @endif
        </li>
      @endforeach
    </ul>
  </div>
</x-app-layout>
