# 🚀 DEPLOYMENT GUIDE - PRINTBANNER SOFT-LAUNCH

## 📋 PRE-DEPLOYMENT CHECKLIST

### ✅ ENVIRONMENT SETUP
- [ ] PHP 8.3+ installed
- [ ] Composer dependencies updated (`composer install --no-dev --optimize-autoloader`)
- [ ] Node.js & NPM installed
- [ ] Redis server running
- [ ] MySQL/MariaDB setup
- [ ] File storage (S3 or local) configured
- [ ] SSL certificate installed

### ✅ CONFIGURATION FILES

#### 1. Environment Variables (.env)
```bash
# Core Application
APP_NAME="PrintBanner Malaysia"
APP_ENV=production
APP_KEY=base64:[generate with php artisan key:generate]
APP_DEBUG=false
APP_URL=https://your-domain.com

# Database
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=printbanner_db
DB_USERNAME=db_username
DB_PASSWORD=secure_db_password

# Redis (for caching & sessions)
REDIS_HOST=127.0.0.1
REDIS_PASSWORD=null
REDIS_PORT=6379

# File Storage
FILESYSTEM_DISK=s3
AWS_ACCESS_KEY_ID=your_aws_key
AWS_SECRET_ACCESS_KEY=your_aws_secret
AWS_DEFAULT_REGION=ap-southeast-1
AWS_BUCKET=printbanner-files
AWS_USE_PATH_STYLE_ENDPOINT=false

# Payment Gateway (FPX)
FPX_MERCHANT_ID=your_merchant_id
FPX_SECRET_KEY=your_secret_key
FPX_ENDPOINT=https://www.fpx.com.my/fpxonline/fpxui
FPX_SANDBOX=false

# Mail Configuration
MAIL_MAILER=smtp
MAIL_HOST=mailhog
MAIL_PORT=1025
MAIL_USERNAME=null
MAIL_PASSWORD=null
MAIL_ENCRYPTION=null
MAIL_FROM_ADDRESS="noreply@printbanner.my"
MAIL_FROM_NAME="${APP_NAME}"

# Company Information
COMPANY_NAME="PrintBanner Malaysia Sdn Bhd"
COMPANY_ADDRESS="123 Jalan Printing, 50000 Kuala Lumpur"
COMPANY_PHONE="+60 3-1234 5678"
COMPANY_EMAIL="info@printbanner.my"
COMPANY_REGISTRATION_NO="123456-A"
COMPANY_GST_NO="000123456789"

# Security
SESSION_DRIVER=redis
SESSION_LIFETIME=120
SANCTUM_STATEFUL_DOMAINS=your-domain.com

# Queue (for background jobs)
QUEUE_CONNECTION=redis
```

### ✅ DATABASE MIGRATION
```bash
# Run all migrations
php artisan migrate --force

# Seed essential data
php artisan db:seed --class=RoleSeeder
php artisan db:seed --class=ProductSeeder
php artisan db:seed --class=MaterialSeeder
php artisan db:seed --class=MachineSeeder

# Create Super Admin user
php artisan make:user --role=super-admin --email=admin@printbanner.my
```

### ✅ CACHE & OPTIMIZATION
```bash
# Clear all caches
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear

# Optimize for production
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan event:cache

# Optimize autoloader
composer dump-autoload --optimize
```

### ✅ FILE PERMISSIONS
```bash
# Set correct permissions
sudo chown -R www-data:www-data storage/
sudo chown -R www-data:www-data bootstrap/cache/
sudo chmod -R 755 storage/
sudo chmod -R 755 bootstrap/cache/

# Create required directories
mkdir -p storage/app/private/artwork
mkdir -p storage/app/private/artwork/thumbnails
mkdir -p storage/app/private/artwork/proofs
```

