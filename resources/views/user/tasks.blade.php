@extends('layouts.app')

@section('content')
    <div class="container-fluid">
        <h5 class="text-secondary p-3">Tasks</h5>
        <div class="container">
            <button type="button" class="btn btn-warning mb-3" data-bs-toggle="modal" data-bs-target="#createTaskModal">
                <i class="bi bi-plus-circle me-1"></i> Create Task
            </button>
            <div class="accordion" id="accordionExample">
            @foreach($tasks as $task)
                <div class="accordion-item">
                    <h2 class="accordion-header" id="heading{{ $task->id }}">
                        <button class="accordion-button collapsed d-flex justify-content-between align-items-center"
                                type="button"
                                data-bs-toggle="collapse"
                                data-bs-target="#collapse{{ $task->id }}"
                                aria-expanded="false"
                                aria-controls="collapse{{ $task->id }}">
                            <span>{{ $task->title }}</span>
                            <span class="ms-auto">{{ $task->is_complete ? '✅ Completed' : '🕒 Pending' }}</span>
                        </button>
                    </h2>
                    <div id="collapse{{ $task->id }}"
                        class="accordion-collapse collapse"
                        aria-labelledby="heading{{ $task->id }}"
                        data-bs-parent="#accordionExample">
                        <div class="accordion-body d-flex justify-content-between align-items-start">
                            <span>{{ $task->description }}</span>
                            <span>
                                <button class="btn btn-sm btn-secondary" data-bs-toggle="modal" data-bs-target="#updateTaskModal{{ $task->id }}">
                                    <i class="bi bi-pencil-square"></i>
                                </button>

                                <form action="{{ route('tasks.delete', $task->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </span>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        </div>
    </div>
    <!-- Modal -->
    <div class="modal fade" id="createTaskModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Create Your Task</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('tasks.store') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="title">Title:</label>
                            <input type="text" name="title" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label for="description">Description</label>
                            <textarea name="description" id="description" class="form-control"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Save changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Update Modal -->
    @foreach($tasks as $task)
        <div class="modal fade" id="updateTaskModal{{ $task->id }}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Update Your Task</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('tasks.update', $task->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="title">Title:</label>
                            <input type="text" name="title" value="{{ $task->title }}" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label for="description">Description</label>
                            <textarea name="description" id="description" class="form-control">{{ $task->description }}</textarea>
                        </div>
                        <div class="mb-3">
                            <label for="is_complete">Completed</label>
                            <!-- hidden input ensures a value is always sent -->
                            <input type="hidden" name="is_complete" value="0">
                            <input type="checkbox" name="is_complete" value="1" {{ $task->is_complete ? 'checked' : '' }}>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Save changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endforeach
@endsection