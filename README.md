# Readme

## BVM Installation Guide

### Requirement

This installation guide assumes you have:

- Ubuntu 20.04 LTS
- Apache/2.4.41
- PHP >= 7.3

Please bare in mind that different OS and Apache versions may have a different config.

### Get Started

**1. Clone bvm-backend and placed it in /var/www**

**2. Configure Apache2 virtual host**
```
<VirtualHost *:80>
	ServerAdmin webmaster@localhost
	ServerName bvm-dev.test
	ServerAlias www.bvm-dev.test
	DocumentRoot /var/www/bvm-backend
	ServerAlias www.bvm-dev.test
	
	<Directory /var/www/bvm-backend>
		AllowOverride All
	</Directory>
	
	ErrorLog ${APACHE_LOG_DIR}/error.log
	CustomLog ${APACHE_LOG_DIR}/access.log combined
</VirtualHost>
```

**3. Config /etc/hosts**
```
[...]

127.0.0.1	bvm-dev.test www.bvm-dev.test

[...]
```

**4. Update .env**
```
APP_URL=http://bvm-dev.test
```

**5. Navigate to framework directory and run**
```
composer install
npm install
npm num development
```

**That's it! Open your browser and navigate to the following domain:**
```
http://bvm-dev.test
```

**If your configuration on server is not work please use this command:**

```
sudo a2enmod rewrite
```

**To import region code run command:**
```
php artisan region:import
```

**To give permission to store excel file run command:**
```
sudo chmod -R 777 storage/framework/*
```

**Please create these folders in storage/framework directory and grant permission to access them:**
```
views/
cache/
sessions/

ex: sudo chmod -R 777 storage/framework/views
```

**Happy Coding!**