### ✅ QUEUE WORKERS (Background Jobs)
```bash
# Install Supervisor
sudo apt install supervisor

# Create supervisor config
sudo nano /etc/supervisor/conf.d/printbanner-worker.conf

[program:printbanner-worker]
process_name=%(program_name)s_%(process_num)02d
command=php /var/www/printbanner/artisan queue:work redis --sleep=3 --tries=3 --max-time=3600
directory=/var/www/printbanner
autostart=true
autorestart=true
stopasgroup=true
killasgroup=true
user=www-data
numprocs=2
redirect_stderr=true
stdout_logfile=/var/www/printbanner/storage/logs/worker.log
stopwaitsecs=3600

# Start workers
sudo supervisorctl reread
sudo supervisorctl update
sudo supervisorctl start printbanner-worker:*
```

---

## 🧪 TESTING CHECKLIST

### ✅ UNIT TESTS
```bash
# Run all tests
php artisan test

# Run specific test suites
php artisan test --testsuite=Unit
php artisan test --testsuite=Feature

# Generate coverage report
php artisan test --coverage
```

### ✅ FUNCTIONAL TESTS

#### Price Calculator
- [ ] Basic price calculation (5x3 ft banner = RM 238.50)
- [ ] Unit conversion (152.4cm = 5ft)
- [ ] Quantity multiplier (3x = RM 715.50)
- [ ] Tier discounts (Gold = 15% off)
- [ ] Bulk pricing rules
- [ ] Service level surcharges
- [ ] Finishing options pricing
- [ ] SST calculation (6%)
- [ ] Cache performance (<300ms)
- [ ] Error handling for invalid inputs

#### Artwork Upload & Preflight
- [ ] File upload (PDF, AI, PSD, JPG, PNG)
- [ ] File size validation (max 2GB)
- [ ] Virus scanning
- [ ] DPI detection and warnings
- [ ] Color mode detection (RGB/CMYK)
- [ ] Thumbnail generation
- [ ] Digital proof generation
- [ ] Proof approval workflow
- [ ] File download security

#### Checkout & Payment
- [ ] FPX bank selection
- [ ] Payment initiation
- [ ] Callback handling
- [ ] Webhook verification
- [ ] Order status updates
- [ ] Invoice generation
- [ ] Email notifications
- [ ] Failed payment handling
- [ ] Refund processing

### ✅ SECURITY TESTS
- [ ] HTTPS enforcement
- [ ] CSRF protection
- [ ] SQL injection prevention
- [ ] XSS protection
- [ ] File upload security
- [ ] Rate limiting
- [ ] Authentication bypass attempts
- [ ] Authorization checks (IDOR)
- [ ] Password security

### ✅ PERFORMANCE TESTS
- [ ] Homepage load time (<2.5s)
- [ ] Price calculator API (<300ms)
- [ ] Large file upload handling
- [ ] Concurrent user testing
- [ ] Database query optimization
- [ ] CDN integration
- [ ] Cache hit rates

---

## 🔧 MONITORING & MAINTENANCE

### ✅ LOG MONITORING
```bash
# Laravel logs
tail -f storage/logs/laravel.log

# Nginx/Apache logs
tail -f /var/log/nginx/access.log
tail -f /var/log/nginx/error.log

# MySQL logs
tail -f /var/log/mysql/error.log
```

### ✅ BACKUP STRATEGY
```bash
# Database backup script
#!/bin/bash
DATE=$(date +"%Y%m%d_%H%M%S")
mysqldump -u username -p password_db > backup_$DATE.sql
aws s3 cp backup_$DATE.sql s3://printbanner-backups/db/
rm backup_$DATE.sql

# File backup
aws s3 sync storage/app/private s3://printbanner-backups/files/

# Schedule in crontab
0 2 * * * /path/to/backup-script.sh
```

### ✅ HEALTH CHECKS
```bash
# Create health check endpoint
Route::get('/health', function () {
    return response()->json([
        'status' => 'ok',
        'database' => DB::connection()->getPdo() ? 'connected' : 'failed',
        'cache' => Cache::get('health_check') ? 'working' : 'failed',
        'queue' => Queue::size() < 100 ? 'healthy' : 'congested',
        'storage' => Storage::disk('s3')->exists('health.txt') ? 'connected' : 'failed'
    ]);
});
```

