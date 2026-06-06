@echo off
REM Helper script to set up profile image
REM This script helps you copy your profile photo to the correct location

echo.
echo ===== AKSHIT ANAND - PROFILE IMAGE SETUP =====
echo.
echo Instructions:
echo 1. Prepare your profile photo (JPG or PNG)
echo 2. Name it 'profile.jpg' 
echo 3. Copy it to THIS directory (the website folder)
echo.
echo Current directory:
cd
echo.
echo Expected file location:
echo %cd%\profile.jpg
echo.
echo Once you've copied the image, refresh your browser to see it displayed
echo with the glowing neon frame effect on the home page!
echo.
echo Press any key to open the website folder...
pause

REM Open the current directory in File Explorer
start .
