<h1>Edit Todo</h1>

<form action="{{ route('todos.update', $todo) }}" method="POST">

    @csrf
    @method('PUT')

    <input
        type="text"
        name="title"
        value="{{ $todo->title }}"
        class="form-control"
    >

    <button type="submit" class="btn btn-primary mt-3">
        Update Todo
    </button>

</form>