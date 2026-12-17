@if ($errors->any())
    <ul style="color:red">
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
@endif

<p>
    <label>Nombre<br>
        <input type="text" name="nombre" value="{{ old('nombre', $flor->nombre ?? '') }}">
    </label>
</p>
<p>
    <label>Color<br>
        <input type="text" name="color" value="{{ old('color', $flor->color ?? '') }}">
    </label>
</p>
<p>
    <label>Temporada<br>
        <select name="temporada">
            <option value="primavera" {{ old('temporada', $flor->temporada ?? '') == 'primavera' ? 'selected' : '' }}>Primavera</option>
            <option value="verano" {{ old('temporada', $flor->temporada ?? '') == 'verano' ? 'selected' : '' }}>Verano</option>
            <option value="otoño" {{ old('temporada', $flor->temporada ?? '') == 'otoño' ? 'selected' : '' }}>Otoño</option>
            <option value="invierno" {{ old('temporada', $flor->temporada ?? '') == 'invierno' ? 'selected' : '' }}>Invierno</option>
        </select>
    </label>
</p>
<p>
    <label>Precio (€)<br>
        <input type="number" step="0.01" name="precio" value="{{ old('precio', $flor->precio ?? '') }}">
    </label>
</p>
<p>
    <label>Stock<br>
        <input type="number" name="stock" value="{{ old('stock', $flor->stock ?? '') }}">
    </label>
</p>
