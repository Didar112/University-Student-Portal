<x-app-layout>
  <x-slot name="header"><h2 class="font-semibold text-xl">Create Assignment</h2></x-slot>
  <div class="p-6">
    <form method="POST" action="{{ route('assignments.store') }}" enctype="multipart/form-data" class="space-y-3">
      @csrf
      <input name="title" class="border p-2 w-full" placeholder="Title" required>
      <textarea name="description" class="border p-2 w-full" placeholder="Description"></textarea>
      <input type="date" name="due_date" class="border p-2">
      <input type="file" name="file" class="border p-2">
      <button class="px-3 py-2 bg-blue-600 text-white rounded">Save</button>
    </form>
  </div>
</x-app-layout>
