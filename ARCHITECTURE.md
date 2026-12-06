
# System Architecture

## 1. Project Overview

The Visitor Photo Slideshow application allows visitors to register, upload photos and display those photos automatically on a screen.

The system uses PHP for backend processing and MySQL for database management.

## 2. Technology Stack

| Technology | Purpose |
|---|---|
| HTML | Creates webpage structure |
| CSS | Designs the user interface |
| JavaScript | Controls automatic slideshow |
| PHP | Handles registration and photo uploads |
| MySQL | Stores visitor and photo records |
| XAMPP | Provides local Apache and MySQL servers |
| VS Code | Used for development |

## 3. System Architecture Diagram

```text
       VISITOR
          |
          v
    Registration Page
       index.php
          |
          v
    register.php
          |
          v
     MySQL Database
       visitors
          |
          v
      upload.php
          |
          v
     Upload Photos
          |
          v
      uploads/
    (Photo Storage)
          |
          v
     MySQL Database
        photos
          |
          v
     slideshow.php
          |
          v
   JavaScript Slideshow
          |
          v
     DISPLAY SCREEN
```

## 4. Database Design

### Visitors Table

| Field | Description |
|---|---|
| id | Unique visitor ID |
| name | Visitor name |
| email | Visitor email |
| consent | Photo display permission |
| created_at | Registration date |

### Photos Table

| Field | Description |
|---|---|
| id | Unique photo ID |
| visitor_id | Related visitor ID |
| photo_name | Stored photo filename |
| photo_path | Photo storage location |
| file_size | Photo file size |
| uploaded_at | Upload date |

## 5. Application Workflow

1. Visitor opens the registration page.
2. Visitor enters name and email.
3. System checks whether the email already exists.
4. Existing visitors are recognised.
5. New visitors are registered in the database.
6. Visitor is redirected to the photo upload page.
7. Uploaded photos are validated.
8. Valid photos are saved in the uploads folder.
9. Photo information is stored in MySQL.
10. The slideshow retrieves consented photos.
11. JavaScript displays photos automatically.

## 6. Security Considerations

- Prepared SQL statements are used.
- Uploaded files are checked using MIME type.
- Only JPG, PNG and WEBP images are accepted.
- Maximum photo size is 5 MB.
- Random filenames are generated.
- Visitor consent is checked before slideshow display.

## 7. Conclusion

The system connects visitor registration, photo storage, database management and automatic slideshow display into one web application.
```

### Step 3: Save

Press **Ctrl + S**.

<badge color="success">Documentation 3 of 4</badge>

Next, we'll create `AI_LOG.md`, which is also required in your assignment. Tell me when `ARCHITECTURE.md` is saved. 😊