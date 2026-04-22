# Portfolio Website

## Overview
This is a simple portfolio website designed to showcase projects. It includes a clean layout, responsive design, and interactive elements to enhance user experience.

## Project Structure
```
portfolio-website
├── public
│   ├── index.php
│   ├── css
│   │   └── styles.css
│   └── js
│       └── main.js
├── src
│   ├── templates
│   │   ├── header.php
│   │   ├── footer.php
│   │   └── project-card.php
│   ├── data
│   │   └── projects.php
│   └── lib
│       └── helpers.php
├── composer.json
├── .htaccess
└── README.md
```

## Features
- Dynamic project loading
- Responsive design
- Clean and modern UI
- Easy to customize and extend

## Setup Instructions
1. Clone the repository to your local machine.
2. Navigate to the project directory.
3. Run `composer install` to install dependencies.
4. Start a local server (e.g., XAMPP, MAMP).
5. Access the website via `http://localhost/portfolio-website/public/index.php`.

## Usage
- Add your projects in `src/data/projects.php`.
- Customize styles in `public/css/styles.css`.
- Modify the header and footer in `src/templates/header.php` and `src/templates/footer.php`.

## License
This project is open-source and available under the MIT License.