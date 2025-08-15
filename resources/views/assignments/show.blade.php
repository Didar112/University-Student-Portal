<x-app-layout>
  <x-slot name="header"><h2 class="font-semibold text-xl">{{ $assignment->title }}</h2></x-slot>
  <div class="p-6 space-y-4">
    <p>{{ $assignment->description }}</p>
    @if($assignment->file_path)
      <a class="text-blue-600 underline" href="{{ asset('storage/'.$assignment->file_path) }}" download>Download Attachment</a>
    @endif

    @if(auth()->user()->isStudent())
      <form class="space-y-2" method="POST" action="{{ route('submissions.store',$assignment) }}" enctype="multipart/form-data">
        @csrf
        <label class="block">Upload your work</label>
        <input type="file" name="file" class="border rounded p-2" required>
        <textarea name="message" class="border rounded p-2 w-full" placeholder="Message (optional)"></textarea>
        <button class="px-3 py-2 bg-green-600 text-white rounded">Submit</button>
      </form>
    @endif
  </div>
</x-app-layout>
