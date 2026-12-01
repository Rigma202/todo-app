
<div class="mb-3">
    <label class="form-label">Task Title</label>

    <input type="text"
           name="title"
           class="form-control @error('title') is-invalid @enderror"
           value="{{ old('title', isset($task) ? $task->title : '') }}"
           placeholder="Enter task title">

    @error('title')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label">Description</label>

    <textarea name="description"
              class="form-control"
              rows="4"
              placeholder="Enter task description">{{ old('description', isset($task) ? $task->description : '') }}</textarea>

    @error('description')
        <div class="text-danger">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label">Priority</label>

    <select name="priority"
            class="form-select @error('priority') is-invalid @enderror">

        @foreach(['Urgent', 'High', 'Medium', 'Low'] as $priority)
            <option value="{{ $priority }}"
                {{ old('priority', isset($task) ? $task->priority : 'Medium') == $priority ? 'selected' : '' }}>
                {{ $priority }}
            </option>
        @endforeach

    </select>

    @error('priority')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<button type="submit" class="btn btn-primary">
    {{ isset($task) ? 'Update Task' : 'Save Task' }}
</button>

<a href="{{ route('tasks.index') }}" class="btn btn-secondary">
    Cancel
</a>
