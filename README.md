# 🌸 Floristería — Acceso a Datos en Laravel 12 <!-- omit in toc -->

Práctica de acceso y manipulación de datos en **Laravel 12** utilizando MySQL, implementando un CRUD completo sobre la tabla `flores` mediante tres enfoques distintos: **SQL directo**, **Query Builder** y **Eloquent ORM**.

## **Índice** <!-- omit in toc -->
- [🚀 Instalación y puesta en marcha](#-instalación-y-puesta-en-marcha)
- [📋 Estructura de la Base de Datos](#-estructura-de-la-base-de-datos)
- [📊 Comparación de los 3 niveles](#-comparación-de-los-3-niveles)
- [🧠 Sesión: controladores, vistas y CRUD](#-sesión-controladores-vistas-y-crud)
  - [Rutas disponibles](#rutas-disponibles)
  - [Problemas comunes y soluciones](#problemas-comunes-y-soluciones)
  - [Pruebas realizadas](#pruebas-realizadas)

## 🚀 Instalación y puesta en marcha

1. Clonar el repositorio e instalar dependencias:
   ```bash
   git clone https://github.com/dsanchezg-campus/floristeria.git
   cd floristeria
   composer install
   ```
2. Configurar .env con credenciales de tu base de datos (conexión MySQL) y servidor
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
3. Ejecutar migraciones, responde 'yes' si te pide crear nueva BD
   ```bash
   php artisan migrate --seed
   ```
4. Ejecutar en navegador según tu servidor (Laragon, XAMPP, etc.)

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

### Problemas comunes y soluciones

* **Controlador y rutas**
  
  - La ruta estática /create debe declararse siempre antes que la dinámica /{id}, ya que Laravel evalúa las rutas de arriba abajo y ejecuta la primera coincidencia. Si /{id} va primero, actúa como comodín que captura cualquier texto, asi ejecuta la ruta /{id} con "create" como parámetro, lo que dara un error, normalmente 404, y queda bloqueado el acceso al método create(), que nunca se ejecuta.
  
  - Si defines tus rutas con nombres en español usando `Route::resource('flores', FlorController::class)`, es posible que notes que el Route Model Binding falla y el controlador recibe una instancia vacía. 

    Esto sucede porque el sistema interno de Laravel aplica reglas de singularización en inglés, transformando `flores` en `{flore}` en lugar de `{flor}`, por lo que no coincide con la variable `$flor` que espera tu controlador.

    **Solución:**
    Indícale explícitamente el nombre correcto del parámetro usando el método `parameters`:

### Pruebas realizadas


