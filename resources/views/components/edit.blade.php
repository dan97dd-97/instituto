<form action="{{ route('students.update', $student->id) }}" method="POST">
    @csrf
    @method('PUT')
    <input name="name" value="{{ $student->name }}">
    <input name="year" value="{{ $student->year }}">
    <input name="email" value="{{ $student->email }}">
    <input name="dni" value="{{ $student->dni }}">
    <button>Actualizar</button>
</form>
