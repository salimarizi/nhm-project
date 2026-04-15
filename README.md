# Asset Management System

A web-based asset and inventory management system built with PHP and PostgreSQL.

## Requirements

- [Docker Desktop](https://www.docker.com/products/docker-desktop/)

## Setup

1. **Clone or copy the project folder** to your machine.

2. **Start the application:**
   ```bash
   docker compose up -d
   ```
   This will build the PHP app and start a PostgreSQL database with all data imported automatically.

3. **Open your browser and go to:**
   ```
   http://localhost:8080
   ```

4. **To stop the application:**
   ```bash
   docker compose down
   ```

> **Note:** The database is persisted in a Docker volume. To do a full reset (wipe all data and re-import):
> ```bash
> docker compose down -v
> docker compose up -d
> ```

## Demo Users

| Name | Email | Password | Role |
|---|---|---|---|
| Admin Utama | admin@demo.com | `password` | Full admin access |
| Admin Stok | stok@demo.com | `password` | Stock management |
| Atasan | atasan@demo.com | `password` | Manager / approver |
| User | user@demo.com | `password` | Regular user |
