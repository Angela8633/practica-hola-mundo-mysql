# Practica: Hola mundo con MySQL y Docker Compose

Esta practica crea una aplicacion web en PHP que muestra "Hola mundo" y se conecta a una base de datos MySQL.

## Servicios

- `app`: servidor PHP con Apache.
- `db`: base de datos MySQL 8.0.

## Ejecutar

```bash
docker compose up -d --build
```

Luego abrir:

```text
http://localhost:8081
```

## Detener

```bash
docker compose down
```

Para borrar tambien los datos de MySQL:

```bash
docker compose down -v
```
