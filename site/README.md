# Shujaa Driving School — Laravel Site

## Local Development
From `site\`:
```powershell
composer run dev
```
Or:
```powershell
npm run build
php artisan serve
```

## Image Optimization
```powershell
npm run images
```
Reads `../assets` and generates WebP files + favicons into `public/images/` and `public/`.

## Email Setup (SMTP & Gmail App Password)
Locally, `MAIL_MAILER=log` is set in `.env` so enquiry emails are written to `storage/logs/laravel.log` without sending real mail.

For production SMTP (e.g., Gmail with 2FA enabled):
1. Enable 2-Step Verification on the Google account (`shujaadrivingsch@gmail.com`).
2. Create an **App Password** under Google Account -> Security -> App passwords.
3. Set these variables in `.env` on the server (never commit `.env` or credentials):
```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=shujaadrivingsch@gmail.com
MAIL_PASSWORD="your-16-char-app-password"
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=shujaadrivingsch@gmail.com
MAIL_FROM_NAME="Shujaa Driving School"
```
4. Clear config cache if cached: `php artisan config:clear`.
