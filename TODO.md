# TODO: Add Video Support for Attractions

## Tasks:
- [x] Analyze current database structure for video support
- [x] Decide on implementation: add video_url field to attractions table (for single video per attraction)
- [x] Update database.sql with video_url field
- [x] Update attractions.php to display video for attractions that have one
- [x] Add video 'danau tes.mp4' for Danau Tes
- [x] Test the video display

## Details:
- Add video_url VARCHAR(255) to attractions table
- Display video above or below photos in attractions.php
- Use HTML5 video tag for display
- Video path: assets/images/danau tes/danau tes.mp4
