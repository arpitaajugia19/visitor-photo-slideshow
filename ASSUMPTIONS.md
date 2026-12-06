
# Project Assumptions

## 1. Visitor Identification
- Visitors are identified using their email address.
- Each email address belongs to one visitor account.
- Visitors without an email address can register as new visitors.

## 2. Photo Upload
- Visitors can upload multiple photos at once.
- Supported image formats are JPG, PNG and WEBP.
- Maximum allowed file size is 5 MB per photo.
- Invalid files are rejected.

## 3. Photo Display
- Only photos belonging to visitors who have given consent are displayed.
- Each photo is displayed for 5 seconds.
- The slideshow automatically refreshes every 30 seconds.
- Photos are displayed in a continuous loop.

## 4. Returning Visitors
- Returning visitors are recognised through their registered email address.
- Their previously uploaded photos remain stored in the database.
- New photos are linked to their existing visitor account.

## 5. Privacy and Security
- Visitor consent is required before public photo display.
- Uploaded files are checked for valid image types.
- Random filenames are generated for uploaded photos.
- The application is developed for local academic demonstration.

## 6. Technical Assumptions
- PHP is used for backend processing.
- MySQL is used for storing visitor and photo information.
- XAMPP is used as the local development server.
- Uploaded photos are stored in the uploads directory.
    