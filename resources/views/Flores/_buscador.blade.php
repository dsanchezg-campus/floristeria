<p>
    <label>Flor: <input type="text" name="nombre" id="flor" value=""></label>
</p>
<p>
    <label>Color: <input type="text" name="color" id="color" value=""></label>
</p>
<p>
    <label>Temporada:
        <select name="temporada" id="temporada">
            <option value="">Todas las temporadas</option>
            @foreach ($temporadas as $temporada)
                <option value="{{ $temporada }}">{{ $temporada }}</option>
            @endforeach
        </select>
    </label>
</p>
<p>
    <label>Disponible:
        <select name="disponible" id="disponible">
            <option value="">Todas</option>
            <option value="disponible">Disponible</option>
            <option value="no disponible">No disponible</option>
        </select>
    </label>
</p>
