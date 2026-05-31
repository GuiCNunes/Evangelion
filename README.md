# ltw04g07

## Features

**All users:**
- [x] Register a new account.
- [x] Log in and out.
- [x] Edit their profile, including name, username, password, and profile photo.

**Members:**
- [x] Browse the schedule of available fitness classes, filtering by type, trainer and day.
- [x] Enroll in and cancel enrollment from upcoming classes, subject to capacity limits.
- [x] View trainer profiles, including their specializations and the classes they teach.
- [x] Check the current availability of equipment in the main training area.
- [x] Leave ratings and reviews for classes they have attended.

**Trainers:**
- [x] Manage their public profile, including bio, specializations, and certifications.
- [x] View the roster of members enrolled in their classes.
- [x] Track and manage their assigned class schedule.

**Admins:**
- [x] Manage members and trainers (create, update, and delete accounts).
- [x] Manage the class catalog (create, edit, and remove classes) and assign trainers to them.
- [x] Manage equipment in the main training area (add, update availability status, and remove items).
- [x] Elevate a user to admin status.
- [x] Analytics dashboard with gym-wide metrics.

**Extra:**
- [x] Membership Plans — members can browse and select a plan (Basic, Intermediate, Premium).
- [x] Admin Analytics Dashboard — most popular classes, equipment status, enrollment metrics.
- [x] REST API — public JSON endpoints for classes, trainers and equipment.
- [x] Contact & Feedback — contact form saves messages to the database; admins can view and manage them.

## Security

- SQL injection protected via PDO prepared statements.
- XSS mitigated via `htmlspecialchars` on all output.
- CSRF protection on all forms via token validation.
- Passwords hashed with `password_hash` (bcrypt).

## Running

    sqlite3 database/database.db < database/database.sql
    php -S localhost:9000

## API

| Endpoint | Parameters | Description |
|---|---|---|
| `api/api_classes.php` | `type`, `day`, `trainer` | List of fitness classes |
| `api/api_trainers.php` | — | List of trainers |
| `api/api_equipment.php` | `type` | List of equipment |

## Credentials

All accounts use password `1234`.

| Role | Email |
|---|---|
| Admin | admin@evangelion.pt |
| Trainer | guilherme.nunes@evangelion.pt |
| Trainer | carlos.costa@evangelion.pt |
| Trainer | andre.restivo@evangelion.pt |
| Trainer | henrique.oliveira@evangelion.pt |
| Member | cristiano.ronaldo@evangelion.pt |
| Member | lionel.messi@evangelion.pt |
| Member | neymar.jr@evangelion.pt |
| Member | kylian.mbappe@evangelion.pt |
| Member | erling.haaland@evangelion.pt |
| Member | zlatan.ibrahimovic@evangelion.pt |
| Member | mohamed.salah@evangelion.pt |
| Member | feupinho@evangelion.pt |
