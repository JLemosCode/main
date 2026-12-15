@echo off
echo ========================================
echo Lemos Dev Studio - Pacote Hostinger
echo ========================================
echo.

powershell.exe -NoProfile -ExecutionPolicy Bypass -File "%~dp0pack-hostinger.ps1"
set EXITCODE=%ERRORLEVEL%

echo.
if %EXITCODE% neq 0 (
  echo [ERRO] Falha ao gerar o pacote. Codigo: %EXITCODE%
) else (
  echo [OK] Pacote gerado em dist\
)
echo.
pause
exit /b %EXITCODE%
