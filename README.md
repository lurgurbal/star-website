# Star Website

> A modern academic web project inspired by the universe of **Honkai: Star Rail**.

[![HTML5](https://img.shields.io/badge/HTML5-E34C26?logo=html5\&logoColor=white)](https://developer.mozilla.org/en-US/docs/Web/HTML)
[![CSS3](https://img.shields.io/badge/CSS3-1572B6?logo=css3\&logoColor=white)](https://developer.mozilla.org/en-US/docs/Web/CSS)
[![PHP](https://img.shields.io/badge/PHP-777BB4?logo=php\&logoColor=white)](https://www.php.net/)
[![GitHub](https://img.shields.io/badge/GitHub-181717?logo=github\&logoColor=white)](https://github.com/lurgurbal/star-website)

Star Website is an academic web project designed to provide an immersive and interactive user experience inspired by the visual identity of **Honkai: Star Rail**.

The project combines a responsive frontend with a PHP backend to provide authentication, user registration, feedback management, downloadable resources and several interactive pages.

---

## Table of Contents

* [Overview](#overview)
* [Features](#features)
* [Project Structure](#project-structure)
* [Installation](#installation)
* [Usage](#usage)
* [Technologies](#technologies)
* [Architecture](#architecture)
* [Notes](#notes)
* [Contributing](#contributing)
* [License](#license)
* [Author](#author)
* [Links](#links)

---

## Overview

The project was developed as part of an academic web development project.

The main objective was to create a complete website that combines:

* A custom visual identity
* Responsive web design
* Multiple interconnected pages
* User authentication
* PHP-based backend processing
* Interactive content
* File download management

The interface is heavily inspired by the futuristic aesthetic of **Honkai: Star Rail**, while remaining focused on web development and technical implementation.

---

## Features

| Feature           | Description                                          |
| ----------------- | ---------------------------------------------------- |
| Authentication    | Login system for existing users                      |
| Registration      | Account creation for new users                       |
| News              | Section dedicated to updates and announcements       |
| Feedback          | User feedback and suggestion form                    |
| Downloads         | Management of downloadable resources                 |
| Exploration       | Interactive exploration section                      |
| Presentation      | Project and information pages                        |
| Responsive Design | Layout adapted to desktop, tablet and mobile devices |
| PHP Backend       | Server-side processing for forms and authentication  |

---

## Project Structure

```text
star-website/
├── index.html
├── Images/
├── Video/
├── Style/
│   ├── css.css
│   ├── css_Connexion.css
│   ├── css_inscription.css
│   ├── css_de_presentation.css
│   ├── css_de_actualité.css
│   ├── css_Page_exploration.css
│   ├── css_Page_Telechargement.css
│   ├── css_contrat.css
│   ├── css_Hidden.css
│   ├── template
│   └── The_Utilmate_Style.css
├── sous-dossier/
│   ├── connexion_membres.php
│   ├── Envoyer-feedback.php
│   ├── liste.php
│   ├── Page_Connexion.html
│   ├── Page_inscription.html
│   ├── Page_connected.html
│   ├── Page_actualité.html
│   ├── Page_Presentation.html
│   ├── Page_exploration.html
│   ├── Page_Contrat.html
│   ├── Page_Feedback.html
│   ├── Page_telechargement.html
│   ├── Page_custom.html
│   └── Page_Hidden.html
└── README.md
```

---

## Installation

### Requirements

Before installing the project, make sure you have:

* A modern web browser
* Git
* Optional: XAMPP for local development on Windows

### Clone the repository

```bash
git clone https://github.com/lurgurbal/star-website.git
cd star-website
```

ou website

### Local installation with XAMPP

For a Windows environment using XAMPP:

```text
C:\xampp\htdocs\star-website
```

Start the Apache service from the XAMPP control panel.

Then open:

```text
http://localhost/star-website/
```

or:

```text
http://127.0.0.1/star-website/
```

### Linux Apache installation

Copy the project into the Apache web root:

```bash
sudo cp -r . /var/www/html/star-website
```

Then configure Apache according to your server environment.

Example:

```apache
<Directory "/var/www/html/star-website">
    Options Indexes FollowSymLinks
    AllowOverride All
    Require all granted
</Directory>
```

---

## Usage

### Main Pages

| Page           | File                                    | Description                         |
| -------------- | --------------------------------------- | ----------------------------------- |
| Home           | `index.html`                            | Main entry point                    |
| Login          | `sous-dossier/Page_Connexion.html`      | User authentication                 |
| Registration   | `sous-dossier/Page_inscription.html`    | Account creation                    |
| Connected Page | `sous-dossier/Page_connected.html`      | Area available after authentication |
| News           | `sous-dossier/Page_actualité.html`      | Project updates and news            |
| Exploration    | `sous-dossier/Page_exploration.html`    | Interactive content                 |
| Downloads      | `sous-dossier/Page_telechargement.html` | Downloadable resources              |
| Feedback       | `sous-dossier/Page_Feedback.html`       | User feedback                       |
| Presentation   | `sous-dossier/Page_Presentation.html`   | Project presentation                |
| Contract       | `sous-dossier/Page_Contrat.html`        | Terms and conditions                |

### Backend

The PHP backend currently contains several server-side components:

```text
Backend
├── connexion_membres.php
│   └── Authentication processing
│
├── Envoyer-feedback.php
│   └── Feedback processing
│
└── liste.php
    └── Dynamic list generation
```

---

## User Flow

```text
Visitor
   |
   v
index.html
   |
   +----------------------+
   |                      |
   v                      v
Registration            Login
   |                      |
   v                      v
Account creation       Authentication
                          |
                          v
                  Connected area
                          |
            +-------------+-------------+
            |             |             |
            v             v             v
          News        Exploration    Downloads
            |
            v
         Feedback
```

---

## Technologies

### Frontend

* HTML5
* CSS3
* Responsive Web Design
* JavaScript

### Backend

* PHP 7.0+
* PHP Sessions
* Server-side form processing
* Authentication system

### Development Environment

* Visual Studio Code
* Git
* GitHub
* XAMPP / Apache

---

## Architecture

```text
+-------------------------------+
|          Web Browser          |
|                               |
|   HTML + CSS + JavaScript     |
+---------------+---------------+
                |
                | HTTP / HTTPS
                v
+-------------------------------+
|        Web Server             |
|     Apache / Nginx            |
+---------------+---------------+
                |
                v
+-------------------------------+
|         PHP Backend           |
|                               |
|  Authentication               |
|  Sessions                     |
|  Form Processing              |
|  Dynamic Content              |
+---------------+---------------+
                |
                v
+-------------------------------+
|      Data / Storage Layer     |
|                               |
|  Files / Future Database      |
+-------------------------------+
```

---

## Development Notes

The project was designed with a focus on maintainability and a clear separation between pages and styles.

### Current approach

* CSS files are separated according to the different pages.
* PHP is used for server-side processing.
* Authentication relies on PHP sessions.
* The interface is designed to remain responsive across multiple screen sizes.
* The project structure is intended to remain easy to extend.

### Future Improvements

Potential improvements include:

* MySQL / MariaDB integration
* Improved authentication security
* Password hashing and validation
* Better form validation
* Improved accessibility
* JavaScript-based interactions
* API integration
* Performance optimization
* Improved project documentation

---

## Contributing

This repository is primarily an academic project.

Suggestions, bug reports and improvements are welcome through GitHub Issues or Pull Requests.

---

## License

This project is intended for educational purposes.

The project is inspired by **Honkai: Star Rail**, which is the property of **HoYoverse**.

This repository is not affiliated with or endorsed by HoYoverse.

---

## Author

**lurgurbal**

BTS CIEL IR Student
Web Development & Computer Science

GitHub: [@lurgurbal](https://github.com/lurgurbal)

---

## Links

* [GitHub Repository](https://github.com/lurgurbal/star-website)
* [Honkai: Star Rail](https://hsr.hoyoverse.com/)
* [MDN Web Docs](https://developer.mozilla.org/)
* [PHP Documentation](https://www.php.net/)

---

## Project History

| Date       | Event                             |
| ---------- | --------------------------------- |
| 2026-08-14 | README redesigned and reorganized |
| 2026       | Initial project development       |

---

<div align="center">

**Star Website**

Academic Web Development Project

[Back to top](#star-website)

</div>
