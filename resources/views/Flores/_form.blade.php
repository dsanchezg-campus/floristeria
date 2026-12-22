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
            @foreach ($temporadas as $temporada)
                <option value="{{ $temporada }}">{{ $temporada }}</option>
            @endforeach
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
<p>
    <label for="imagen" class="form-label">Foto de la flor</label>
    <input type="file" name="imagen" id="imagen" accept="image/*">
</p>
<p>
    <label>
        <input type="checkbox" name="eliminar" value="1" {{ old('eliminar', $flor->eliminar ?? false) ? 'checked' : '' }}>
        Eliminar imagen
    </label>
</p>

