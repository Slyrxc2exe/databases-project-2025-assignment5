# Assignment 5 – Input Component (Team of 2)

This folder contains a minimal, working input facility for 4 entities and 2 relationships, chosen from the A2 schema.

## Chosen objects
**Entities (4):** Student, Instructor, Course, Team  
**Relationships (2):** Enrollment (Student↔Course), Teaches (Instructor↔Course)

All objects exist in the A2 schema. Student/Instructor are ISA subtypes of Person.

## How to run (CLAMV or local PHP)
1. Put this folder as your web root (or symlink). Ensure PHP can include files by absolute paths used here (`/index.php`, etc.).
2. Edit `db.php` with your MySQL credentials and database name.
3. Make sure your tables exist with (compatible) columns:
   - `person(person_id AI PK, first_name, last_name, email, person_type)`
   - `student(student_id PK FK->person.person_id, matric_no, study_program)`
   - `instructor(instructor_id PK FK->person.person_id, office, title)`
   - `course(course_id AI PK, code, name, semester)`
   - `team(team_id AI PK, name, formed_on DATE NULL)`
   - `enrollment(student_id FK, course_id FK, enrollment_role, enrolled_on DATE)`
   - `teaches(instructor_id FK, course_id FK)`
   If your column names differ slightly, adjust the small INSERT/SELECT statements accordingly.
4. Visit `/index.php` — the **Maintenance hub** with links to all forms.

## Notes for graders
- Primary keys are **not** entered by users (AUTO_INCREMENT or generated in server-side inserts).
- Relationship forms display **meaningful attributes** in selectors (matric_no / name / code / email).
- Each insert page shows success/error feedback and a link to the maintenance hub.
