# UNiDIGI Multi Form Submission Portal

A PHP-based demo project for student form registration and submission. The app includes user registration, login, a form dashboard, seven form pages, JSON-based demo storage, and a submission success popup.

## Features

- User registration and login
- Dashboard listing all available forms
- Seven form modules:
  - Student Details Form
  - Course Selection Form
  - Club Selection Form
  - Student Leave Form
  - Medical Leave Form
  - Feedback Form
  - Internship / Placement Form
- Logged-in user details are auto-filled in forms
- Users can view their latest submission for each form
- JSON file storage for demo use
- Shared submission popup

## Tech Stack

- PHP
- HTML
- CSS
- JSON files for simple demo storage

## Project Structure

```text
MultiForm_Submission/
├── index.php
├── login.php
├── register.php
├── logout.php
├── 0001.php ... 0007.php
├── popup.php
├── forms.css
├── style.css
├── style1.css
├── style2.css
├── assets/
│   └── images/
├── users/
│   └── users.example.json
├── submissions/
│   ├── form_0001.example.json
│   ├── form_0002.example.json
│   ├── form_0003.example.json
│   ├── form_0004.example.json
│   ├── form_0005.example.json
│   ├── form_0006.example.json
│   ├── form_0007.example.json
│   └── certificates/
└── screenshots/
```

## Setup

1. Clone the repository.
2. Place the project folder inside your local PHP server directory, such as `htdocs` for XAMPP.
3. Start Apache or any PHP-supported local server.
4. Open the project in a browser:

```text
http://localhost/MultiForm_Submission/
```

5. Register a new account.
6. Log in and submit any form from the dashboard.

## Demo Storage Notes

Runtime data is intentionally ignored by Git:

- `users/users.json`
- `submissions/*.json`
- `submissions/certificates/*`

Example JSON files are included only to show the expected data shape.

## Screenshots

### Login page

![Login Page](screenshots/login.png)

### Registration page

![Register Page](screenshots/register.png)

### Dashboard

![Dashboard Page](screenshots/dashboard.png)

### Form page

![Form Page](screenshots/form.png)

### Submission success popup

![Submission Success](screenshots/success_popup.png)

### Submitted Result

![Submitted Result](screenshots/submitted_result.png)

## Disclaimer

This project is intended for academic/demo purposes. It uses JSON files for simple local storage and does not include production-level security or database design.

## License

This project is licensed under the MIT License. See `LICENSE` for details.
