
# Visitor Photo Slideshow

## 1. Project Overview

Visitor Photo Slideshow is a web-based application that allows visitors to register and upload their photos.

Uploaded photos are displayed automatically on a slideshow screen. Photos from returning visitors are also included.

## 2. Features

- Visitor registration using name and email.
- Returning visitor recognition using email.
- Multiple photo uploads.
- Automatic photo slideshow.
- Photos change every 5 seconds.
- Slideshow refreshes automatically every 30 seconds.
- Visitor name is displayed with each photo.
- Consent is required before displaying photos.
- Supports JPG, PNG and WEBP images.
- Maximum upload size: 5 MB per photo.

## 3. Technology Stack

- Frontend: HTML, CSS, JavaScript
- Backend: PHP
- Database: MySQL
- Local Server: XAMPP
- Database Management: phpMyAdmin
- Code Editor: Visual Studio Code

## 4. Project Folder Structure

visitor_photo_slideshow/
- config/
  - db.php
- uploads/
- css/
- js/
- index.php
- register.php
- upload.php
- slideshow.php
- README.md

## 5. Installation and Setup

1. Install XAMPP.
2. Start Apache and MySQL.
3. Create a database named visitor_slideshow in phpMyAdmin.
4. Create the visitors and photos tables.
5. Configure the database connection in config/db.php.
6. Place the project inside the XAMPP htdocs folder.
7. Open the application in your browser.

## 6. Run the Project

Open the visitor registration page:

http://localhost/visitor_photo_slideshow/

Open the slideshow display:

http://localhost/visitor_photo_slideshow/slideshow.php

## 7. Database

The application uses two tables:

### Visitors
Stores visitor ID, name, email, consent and registration date.

### Photos
Stores photo ID, visitor ID, filename, file path, file size and upload date.

## 8. Project Status

Developed as an academic project using PHP and MySQL.

Deployment link: Not deployed yet.
