const mix = require('laravel-mix');

/*
 |--------------------------------------------------------------------------
 | Mix Asset Management
 |--------------------------------------------------------------------------
 |
 | Mix provides a clean, fluent API for defining some Webpack build steps
 | for your Laravel application. By default, we are compiling the Sass
 | file for the application as well as bundling up all the JS files.
 |
 */

mix.setPublicPath(path.normalize('../assets/dist'));

mix.setResourceRoot(path.normalize('../assets/dist'));

mix.js('resources/assets/js/app.js', 'js')
    .js('resources/assets/js/axios.js', 'js')

    //CSS
    .sass('resources/assets/sass/app.scss', 'css').version();
