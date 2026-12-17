# 🌸 Floristería — Acceso a Datos en Laravel 12 <!-- omit in toc -->

Práctica de acceso y manipulación de datos en **Laravel 12** utilizando MySQL, implementando un CRUD completo sobre la tabla `flores` mediante tres enfoques distintos: **SQL directo**, **Query Builder** y **Eloquent ORM**.

## **Índice** <!-- omit in toc -->
- [🚀 Instalación y puesta en marcha](#-instalación-y-puesta-en-marcha)
- [📋 Estructura de la Base de Datos](#-estructura-de-la-base-de-datos)
- [📊 Comparación de los 3 niveles](#-comparación-de-los-3-niveles)
- [🧠 Sesión: controladores, vistas y CRUD](#-sesión-controladores-vistas-y-crud)
  - [Rutas disponibles](#rutas-disponibles)
  - [Problemas comunes y particularidades](#problemas-comunes-y-particularidades)
  - [Pruebas realizadas](#pruebas-realizadas)

## 🚀 Instalación y puesta en marcha

**Requisitos**: Laragon o XAMPP (Apache y MySQL en marcha), PHP 8.x, Composer y Git.

1. Clonar el repositorio e instalar dependencias: abre la terminal y accede a la carpeta donde guardar el proyecto, ahí ejecuta los siguientes comandos.
   ```bash
   cd C:/laragon/www # ruta alternativa si usas XAMPP  C:/xampp/htdocs
   git clone https://github.com/dsanchezg-campus/floristeria.git
   cd floristeria
   composer install
   ```
2. Configurar .env con credenciales de tu base de datos (conexión MySQL) y servidor:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   - Tras ejecutar los comandos, configura la BD en archivo `.env`:
    ```bash  
    DB_CONNECTION=mysql       # Indica tu base de datos (MySQL, PostgreSQL...)
    DB_HOST=127.0.0.1         # Dirección de localhost
    DB_PORT=3306              # Puerto de la base de datos (ejemplo de MySQL)
    DB_DATABASE=floristeria   # Nombre de la base de datos
    DB_USERNAME=root          # Usuario de acceso de la base de datos (root por defecto) 
    DB_PASSWORD=              # Contraseña de la base de datos (no la compartas)
    ```
3. Ejecuta los comandos para las migraciones, responde 'yes' si te pide crear nueva BD. Asegurate de tener iniciada tu base de datos
   ```bash
   php artisan migrate --seed
   ```
4. Accede a la dirección desde un navegador según tu servidor (Laragon, XAMPP, etc.)
   - Laragon: `http://floristeria.test/flores`
   - XAMPP: `http://localhost/floristeria/flores`
   - Si no tienes servidor ejecuta el siguiente comando y accede desde la url:
    ```bash
    php artisan serve     # http://127.0.0.1:8000
    ```
| Quiero... | Comando |
|-----------|---------|
| Ver las rutas | `php artisan route:list` |
| Ver qué migraciones hay | `php artisan migrate:status` |
| Deshacer la última migración | `php artisan migrate:rollback --step=1` |
| Borrar todo y rehacer la BD | `php artisan migrate:fresh` |
| Probar código a mano | `php artisan tinker` |

## 📋 Estructura de la Base de Datos

* **Tabla:** `flores`
* **Modelo:** `App\Models\Flor`
* **Campos:** `id`, `nombre`, `color`, `temporada`, `precio`, `stock`, `created_at`, `updated_at`

## 📊 Comparación de los 3 niveles

| Aspecto | Nivel 1 (SQL directo) | Nivel 2 (Query Builder) | Nivel 3 (Eloquent) |
| :--- | :--- | :--- | :--- |
| **¿Cuántas líneas necesitas para listar todos?** | 1 línea de consulta (`DB::select('SELECT * FROM flores')`) | 1 línea de consulta (`DB::table('flores')->get()`) | 1 línea de consulta (`Flor::all()`) |
| **¿Necesitas escribir SQL?** | Sí, el 100 % de las consultas en texto (`SELECT`, `INSERT`, `UPDATE`, `DELETE`) | No, se encadenan métodos PHP (`->where()`, `->orWhere()`, `->orderBy()`, `->count()`, `->avg()`, etc.) | No, se usan métodos del modelo `Flor` (`all()`, `findOrFail()`, `create()`, `save()`, `delete()`) |
| **¿Qué devuelve: arrays u objetos?** | Un **array** de PHP con objetos genéricos `stdClass` | Una **Colección** (`Collection`) de objetos genéricos (o un solo objeto si usas `first()`) | Una **Colección** de objetos del modelo `Flor` en `all()`/`get()`, o una instancia `Flor` en `findOrFail()` |
| **¿Cuál te parece más legible?** | El menos legible en consultas largas (como el `INSERT` con 7 parámetros o varios `LIKE`) | Más legible y estructurado gracias al encadenamiento de métodos sin mezclar texto SQL | El más limpio, corto y fácil de leer (`Flor::findOrFail($id)`, `$flor->save()`, `$flor->delete()`) |
| **¿Cuál usarías en un proyecto real? ¿Por qué?** | Solo para consultas muy complejas u optimizaciones puntuales donde el ORM no llegue | Para estadísticas rápidas o reportes sin necesidad de usar modelos completos | Usaría **Eloquent**, porque evita código repetitivo (gestiona `created_at` y `updated_at` automáticamente sin poner `now()` a mano), simplifica errores 404 con `findOrFail()`, protege contra inyección SQL y facilita trabajar con relaciones entre tablas, también es más fácil de mantener y revisar |

## 🧠 Sesión: controladores, vistas y CRUD

### Rutas disponibles

| Método | URI | Nombre / Acción / Origen |
| :--- | :--- | :--- |
| `GET\|HEAD` | `/` | `routes/web.php:8` |
| `GET\|HEAD` | `flores` | `flores.index › FlorController@index` |
| `POST` | `flores` | `flores.store › FlorController@store` |
| `GET\|HEAD` | `flores/create` | `flores.create › FlorController@create` |
| `GET\|HEAD` | `flores/{flor}` | `flores.show › FlorController@show` |
| `PUT\|PATCH` | `flores/{flor}` | `flores.update › FlorController@update` |
| `DELETE` | `flores/{flor}` | `flores.destroy › FlorController@destroy` |
| `GET\|HEAD` | `flores/{flor}/edit` | `flores.edit › FlorController@edit` |
| `GET\|HEAD` | `nivel1/flores` | `routes/web.php:34` |
| `GET\|HEAD` | `nivel1/flores/actualizar-precio/{id}/{precio}` | `routes/web.php:84` |
| `GET\|HEAD` | `nivel1/flores/actualizar-stock/{id}/{stock}` | `routes/web.php:80` |
| `GET\|HEAD` | `nivel1/flores/baratos/{precio}` | `routes/web.php:51` |
| `GET\|HEAD` | `nivel1/flores/eliminar/{id}` | `routes/web.php:88` |
| `GET\|HEAD` | `nivel1/flores/filtro/{texto}` | `routes/web.php:40` |
| `GET\|HEAD` | `nivel1/flores/insertar` | `routes/web.php:65` |
| `GET\|HEAD` | `nivel1/flores/stats` | `routes/web.php:54` |
| `GET\|HEAD` | `nivel1/flores/{id}` | `routes/web.php:37` |
| `GET\|HEAD` | `nivel2/flores` | `routes/web.php:106` |
| `GET\|HEAD` | `nivel2/flores/actualizar-precio/{id}/{precio}` | `routes/web.php:166` |
| `GET\|HEAD` | `nivel2/flores/actualizar-stock/{id}/{stock}` | `routes/web.php:162` |
| `GET\|HEAD` | `nivel2/flores/buscar/{texto}` | `routes/web.php:134` |
| `GET\|HEAD` | `nivel2/flores/eliminar/{id}` | `routes/web.php:170` |
| `GET\|HEAD` | `nivel2/flores/filtro/{valor}` | `routes/web.php:112` |
| `GET\|HEAD` | `nivel2/flores/insertar` | `routes/web.php:148` |
| `GET\|HEAD` | `nivel2/flores/stats` | `routes/web.php:125` |
| `GET\|HEAD` | `nivel2/flores/{id}` | `routes/web.php:109` |
| `GET\|HEAD` | `nivel3/flores` | `routes/web.php:191` |
| `GET\|HEAD` | `nivel3/flores/actualizar-precio/{id}/{precio}` | `routes/web.php:232` |
| `GET\|HEAD` | `nivel3/flores/actualizar-stock/{id}/{stock}` | `routes/web.php:225` |
| `GET\|HEAD` | `nivel3/flores/eliminar/{id}` | `routes/web.php:241` |
| `GET\|HEAD` | `nivel3/flores/filtro/{valor}` | `routes/web.php:201` |
| `GET\|HEAD` | `nivel3/flores/insertar` | `routes/web.php:211` |
| `GET\|HEAD` | `nivel3/flores/{id}` | `routes/web.php:196` |


### Problemas comunes y particularidades

* **Fechas erróneas**
  * Los timestamps pueden generar desfases o inconsistencias por diferencias de zona horaria y localización entre el servidor, la base de datos y el usuario. Para evitarlo, este proyecto centraliza la configuración horaria mediante `APP_TIMESTAMP` en el archivo .env.
  
  * SQL directo y Query Builder no rellenan las fechas:
    ```php
    DB::update('UPDATE bebidas SET precio = ?, updated_at = NOW() WHERE id = ?', [$precio, $id]);
    DB::table('bebidas')->insert([..., 'created_at' => now(), 'updated_at' => now()]);
    ```

    Eloquent sí las rellena solo:
    ```php
    $flor->update($datos)  // $datos no incluye las fechas, Eloquent se encarga 
    ```

* **Controlador y rutas**
  
  - **E11 - No accede a la ruta**: La ruta estática `/create` debe declararse siempre antes que la dinámica `/{id}`, ya que Laravel evalúa las rutas de arriba abajo y ejecuta la primera coincidencia. Si `/{id}` va primero, actúa como comodín que captura cualquier texto, asi ejecuta la ruta `/{id}` con "create" como parámetro, lo que dara un `error 404`, y queda bloqueado el acceso al método `create()`, que nunca se ejecuta.
  
  - **Fallo al pasar parámetros**: Si defines tus rutas con nombres en español usando `Route::resource('flores', FlorController::class)`, es posible que notes que el Route Model Binding falla y el controlador recibe una instancia vacía. 
  
    Esto sucede porque el sistema interno de Laravel aplica reglas de singularización en inglés, transformando `flores` en `{flore}` en lugar de `{flor}`, por lo que no coincide con la variable `$flor` que espera tu controlador.

    **Solución:**
    Indícale explícitamente el nombre correcto del parámetro usando el método `parameters`:

* **Operaciones CRUD**
  * **No se guardan los cambios**: Sin `$fillable` configurado en el modelo, Eloquent bloquea la asignación masiva por seguridad y lanza `MassAssignmentException` al intentar crear o actualizar registros con `create()` o `update()`. Definir `$fillable` especifica qué campos de la tabla se pueden modificar de forma segura.
  
  * **Parámetros `?`**: nunca valores dentro del SQL par evitar inywcciones SQL malintencionadas
  ```php
  DB::update('UPDATE flores SET precio = ?, updated_at = ? WHERE id = ?', [$precio, now(), $id]); // protege contra inyecciones
  DB::update('UPDATE flores SET precio = '$precio', updated_at = 'now()' WHERE id = '$id''); // vulnerable 
  ```

### Pruebas realizadas

| Prueba | Resultado esperado | Resultado obtenido |
| :--- | :--- | :--- |
| Enviar el alta vacío | Errores de validación, nada se guarda | Bloquea el envío, muestra los mensajes de validación en el formulario y no inserta ningún registro en `flores` |
| Alta con un número negativo en un campo que no lo admite | Error con tu mensaje | Rechaza el valor negativo, muestra el mensaje de error personalizado y no guarda el registro |
| Alta válida | Aparece en el listado con aviso | Guarda la flor en la base de datos, redirige al listado y muestra el aviso de Flor creada |
| Editar y cambiar un valor | El listado muestra el valor nuevo | Actualiza el registro en la base de datos y refleja el nuevo dato en el listado con su aviso correspondiente |
| Borrar un registro | Desaparece del listado con aviso | Solicita confirmación, elimina el registro de la base de datos y muestra el aviso de borrado tras redirigir |
| Abrir un `id` que no existe | Error 404 | Devuelve la página de error `404 Not Found` sin lanzar errores de base de datos no capturados |
| Quitar `@csrf` de un formulario | Error 419 (vuelve a ponerlo) | Devuelve error `419 Page Expired` al enviar el formulario; al restaurar `@csrf`, vuelve a funcionar con normalidad |

