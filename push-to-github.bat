@echo off
chcp 65001 >nul
echo === Synced KI Theme zu GitHub pushen ===
echo.

cd /d "%~dp0"

if not exist ".git" (
    echo Git wird initialisiert...
    git init
    git add .
    git commit -m "Initial: Synced KI Theme 1.0.2"
    git remote add origin https://github.com/kismutje/synced-ki-theme.git
    git branch -M main
    echo.
    echo Erster Push zu GitHub...
    git push -u origin main
) else (
    echo Repo existiert bereits. Aktuelle Aenderungen werden hinzugefuegt...
    git add .
    git status
    set /p msg="Commit-Nachricht (Enter = 'Update Theme'): "
    if "%msg%"=="" set msg=Update Theme
    git commit -m "%msg%"
    git push
)

echo.
echo Fertig.
pause
