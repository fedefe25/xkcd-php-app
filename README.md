# XKCD PHP App – Technical Test

Autor: Federico Ferreira  
GitHub: https://github.com/fedefe25

## Descripción

La aplicación consume la API pública de XKCD y ofrece navegación entre cómics, selección por número y gestión de favoritos persistentes.

Se implementaron buenas prácticas de manejo de errores, logging y acceso a datos seguro mediante PDO y consultas preparadas.

---

## Funcionalidades

- Mostrar el último cómic disponible.
- Navegar entre cómics:
  - Previous
  - Next
  - Random
- Buscar cómic por número.
- Marcar y desmarcar cómics como favoritos.
- Manejo de límites de navegación:
  - Si se intenta ir antes del primer cómic o después del último, se muestra un error.
- Endpoint API que devuelve los favoritos en formato JSON.
- Logging estructurado por request.
- Identificación única de cada request (`request_id`).

---

## Acceso a datos (Requerimiento no funcional)

La persistencia de favoritos se implementa utilizando:

* **PDO (PHP Data Objects)**
* **SQLite**
* **Consultas preparadas** (`prepare()` + `execute()`)

Esto permite:

* Evitar concatenación de variables en SQL
* Reducir riesgos de inyección SQL
* Mantener independencia del motor de base de datos

Base de datos:

```
data/app.sqlite
```

Tabla:

```
favorites (
  num INTEGER PRIMARY KEY,
  created_at TEXT
)
```

Archivos relacionados:

* `src/db.php` → conexión PDO y creación del esquema
* `src/favorites_repo.php` → operaciones CRUD con prepared statements

---

## Logging

Todos los eventos se registran en:

```
logs/app.log
```

Formato JSON con:

* timestamp (UTC)
* nivel (INFO / ERROR)
* evento
* contexto

Cada request genera un `request_id` para facilitar el seguimiento.

---

## Estructura del proyecto

```
public/
  index.php        → Interfaz web
  api.php          → Endpoint de favoritos (JSON)

src/
  service.php        → Lógica de navegación
  xkcd_repo.php      → Cliente API XKCD
  favorites_repo.php → Acceso a datos (PDO)
  db.php             → Conexión SQLite
  logger.php         → Logging

data/
  app.sqlite         → Base de datos

logs/
  app.log
```

---

## Requisitos

* PHP 8.x
* Extensiones habilitadas:

    * pdo_sqlite
    * sqlite3

Verificar:

```
php -m
```

---

## Ejecución

Desde la raíz del proyecto:

```
php -S localhost:8000 -t public
```

Abrir en el navegador:

Aplicación:

```
http://localhost:8000/
```

API:

```
http://localhost:8000/api.php
```

---

## Ejemplo de respuesta API

GET /api.php

```json
{
  "request_id": "a1b2c3",
  "count": 2,
  "favorites": [12, 45]
}
```

---

## Decisiones técnicas

* SQLite para simplificar la instalación y ejecución.
* PDO para mantener portabilidad y seguridad.
* Consultas preparadas en todas las operaciones de base de datos.
* Separación por capas:

    * presentación (`public`)
    * lógica (`service`)
    * acceso a datos (`repository`)
    * infraestructura (`db`, `logger`)
* Manejo de errores con excepciones.
* Logging estructurado en formato JSON.

---

## Notas

* Las carpetas `data` y `logs` se crean automáticamente si no existen.
* La aplicación consume la API pública de XKCD: https://xkcd.com/json.html
