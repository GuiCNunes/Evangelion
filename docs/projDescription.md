# Project Brief: Gym Management Platform (LTW 2026)

## Metadata
- **Course:** Web Languages and Technologies (LTW)
- **Academic Year:** 2026
- **Project Title:** Gym Management Platform
- **Team Size:** Groups of 3 students (or 2 if class numbers require)
- **Total Grade Weight:** 50% (First Delivery: 10%, Final Delivery: 40%)

---

## 1. Project Objective
Develop a fully functional, responsive website for managing a gym. The platform must facilitate fitness class browsing and enrollment, main training area equipment availability tracking, and personal trainer session bookings. It must feature robust searching/filtering, detailed profiles, feedback loops, and dynamic client-side updates.

---

## 2. Technology Stack & Constraints

### Approved Core Technologies
* **Frontend (Structure):** Semantic HTML
* **Frontend (Styling):** Native CSS (Mobile-first, responsive, uniform/generic rules where applicable)
* **Frontend (Behavior):** Vanilla JavaScript
* **Asynchronous Features:** Ajax / JSON (Live schedule updates, async data refreshes)
* **Backend:** Pure PHP (Dynamic page generation, server-side scripting)
* **Database:** SQLite via PHP Data Objects (PDO)

### Strict Restrictions
> [!CAUTION]
> * **No Frameworks Allowed:** Do not use Laravel, Bootstrap, jQuery, Tailwind, or any other high-level frameworks.
> * **Helper Libraries:** Must consult and receive approval from the instructor before using *any* small helper library.
> * **Plagiarism:** Code from other sources used without proper attribution will result in immediate failure.

---

## 3. Security Requirements
The platform must implement standard defensive coding practices to mitigate web vulnerabilities:
* **SQL Injection:** Use PDO prepared statements exclusively for all database interactions.
* **Cross-Site Scripting (XSS):** Sanitize and escape all user inputs and outputs.
* **Cross-Site Request Forgery (CSRF):** Generate and validate anti-CSRF tokens for all state-changing requests.
* **Authentication Security:** Store user passwords securely using strong hashing and salting techniques (e.g., `password_hash()`).

---

## 4. User Roles & Access Matrix

### Global Requirements (All Users)
* Register a new account.
* Log in and log out safely.
* Edit personal profile details (Name, username, password, profile photo).

### Role-Specific Requirements

#### A. Members (Gym Clients)
* **Class Discovery:** Browse and view fitness class schedules (Yoga, Spinning, HIIT, Pilates, etc.).
* **Search/Filter:** Filter classes by type, trainer, day, or time.
* **Enrollment:** Join or cancel upcoming classes (strictly bounded by class capacity limits).
* **Trainer Profiles:** View personal trainer profiles, specializations, and their class assignments.
* **Equipment Status:** Check real-time availability of equipment in the main training floor (e.g., treadmills, bikes, benches).
* **Feedback:** Submit ratings and reviews for classes attended.

#### B. Trainers
* **Profile Management:** Curate public bio, specializations, and professional certifications.
* **Roster Access:** View lists of members enrolled in their scheduled classes.
* **Schedule Tracking:** View and manage their own assigned class schedule.

#### C. Administrators
* **User Management:** Create, update, and deactivate member and trainer accounts.
* **Class Administration:** Manage the catalog (create, edit, delete classes) and assign trainers.
* **Asset Management:** Add, remove, and update the real-time availability status of training equipment.
* **Access Control:** Elevate standard users to administrative status.
* **System Oversight:** Supervise all general platform mechanics.

---

## 5. Extra / Innovative Features (Optional Upgrades)
*To give the project a unique identity, choose an interest-driven subset of these features:*
* **Personal Training Bookings:** Direct 1-on-1 trainer scheduling.
* **Tiered Membership Plans:** Implementation of plans (Basic, Premium) with gated access rules.
* **Equipment Reservation:** Booking specific equipment for scheduled time blocks.
* **Class Waitlists:** Automated queuing and enrollment when spots free up.
* **Progress Tracking:** Logging metrics, fitness goals, and displaying charts/statistics.
* **Notification Engine:** In-app or email updates for bookings, waitlists, and renewals.
* **Trainer Analytics Dashboard:** Data visualizations on attendance and ratings.
* **Admin Analytics Dashboard:** System-wide metrics (popular classes, retention, equipment use).
* **Nutrition Portals:** Trainer-curated meal/calorie plans assigned to members.
* **Ticketing & Disputes:** Member reporting for equipment malfunctions/issues.
* **REST API:** Endpoints exposed for third-party consumption of schedules and availability.
* **Marketing Enhancements:** Highlighting specific classes or trainers on the homepage.

---

## 6. Implementation Timeline & Work Plan

| Phase | Timeline | Focus & Deliverables |
| :--- | :--- | :--- |
| **Phase 1** | Weeks 7–9 | **Mockups, Architecture & Layouts**<br>• Create UI mockups & navigation diagrams.<br>• Draft SQLite database schema.<br>• Code semantic HTML and structural CSS (base/reset, components) for 3 selected pages.<br>• **Milestone: First Delivery (End of Week 9)** |
| **Phase 2** | Weeks 10–11 | **Backend & Core Logic**<br>• Initialize database using final SQL script.<br>• Build primary dynamic pages using PHP. |
| **Phase 3** | Weeks 12–13 | **Interactivity, Extensions & Hardening**<br>• Implement JavaScript, Ajax requests, and JSON payloads.<br>• Integrate optional extra features or REST API.<br>• Address security criteria, run testing, clean code.<br>• **Milestone: Final Delivery & Demo (End of Week 13)** |

---

## 7. Grading Policy & Rubrics

### First Delivery (10% of Final Grade)
*Focuses purely on the frontend structure and responsive styling of 3 key pages:*
1.  **Semantic HTML:** Proper selection and application of structural components.
2.  **CSS Organization:** Hierarchical setup (Resets $\rightarrow$ Reusable Components $\rightarrow$ Specific Page Adjustments).
3.  **File Architecture:** Clean separation of presentation layers and asset directory design.
4.  **Responsive Layouts:** Graceful responsiveness on mobile viewports.

### Final Delivery (40% of Final Grade)
*Evaluated on the completed ecosystem across five distinct vectors:*
* **Complexity:** Volume and depth of successfully integrated baseline and extra features.
* **Security:** Solid protection against XSS, CSRF, Injection, and insecure storage.
* **Technology Application:** Framework-free proficiency in vanilla HTML, CSS, JS, Ajax, and PHP.
* **Code Quality:** Uniform design patterns, structural organization, readability, and adherence to clean naming.
* **User Interface (UI/UX):** Usability, intuition, layout flow, and cross-device compatibility.

---

## 8. Git Workflow & Delivery Instructions

### Repository Setup Validation Test
To verify the build environment, ensure the repository can run from scratch locally:
```bash
git clone <your_repo_url>
git checkout final-delivery-v1
php -S localhost:9000
# Target URL: http://localhost:9000/
