@echo off
echo Syncing files to web server...
xcopy /E /Y /I ".\" "C:\xampp\htdocs\cooking-recipe-system\" /EXCLUDE:exclude.txt
echo Done!
pause 