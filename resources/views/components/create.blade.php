
<form action="{{ route('students.store') }}" method="POST">
@csrf
<input name="name" placeholder="Nombre">
<input name="year" placeholder="Año">
<input name="email" placeholder="Email">
<input name="dni" placeholder="DNI">
<button>Guardar</button>
</form>
