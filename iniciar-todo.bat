@echo off
echo 🚀 Iniciando todos los servidores...
echo.

start "Servicio ML" cmd /k "cd /d %~dp0ml-services && python app.py"
timeout /t 2 /nobreak >nul
start "Laravel" cmd /k "cd /d %~dp0final-app && composer run dev"

echo.
echo ✅ Servidores iniciados en ventanas separadas!
echo 📍 Laravel: http://localhost:8000
echo 📍 ML API: http://localhost:5000
echo.
pause