---

## 🚨 TROUBLESHOOTING GUIDE

### Common Issues & Solutions

#### 1. "Class 'App\Http\Controllers\Auth\UserSession' not found"
```bash
# Solution: Add missing import
use App\Models\UserSession;
```

#### 2. Payment Gateway Connection Failed
```bash
# Check FPX credentials
php artisan config:cache
# Verify webhook URLs are accessible
curl -X POST https://your-domain.com/webhook/payments/fpx
```

#### 3. File Upload Errors
```bash
# Check PHP settings
php -m | grep fileinfo
# Verify storage permissions
ls -la storage/app/private/
```

#### 4. Queue Jobs Not Processing
```bash
# Restart queue workers
php artisan queue:restart
sudo supervisorctl restart printbanner-worker:*
```

#### 5. High Memory Usage
```bash
# Monitor memory
free -h
# Check for memory leaks in logs
grep "memory" storage/logs/laravel.log
```

---

## 📊 GO-LIVE READINESS

### ✅ BUSINESS READINESS
- [ ] Payment gateway merchant account approved
- [ ] Bank account for settlements configured  
- [ ] Business registration & tax numbers ready
- [ ] Terms & conditions finalized
- [ ] Privacy policy updated
- [ ] Customer support channels ready

### ✅ TECHNICAL READINESS
- [ ] SSL certificate valid
- [ ] Domain DNS configured
- [ ] CDN setup for assets
- [ ] Email delivery configured
- [ ] SMS gateway (optional) ready
- [ ] Monitoring & alerting active
- [ ] Backup systems tested
- [ ] Load balancing configured (if needed)

### ✅ CONTENT READINESS
- [ ] Product catalog populated
- [ ] Material & machine data complete
- [ ] Pricing rules configured
- [ ] Service levels defined
- [ ] Sample artwork files uploaded
- [ ] User documentation ready

### ✅ LEGAL COMPLIANCE
- [ ] PDPA compliance implemented
- [ ] Payment Card Industry (PCI) compliance
- [ ] Terms of service legally reviewed
- [ ] Refund policy established
- [ ] Consumer protection guidelines followed

---

## 🎯 SUCCESS METRICS

### Key Performance Indicators (KPIs)
- **Page Load Speed**: <2.5 seconds
- **API Response Time**: <300ms (P95)
- **Conversion Rate**: >2% (visitors to orders)
- **Payment Success Rate**: >95%
- **Uptime**: >99.5%
- **Customer Satisfaction**: >4.5/5

### Monitoring Tools
- Google Analytics for traffic
- New Relic/Sentry for errors
- Pingdom for uptime monitoring
- Laravel Horizon for queue monitoring

---

## 📞 SUPPORT CONTACTS

### Technical Issues
- **Developer**: developer@printbanner.my
- **DevOps**: ops@printbanner.my
- **Database Admin**: dba@printbanner.my

### Business Issues
- **Product Manager**: pm@printbanner.my
- **Customer Support**: support@printbanner.my
- **Finance**: finance@printbanner.my

---

## 🔄 POST-LAUNCH ACTIVITIES

### Week 1
- [ ] Monitor error rates and performance
- [ ] Check payment gateway transactions
- [ ] Review customer feedback
- [ ] Update documentation based on issues

### Week 2-4
- [ ] Analyze usage patterns
- [ ] Optimize slow queries
- [ ] Plan feature improvements
- [ ] Scale infrastructure if needed

### Monthly
- [ ] Security audit
- [ ] Performance review
- [ ] Backup verification
- [ ] Cost optimization review

---

*Dokumen ini dikemas kini pada: {{ now()->format('d/m/Y H:i') }}*
*Status: READY FOR DEPLOYMENT*