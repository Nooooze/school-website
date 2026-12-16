# HSGG Learning Platform

An e-learning website built for the **HSGG** (a secondary school) to help students transitioning from primary school (Grundschule) into the 5th grade of Gymnasium close knowledge gaps in core subjects. The platform gives students and parents a single, easy-to-navigate place to find explanatory texts, practice worksheets, and self-checking exercises — without requiring deep technical understanding to use.

> University project — Software Engineering course, FH Aachen (SWE Group B1), Oct 2024 – Jan 2025.

## Background

Many students struggle with the jump from Grundschule to Gymnasium, partly due to social factors but largely due to differing knowledge levels across students. HSGG wanted a website that would let 5th-graders (and their parents) close these gaps independently, through worksheets and clearly explained texts — while staying simple enough for any user, regardless of technical skill, to navigate.

## Features

- **Worksheets & explanatory texts** — downloadable PDF worksheets alongside texts that explain the underlying topics, categorized by subject
- **Self-checking practice formulas** — interactive exercises in two styles:
  - *Variable style* (e.g. `1 + x = 3`) — the student fills in the unknown variable
  - *Blank style* (e.g. `1 + __ = 3`) — the student fills in the blank directly
  - Both styles can be checked instantly via a button, which verifies the answer against the correct value stored for that exercise
- **Mental-math practice tool** — auto-generated arithmetic exercises (separate from teacher-created worksheets) so students can practice ahead of what their teacher assigns
- **Role-based permissions** — three roles: **Student**, **Teacher**, and **Admin**; Admins can create and manage teacher accounts
- **Search & topic linking** — a keyword search across texts, plus visibility into related topics so students can explore connected material
- **Contact form** — lets students/parents reach a specific teacher directly
- **Bilingual support** — the site can be switched between German and English
- **Accessibility** — high-contrast design for readability, with every topic reachable within 3 clicks of navigation

## Tech stack

| Layer | Technology |
|---|---|
| Backend logic & data handling | PHP |
| Frontend interactivity | JavaScript |
| Structure & styling | HTML, CSS |
| Database | MariaDB |
| Dependency management | Composer |

## Requirements covered

The project was scoped and delivered against a defined set of must-have (MUSS) and should-have (SOLL) requirements, all completed by the project deadline:

- Display of texts, formulas, and images
- PDF worksheet downloads
- Keyword search across texts
- Editable, self-verifying practice formulas (both exercise styles)
- Every topic reachable within 3 clicks; related topics surfaced to the user
- High-contrast, accessible design
- Delivered within the agreed timeframe (January 2025)

## Team & process

Built by a 7-person team over roughly 10 weeks, using an agile process with weekly sprints, a shared backlog, and iterative feedback — around 225 hours of combined development time. Requirements engineering was done early, which meant most late-arriving requirements had already been anticipated during initial planning.

## Status

Completed as a university coursework project (graded 1.5). This repository is a snapshot of that project kept for portfolio purposes.



## My Contributions

### Development
- Developed the contact form.
- Implemented the frontend and backend of the login functionality.
- Supported the development team in delivering high-quality software.

### Quality Assurance
- Performed manual functional testing.
- Tested different user scenarios and verified expected application behavior.

### Project & Team Responsibilities
- Took responsibility for product-related tasks and priorities.
- Supported and coordinated the development team throughout the project.
- Worked closely with the team to maximize the quality and results of the product.
- Maintained communication with stakeholders and incorporated feedback to improve the product.
- Documented team members' working hours and project contributions.
