@echo off
echo Menjalankan NUSA TV Indonesia dengan dukungan upload video hingga 1 GB...
php -d upload_max_filesize=1024M -d post_max_size=1050M -d max_execution_time=600 -d max_input_time=600 -d memory_limit=512M artisan serve --host=127.0.0.1 --port=8000
pause
