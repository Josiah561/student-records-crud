# Student Records Manager

A CRUD web app (PHP + MySQL backend, JavaScript frontend) built by a team of five using Git, GitHub and VS Code.

## Team Members and Roles

| Member               | Role                          | Feature                | Branch             |
| -------------------- | ----------------------------- | ---------------------- | ------------------ |
| Bandong (Member 1)   | Team Leader / Repo Maintainer | Setup, database, docs  | feature/setup-docs |
| Balderama (Member 2) | Full-stack developer          | Create: add a student  | feature/create     |
| Balean (Member 3)    | Full-stack developer          | Read: list + search    | feature/read       |
| Baltazar (Member 4)  | Full-stack developer          | Update: edit a student | feature/update     |
| Baniago (Member 5)   | Full-stack developer / UI     | Delete + styling       | feature/delete     |

## Requirements

- Git
- Visual Studio Code
- Docker Desktop (Apache, PHP 8, MySQL and phpMyAdmin)

## Setup

1. Clone the repo into your Docker web folder:

   cd C:\docker-php83\src
   git clone https://github.com/Josiah561/student-records-crud.git

2. Start Docker Desktop and make sure the containers are running (`docker ps`).
3. Open phpMyAdmin (default http://localhost:8081/), log in with `root` / `rootpassword`.
4. Click **Import**, choose `database/database.sql`, and click **Go**.
5. Optional: import `database/seed.sql` for 5 sample students.
6. Open the app at `http://localhost:8082/student-records-crud/`.

Ports depend on your `docker-compose.yml`. Run `docker ps` and use the left number of each container's port mapping.

## Folder Structure

- `api/` PHP endpoints (create, read, update, delete)
- `js/` JavaScript frontend modules
- `css/` styles
- `config/` database connection
- `database/` SQL files

## Database Credentials (Docker)

These are the local Docker defaults used by the whole team:

| Setting                   | Value                                                 |
| ------------------------- | ----------------------------------------------------- |
| Host (in `config/db.php`) | `db` (the MySQL service name in `docker-compose.yml`) |
| Database name             | `student_records`                                     |
| Username                  | `root`                                                |
| Password                  | `rootpassword`                                        |

These are for local development only. Never use them on a real server.

## Team Workflow

- Nobody pushes directly to `main`.
- Every change goes through a pull request with at least one approval.
- Commit messages use the prefixes `feat:`, `fix:`, `docs:`, `style:`, `chore:`.
- Run database/seed.sql only once per laptop to avoid duplicate rows.

Team mottos:

- Balean: Code together, ship together.
- Baniago: We Commit, We Push, We Huss
- Baltazar: Take the risk or keep the change
- Balderama: Trust the process
