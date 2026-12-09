{{-- One key per rendered form; a double submit or retry replays the first result (Backend.md). --}}
<input type="hidden" name="_idempotency_key" value="{{ old('_idempotency_key', (string) \Illuminate\Support\Str::uuid()) }}">
